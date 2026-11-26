<?php

namespace Database\Seeders;
use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $kategories = [
            ['jenis_proyek' => 'Web Development'],
            ['jenis_proyek' => 'Mobile App'],
            ['jenis_proyek' => 'UI/UX Design'],
            ['jenis_proyek' => 'Machine Learning & AI'],
            ['jenis_proyek' => 'IoT & Embedded System'],
        ];

        foreach ($kategories as $kategori) {
            Kategori::firstOrCreate(
                ['jenis_proyek' => $kategori['jenis_proyek']],
                $kategori
            );
        }
    }
}
