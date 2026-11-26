<?php

namespace Database\Seeders;
use App\Models\Kategori;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $webKategori = Kategori::where('jenis_proyek', 'Web Development')->first();
        $iotKategori = Kategori::where('jenis_proyek', 'IoT & Embedded System')->first();
        $client = User::where('email', 'client@garudahub.id')->first();

        if ($client && $webKategori) {
            Project::firstOrCreate(
                ['judul' => 'Sistem Informasi Manajemen UMKM'],
                [
                    'judul' => 'Sistem Informasi Manajemen UMKM',
                    'deskripsi' => 'Pembuatan aplikasi web kasir, stok barang, dan laporan penjualan untuk UMKM lokal.',
                    'budget_min' => 2500000,
                    'budget_max' => 5000000,
                    'status' => 'open',
                    'batas_lelang' => now()->addDays(14)->toDateString(),
                    'kategori_id' => $webKategori->id,
                    'client_id' => $client->id,
                ]
            );
        }

        if ($client && $iotKategori) {
            Project::firstOrCreate(
                ['judul' => 'Monitoring Kelembaban Tanah Otomatis'],
                [
                    'judul' => 'Monitoring Kelembaban Tanah Otomatis',
                    'deskripsi' => 'Prototipe sistem penyiraman tanaman otomatis berbasis sensor kelembaban dan notifikasi.',
                    'budget_min' => 3000000,
                    'budget_max' => 6000000,
                    'status' => 'open',
                    'batas_lelang' => now()->addDays(21)->toDateString(),
                    'kategori_id' => $iotKategori->id,
                    'client_id' => $client->id,
                ]
            );
        }
    }
}
