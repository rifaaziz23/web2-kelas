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
        $judul_buku = [
            'Pemrograman Laravel',
            'Desain Grafis dengan Photoshop',
            'Database MySQL untuk Pemula',
            'Pemrograman Python untuk Data Science',
            'Desain UI/UX dengan Figma',
            'Pemrograman Java untuk Aplikasi Mobile',
            'Desain Interior Rumah Minimalis',
            'Database MongoDB untuk Pengembangan Web',
            'Pemrograman C++ untuk Game Development',
            'Desain Logo dengan Adobe Illustrator',
            'Pemrograman JavaScript untuk Frontend',
            'Desain Karakter dengan Blender',
            'Database PostgreSQL untuk Aplikasi Skala Besar',
            'Pemrograman Ruby on Rails untuk Web Development',
            'Desain Kemasan Produk dengan CorelDRAW',
            'Pemrograman Swift untuk iOS Development',
            'Desain Animasi dengan After Effects',
            'Database Oracle untuk Perusahaan',
            'Pemrograman Go untuk Backend Development',
            'Desain Web Responsif dengan Bootstrap',
            'Pemrograman PHP untuk Pemula',
            'Desain Grafis dengan Canva',
            'Database SQL Server untuk Aplikasi Enterprise',
            'Pemrograman Kotlin untuk Android Development',
            'Desain Infografis dengan Piktochart',
            'Pemrograman C# untuk Game Development',
            'Desain UI/UX dengan Adobe XD',
            'Database Firebase untuk Aplikasi Mobile',
            'Pemrograman Rust untuk Sistem Programming',
            'Desain Logo dengan Inkscape',
            'Pemrograman TypeScript untuk Frontend',
            'Desain Karakter dengan ZBrush',
            'Database MariaDB untuk Pengembangan Web',
            'Pemrograman Dart untuk Flutter Development',
            'Desain Kemasan Produk dengan Adobe Dimension',
            'Pemrograman Scala untuk Big Data Processing',
            'Desain Animasi dengan Cinema 4D',
            'Database Redis untuk Caching dan Messaging',
            'Pemrograman React untuk Web Modern',
            'Desain Poster dengan Adobe Express',
            'Database SQLite untuk Aplikasi Ringan',
            'Pemrograman Node.js untuk Backend',
            'Desain Presentasi Profesional dengan PowerPoint',
            'Database Cassandra untuk Big Data',
            'Pemrograman Vue.js untuk Frontend',
            'Desain Brosur dengan Affinity Designer',
            'Database Elasticsearch untuk Pencarian Cepat',
            'Pemrograman Angular untuk Enterprise App',
            'Desain Mockup Produk dengan Figma',
            'Database Neo4j untuk Graph Database'
        ];
        $data = [];
        for ($i = 0; $i < 50; $i++) {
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
