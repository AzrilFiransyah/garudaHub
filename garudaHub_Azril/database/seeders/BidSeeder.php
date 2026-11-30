<?php

namespace Database\Seeders;
use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BidSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $project = Project::where('judul', 'Sistem Informasi Manajemen UMKM')->first();
        $developer = User::where('email', 'dev@garudahub.id')->first();

        if ($project && $developer) {
            Bid::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'developer_id' => $developer->id,
                ],
                [
                    'harga' => 3750000,
                    'durasi' => 21,
                    'proposal' => 'Siap mengerjakan modul inventaris, transaksi, dan dashboard laporan dengan struktur rapi.',
                    'is_winner' => false,
                    'project_id' => $project->id,
                    'developer_id' => $developer->id,
                ]
            );
        }
    }
}
