<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'event'])->latest();

        // Fitur Search (Cari berdasarkan nama event, user, atau guest)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('event', function ($eventQ) use ($search) {
                    $eventQ->where('title', 'LIKE', "%{$search}%");
                })->orWhereHas('user', function ($userQ) use ($search) {
                    $userQ->where('name', 'LIKE', "%{$search}%");
                })->orWhere('guest_name', 'LIKE', "%{$search}%");
            });
        }

        $reviews = $query->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Ulasan berhasil dihapus!');
    }
}