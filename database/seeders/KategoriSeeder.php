<?php

namespace Database\Seeders;

use App\Models\kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        for ($i = 0; $i < 5; $i++) {
            kategori::create([
                'nama_kategori' => $faker->sentence(2),
                'slug' => $faker->slug,
                'deskripsi' => $faker->paragraph(1),
            ]);
        }
    }
}
