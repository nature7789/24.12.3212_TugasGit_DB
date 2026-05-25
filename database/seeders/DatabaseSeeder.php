<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        \App\Models\User::create([
            'name' => 'Admin Amikom',
            'email' => 'admin@amikom.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Insert Kategori Event (Beda dari Modul Dosen)
        $catWorkshop = \App\Models\Category::create([
            'name' => 'Workshop Kreatif',
            'slug' => 'workshop-kreatif',
        ]);   
        
        $catOlahraga = \App\Models\Category::create([
            'name' => 'Kompetisi Olahraga',
            'slug' => 'kompetisi-olahraga',
        ]);

        $catSeni = \App\Models\Category::create([
            'name' => 'Pameran Seni',
            'slug' => 'pameran-seni',
        ]);

        // 3. Insert Sampel 6 Event yang Unik
        
        // Event 1
        \App\Models\Event::create([
            'category_id' => $catWorkshop->id,
            'title' => 'Mastering Smartphone Photography',
            'description' => 'Bongkar trik rahasia motret estetik layaknya pro cuma pakai kamera HP.',
            'date' => '2026-06-20 09:00:00',
            'location' => 'Ruang Kelas 2.3',
            'price' => 35000,
            'stock' => 40,
            'poster_path' => 'posters/fotografi.png',
        ]);

        // Event 2
        \App\Models\Event::create([
            'category_id' => $catWorkshop->id,
            'title' => 'Kelas Cepat Bikin Podcast',
            'description' => 'Dari nulis naskah sampai upload ke Spotify, dibahas tuntas di sini!',
            'date' => '2026-07-05 13:00:00',
            'location' => 'Lab Audio Visual',
            'price' => 50000,
            'stock' => 30,
            'poster_path' => 'posters/podcast.png',
        ]);

        // Event 3
        \App\Models\Event::create([
            'category_id' => $catOlahraga->id,
            'title' => 'Futsal Rektor Cup 2026',
            'description' => 'Ajang bergengsi antar fakultas. Siapkan timmu dan rebut piala bergilir Rektor!',
            'date' => '2026-08-10 08:00:00',
            'location' => 'GOR Amikom',
            'price' => 150000, 
            'stock' => 16, 
            'poster_path' => 'posters/futsal.png',
        ]);

        // Event 4
        \App\Models\Event::create([
            'category_id' => $catOlahraga->id,
            'title' => 'Turnamen Basket 3x3 Campus Edition',
            'description' => 'Kompetisi basket jalanan 3 lawan 3 paling seru dan menantang tahun ini.',
            'date' => '2026-08-15 15:00:00',
            'location' => 'Lapangan Basket Outdoor',
            'price' => 100000,
            'stock' => 24,
            'poster_path' => 'posters/basket.png',
        ]);

        // Event 5
        \App\Models\Event::create([
            'category_id' => $catSeni->id,
            'title' => 'Pameran Lukisan Digital Mahasiswa',
            'description' => 'Menampilkan karya-karya ilustrasi terbaik dari mahasiswa desain berbagai genre.',
            'date' => '2026-09-01 10:00:00',
            'location' => 'Lobi Utama Gedung',
            'price' => 10000,
            'stock' => 500,
            'poster_path' => 'posters/lukisan.png',
        ]);

        // Event 6
        \App\Models\Event::create([
            'category_id' => $catSeni->id,
            'title' => 'Amikom Short Film Fest',
            'description' => 'Nonton bareng dan bedah film pendek karya sineas muda berbakat kampus kita.',
            'date' => '2026-09-10 19:00:00',
            'location' => 'Cinema Room Unit 6',
            'price' => 20000,
            'stock' => 150,
            'poster_path' => 'posters/filmfest.png',
        ]);
    }
}