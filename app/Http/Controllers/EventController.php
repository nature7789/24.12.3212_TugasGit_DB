<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    // Menampilkan halaman detail acara publik
    public function show(Event $event)
    {
        // PERBAIKAN: Load relasi reviews beserta user yang memberikan review
        // Ini memungkinkan kita memanggil $event->reviews dan $review->user->name di view
        $event->load('reviews.user');

        // Mengambil daftar kategori untuk keperluan menu (navbar/footer)
        $categories = Category::all();

        // Me-render view dengan membawa data kategori, data spesifik acara, dan reviewnya
        return view('event-detail', compact('categories', 'event'));
    }

    // Biarkan fungsi checkout tetap ada agar tidak error jika diakses
    public function checkout()
    {
        return view('checkout');
    }
}