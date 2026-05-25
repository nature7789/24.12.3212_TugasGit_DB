<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\Partner; // <-- Tambahan: Import model Partner ke sini

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua kategori untuk tombol filter
        $categories = Category::all();

        // Ambil semua data partner untuk ditampilkan di bawah (Soal 4)
        $partners = Partner::all(); // <-- Tambahan: Mengambil isi tabel partner

        // Mulai query pencarian event
        $query = Event::query();

        // Jika di URL ada "?category=...", maka filter eventnya
        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Ambil hasil event-nya
        $events = $query->latest()->get();

        // Kirim ke halaman depan (cek apakah pakai welcome atau home)
        // Tambahan: Pastikan variabel 'partners' ikut dikirim ke dalam fungsi compact
        return view('welcome', compact('categories', 'events', 'partners'));
    }
}