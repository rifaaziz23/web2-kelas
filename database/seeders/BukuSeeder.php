<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $judul_buku = ['Pemrograman Laravel', 'Desain Grafis dengan Photoshop', 'Database MySQL untuk Pemula', 'Pemrograman Python untuk Data Science', 'Desain UI/UX dengan Figma'];

        $data = [];
        for ($i = 0; $i < 5; $i++) {
            $data[] = [
                    'kode_buku' => $faker->unique()->numerify('KB-####'),
                    'judul' => $faker->unique()->randomElement($judul_buku),
                    'penulis' => $faker->name(),
                    'harga' => $faker->numberBetween(50000, 200000),
                    'stok' => $faker->numberBetween(1, 20),
                    'tahun_terbit' => $faker->year(),
                    'kategori_id' => DB::table('kategori')->inRandomOrder()->value('id'),
                    'created_at' => now(),
                    'updated_at' => now()
                    ];
        }
        DB::table('table_buku')->insert($data);
        //DB::table('table_buku')->delete();
    }
}
