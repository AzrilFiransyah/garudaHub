<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_access_catalog_and_project_detail_but_not_create(): void
    {
        $this->seed(DatabaseSeeder::class);
        $project = Project::firstOrFail();

        $this->get('/')->assertStatus(200);
        $this->get(route('projects.index'))->assertStatus(200);
        $this->get(route('projects.show', $project))->assertStatus(200);
        $this->get(route('projects.create'))->assertRedirect(route('login'));
    }

    public function test_index_displays_seeded_projects(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('projects.index'));

        $response->assertStatus(200);
        $response->assertSee('Sistem Informasi Manajemen UMKM');
        $response->assertSee('Monitoring Kelembaban Tanah Otomatis');
    }

    public function test_create_displays_form_with_kategories(): void
    {
        $this->seed(DatabaseSeeder::class);
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();

        $response = $this->actingAs($client)->get(route('projects.create'));

        $response->assertStatus(200);
        $response->assertSee('Pasang Proyek Baru');
        $response->assertSee('Web Development');
    }

    public function test_store_creates_new_project_and_redirects(): void
    {
        $this->seed(DatabaseSeeder::class);
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $response = $this->actingAs($client)->post(route('projects.store'), [
            'judul' => 'Aplikasi Kasir Kampus',
            'deskripsi' => 'Aplikasi kasir berbasis web untuk kantin mahasiswa.',
            'kategori_id' => $kategori->id,
            'budget_min' => 1000000,
            'budget_max' => 2500000,
            'batas_lelang' => now()->addDays(7)->toDateString(),
        ]);

        $response->assertRedirect(route('projects.index'));
        $this->assertDatabaseHas('projects', [
            'judul' => 'Aplikasi Kasir Kampus',
            'status' => 'open',
            'kategori_id' => $kategori->id,
        ]);
    }

    public function test_show_displays_project_detail_and_bids(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('email', 'client@garudahub.id')->firstOrFail();
        $project = Project::firstOrFail();

        $response = $this->actingAs($user)->get(route('projects.show', $project));

        $response->assertStatus(200);
        $response->assertSee($project->judul);
        $response->assertSee('Daftar Penawaran');
    }
}
