<?php

namespace Tests\Feature;

use App\Models\Bid;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_redirects_to_admin_panel(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('login'), [
            'email' => 'admin@garudahub.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.index'));
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $this->seed(DatabaseSeeder::class);
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();
        $dev = User::where('email', 'dev@garudahub.id')->firstOrFail();

        $this->actingAs($client)->get(route('admin.index'))->assertStatus(403);
        $this->actingAs($dev)->get(route('admin.index'))->assertStatus(403);
    }

    public function test_admin_can_view_users_and_projects_with_self_marked(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@garudahub.id')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola User');
        $response->assertSee('Kelola Proyek');
        $response->assertSee('(akun Anda)');
        $response->assertSee('Sistem Informasi Manajemen UMKM');
    }

    public function test_admin_can_change_other_user_role_but_not_own_role(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@garudahub.id')->firstOrFail();
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();
        $developerRole = Role::where('nama_role', 'developer')->firstOrFail();

        // Ubah peran user lain berhasil
        $this->actingAs($admin)
            ->patch(route('admin.users.role', $client), ['role_id' => $developerRole->id])
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('success', 'Peran user diubah.');

        $this->assertDatabaseHas('users', [
            'id' => $client->id,
            'role_id' => $developerRole->id,
        ]);

        // Ubah peran akun sendiri ditolak
        $this->actingAs($admin)
            ->patch(route('admin.users.role', $admin), ['role_id' => $developerRole->id])
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('error');
    }

    public function test_admin_can_delete_user_and_their_projects_and_bids_but_not_self(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@garudahub.id')->firstOrFail();
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();

        // Tidak boleh hapus akun sendiri
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Hapus client -> proyek dan bid terkait ikut terhapus
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $client))
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $client->id]);
        $this->assertSame(0, Project::where('client_id', $client->id)->count());
    }

    public function test_admin_can_delete_project_and_its_bids(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@garudahub.id')->firstOrFail();
        $project = Project::firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertSame(0, Bid::where('project_id', $project->id)->count());
    }

    public function test_secondary_admin_cannot_modify_or_delete_primary_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $primaryAdmin = User::where('email', 'admin@garudahub.id')->firstOrFail();
        $adminRole = Role::where('nama_role', 'admin')->firstOrFail();
        $clientRole = Role::where('nama_role', 'client')->firstOrFail();

        $secondaryAdmin = User::where('email', 'client@garudahub.id')->firstOrFail();
        $secondaryAdmin->update(['role_id' => $adminRole->id]);

        $this->actingAs($secondaryAdmin)
            ->get(route('admin.index'))
            ->assertStatus(200)
            ->assertSee('Admin Utama')
            ->assertSee('Dilindungi');

        $this->actingAs($secondaryAdmin)
            ->patch(route('admin.users.role', $primaryAdmin), ['role_id' => $clientRole->id])
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('error', 'Admin utama tidak dapat diubah perannya.');

        $this->assertDatabaseHas('users', [
            'id' => $primaryAdmin->id,
            'role_id' => $adminRole->id,
        ]);

        $this->actingAs($secondaryAdmin)
            ->delete(route('admin.users.destroy', $primaryAdmin))
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('error', 'Admin utama tidak dapat dihapus.');

        $this->assertDatabaseHas('users', ['id' => $primaryAdmin->id]);
    }
}
