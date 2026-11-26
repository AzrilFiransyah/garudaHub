<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Garuda-Hub');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('login'), [
            'email' => 'client@garudahub.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('projects.index'));
        $this->assertAuthenticated();
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'client@garudahub.id',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_register_page_displays_client_and_developer_roles_only(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Client');
        $response->assertSee('Developer');
        $response->assertDontSee('>Admin<', false);
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $this->seed(DatabaseSeeder::class);
        $developerRole = Role::where('nama_role', 'developer')->firstOrFail();

        $response = $this->post(route('register'), [
            'nama' => 'Azril Pratama',
            'email' => 'azril@garudahub.id',
            'role_id' => $developerRole->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('projects.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'azril@garudahub.id',
            'nama' => 'Azril Pratama',
            'role_id' => $developerRole->id,
        ]);
    }

    public function test_user_cannot_register_as_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $adminRole = Role::where('nama_role', 'admin')->firstOrFail();

        $response = $this->from(route('register'))->post(route('register'), [
            'nama' => 'Hacker',
            'email' => 'hacker@garudahub.id',
            'role_id' => $adminRole->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('role_id');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'client@garudahub.id')->firstOrFail();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
