<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Partner;
use App\Models\Organizer;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str; // <--- Tambahkan ini agar Slug berfungsi

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Superadmin (Pakai updateOrCreate biar ga error duplicate)
        User::updateOrCreate(
            ['email' => 'admin@amikom.ac.id'],
            [
                'name' => 'Admin Amikom',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // 2. Buat Partner (Partners table di DB kamu ga ada kolom description)
        $partner = Partner::create([
            'name' => 'Amikom Event Partner',
        ]);

        // 3. Buat Organizer (Tenant)
        $organizer = Organizer::create([
            'name' => 'HIMA Teknologi Informasi',
            'email' => 'hima_ti@gmail.com',
            'password' => bcrypt('password123'), 
            'is_active' => true,
        ]);

        // 4. Akun User Organizer (Pakai updateOrCreate)
        User::updateOrCreate(
            ['email' => 'hima_ti@gmail.com'],
            [
                'name' => 'HIMA TI Admin',
                'password' => bcrypt('password123'),
                'role' => 'organizer',
                'organizer_id' => $organizer->id, 
            ]
        );

        // 5. Insert Kategori Event (PERBAIKAN: TAMBAHKAN SLUG)
        $catWorkshop = Category::create([
            'name' => 'Workshop Kreatif',
            'slug' => Str::slug('Workshop Kreatif')
        ]);   
        $catOlahraga = Category::create([
            'name' => 'Kompetisi Olahraga',
            'slug' => Str::slug('Kompetisi Olahraga')
        ]);
        $catSeni = Category::create([
            'name' => 'Pameran Seni',
            'slug' => Str::slug('Pameran Seni')
        ]);

        // 6. Insert Event (Gambar sudah disesuaikan dengan screenshot VS Code kamu)
        Event::create([
            'partner_id' => $partner->id,
            'organizer_id' => $organizer->id,
            'category_id' => $catWorkshop->id,
            'title' => 'Mastering Smartphone Photography',
            'description' => 'Bongkar trik rahasia motret estetik layaknya pro cuma pakai kamera HP.',
            'date' => '2026-06-20 09:00:00',
            'location' => 'Ruang Kelas 2.3',
            'price' => 35000,
            'stock' => 40,
            'poster_path' => 'posters/AiMxdD2fAtRxI1lm1NihiunnMNmkXJBnWXgkA45T.jpg',
        ]);
        
        Event::create([
            'partner_id' => $partner->id,
            'organizer_id' => $organizer->id,
            'category_id' => $catWorkshop->id,
            'title' => 'Kelas Cepat Bikin Podcast',
            'description' => 'Dari nulis naskah sampai upload ke Spotify, dibahas tuntas di sini!',
            'date' => '2026-07-05 13:00:00',
            'location' => 'Lab Audio Visual',
            'price' => 50000,
            'stock' => 30,
            'poster_path' => 'posters/CUsL7hnbKJqjGUZi6WqlvjzUjrcFJd0EWZR9WLz1.webp',
        ]);

        Event::create([
            'partner_id' => $partner->id,
            'organizer_id' => $organizer->id,
            'category_id' => $catOlahraga->id,
            'title' => 'Futsal Rektor Cup 2026',
            'description' => 'Ajang bergengsi antar fakultas. Siapkan timmu dan rebut piala bergilir Rektor!',
            'date' => '2026-08-10 08:00:00',
            'location' => 'GOR Amikom',
            'price' => 150000, 
            'stock' => 16, 
            'poster_path' => 'posters/UQnjXfbjj3eqvr9hyBKMas1jScqFIVmzGw8omlxjp.jpg',
        ]);

        Event::create([
            'partner_id' => $partner->id,
            'organizer_id' => $organizer->id,
            'category_id' => $catOlahraga->id,
            'title' => 'Turnamen Basket 3x3 Campus Edition',
            'description' => 'Kompetisi basket jalanan 3 lawan 3 paling seru dan menantang tahun ini.',
            'date' => '2026-08-15 15:00:00',
            'location' => 'Lapangan Basket Outdoor',
            'price' => 100000,
            'stock' => 24,
            'poster_path' => 'posters/drXkBACJ3TOn0BFGuv6dgCvko2qjFA5t5GOhVCdL.jpg',
        ]);

        Event::create([
            'partner_id' => $partner->id,
            'organizer_id' => $organizer->id,
            'category_id' => $catSeni->id,
            'title' => 'Pameran Lukisan Digital Mahasiswa',
            'description' => 'Menampilkan karya-karya ilustrasi terbaik dari mahasiswa desain berbagai genre.',
            'date' => '2026-09-01 10:00:00',
            'location' => 'Lobi Utama Gedung',
            'price' => 10000,
            'stock' => 500,
            'poster_path' => 'posters/xonjjEflymFi83PYiTz2S4n4hKvxEXkCJC8ve2W5.jpg',
        ]);

        Event::create([
            'partner_id' => $partner->id,
            'organizer_id' => $organizer->id,
            'category_id' => $catSeni->id,
            'title' => 'Amikom Short Film Fest',
            'description' => 'Nonton bareng dan bedah film pendek karya sineas muda berbakat kampus kita.',
            'date' => '2026-09-10 19:00:00',
            'location' => 'Cinema Room Unit 6',
            'price' => 20000,
            'stock' => 150,
            'poster_path' => 'posters/Y7kphfxXxDozLJ7VQ5qraL02xGqeMEBhGsLdDNVS.jpg',
        ]);
    }
}