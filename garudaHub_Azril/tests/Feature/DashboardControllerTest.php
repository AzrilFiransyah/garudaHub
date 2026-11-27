<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_client_dashboard_shows_proyek_saya(): void
    {
        $this->seed(DatabaseSeeder::class);
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();

        $response = $this->actingAs($client)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Proyek Saya');
        $response->assertSee('Sistem Informasi Manajemen UMKM');
    }

    public function test_developer_dashboard_shows_penawaran_saya(): void
    {
        $this->seed(DatabaseSeeder::class);
        $dev = User::where('email', 'dev@garudahub.id')->firstOrFail();

        $response = $this->actingAs($dev)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Penawaran Saya');
        $response->assertSee('Sistem Informasi Manajemen UMKM');
    }

    public function test_admin_is_redirected_from_dashboard_to_admin_panel(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@garudahub.id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.index'));
    }

    public function test_non_client_cannot_access_create_project(): void
    {
        $this->seed(DatabaseSeeder::class);
        $dev = User::where('email', 'dev@garudahub.id')->firstOrFail();

        $this->actingAs($dev)->get(route('projects.create'))->assertStatus(403);
    }

    public function test_developer_cannot_bid_on_expired_project(): void
    {
        $this->seed(DatabaseSeeder::class);
        $dev = User::where('email', 'dev@garudahub.id')->firstOrFail();
        $project = Project::where('judul', 'Monitoring Kelembaban Tanah Otomatis')->firstOrFail();
        $project->update(['batas_lelang' => now()->subDay()->toDateString()]);

        $this->actingAs($dev)
            ->post(route('bids.store', $project), [
                'harga' => 3500000,
                'durasi' => 10,
                'proposal' => 'Terlambat.',
            ])
            ->assertRedirect(route('projects.show', $project))
            ->assertSessionHas('error', 'Lelang sudah ditutup; penawaran tidak dapat diajukan.');
    }
}
