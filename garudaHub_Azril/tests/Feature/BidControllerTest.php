<?php

namespace Tests\Feature;

use App\Models\Bid;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BidControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_developer_can_submit_bid_and_cannot_bid_twice(): void
    {
        $this->seed(DatabaseSeeder::class);

        $developerRole = Role::where('nama_role', 'developer')->firstOrFail();
        $newDev = User::create([
            'nama' => 'Dewi Developer',
            'email' => 'dewi@garudahub.id',
            'password' => 'password123',
            'role_id' => $developerRole->id,
        ]);

        // Ambil proyek kedua yang belum memiliki bid dari developer baru
        $project = Project::where('judul', 'Monitoring Kelembaban Tanah Otomatis')->firstOrFail();

        // Form bid tampil untuk developer yang belum bid
        $this->actingAs($newDev)
            ->get(route('projects.show', $project))
            ->assertStatus(200)
            ->assertSee('Ajukan Penawaran')
            ->assertSee('Kirim Penawaran');

        // Submit bid pertama berhasil
        $response = $this->actingAs($newDev)->post(route('bids.store', $project), [
            'harga' => 4000000,
            'durasi' => 14,
            'proposal' => 'Saya siap mengerjakan proyek IoT ini dengan ESP32 dan dashboard web.',
        ]);

        $response->assertRedirect(route('projects.show', $project));
        $this->assertDatabaseHas('bids', [
            'project_id' => $project->id,
            'developer_id' => $newDev->id,
            'harga' => 4000000,
            'durasi' => 14,
            'is_winner' => false,
        ]);

        // Setelah pernah bid, form diganti pesan
        $this->actingAs($newDev)
            ->get(route('projects.show', $project))
            ->assertSee('Anda sudah mengajukan penawaran pada proyek ini.')
            ->assertDontSee('Kirim Penawaran');

        // Submit bid kedua ditolak
        $this->actingAs($newDev)
            ->post(route('bids.store', $project), [
                'harga' => 3500000,
                'durasi' => 10,
                'proposal' => 'Bid kedua seharusnya ditolak.',
            ])
            ->assertRedirect(route('projects.show', $project))
            ->assertSessionHas('error', 'Anda sudah mengajukan penawaran pada proyek ini.');

        $this->assertSame(1, Bid::where('project_id', $project->id)->where('developer_id', $newDev->id)->count());
    }

    public function test_bid_validation_requires_positive_harga_durasi_and_proposal(): void
    {
        $this->seed(DatabaseSeeder::class);
        $dev = User::where('email', 'dev@garudahub.id')->firstOrFail();
        $project = Project::where('judul', 'Monitoring Kelembaban Tanah Otomatis')->firstOrFail();

        $response = $this->actingAs($dev)
            ->from(route('projects.show', $project))
            ->post(route('bids.store', $project), [
                'harga' => 0,
                'durasi' => 0,
                'proposal' => '',
            ]);

        $response->assertRedirect(route('projects.show', $project));
        $response->assertSessionHasErrors(['harga', 'durasi', 'proposal']);
    }

    public function test_non_developer_cannot_submit_bid(): void
    {
        $this->seed(DatabaseSeeder::class);
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();
        $project = Project::firstOrFail();

        $this->actingAs($client)
            ->post(route('bids.store', $project), [
                'harga' => 3000000,
                'durasi' => 10,
                'proposal' => 'Client tidak boleh bid.',
            ])
            ->assertStatus(403);
    }

    public function test_owner_client_can_pick_winner_and_close_project(): void
    {
        $this->seed(DatabaseSeeder::class);
        $client = User::where('email', 'client@garudahub.id')->firstOrFail();
        $bid = Bid::with('project')->firstOrFail();
        $project = $bid->project;

        // Pemilik melihat tombol Pilih Pemenang
        $this->actingAs($client)
            ->get(route('projects.show', $project))
            ->assertStatus(200)
            ->assertSee('Pilih Pemenang');

        // Pilih pemenang
        $response = $this->actingAs($client)
            ->post(route('bids.winner', [$project, $bid]));

        $response->assertRedirect(route('projects.show', $project));

        $this->assertDatabaseHas('bids', [
            'id' => $bid->id,
            'is_winner' => true,
        ]);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'status' => 'closed',
        ]);
    }

    public function test_non_owner_cannot_pick_winner(): void
    {
        $this->seed(DatabaseSeeder::class);
        $dev = User::where('email', 'dev@garudahub.id')->firstOrFail();
        $bid = Bid::with('project')->firstOrFail();

        $this->actingAs($dev)
            ->post(route('bids.winner', [$bid->project, $bid]))
            ->assertStatus(403);
    }
}
