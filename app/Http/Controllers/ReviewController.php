<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $eventId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
            'guest_name' => 'nullable|string|max:50'
        ]);

        $event = Event::findOrFail($eventId);

        // PERBAIKAN LOGIKA: Jika mereka mengisi guest_name, user_id dipaksa NULL (walaupun mereka sedang login Google)
        if ($request->filled('guest_name')) {
            $userId = null;
            $guestName = $request->guest_name;
        } else {
            $userId = Auth::check() ? Auth::id() : null;
            $guestName = null;
        }

        Review::create([
            'user_id' => $userId,
            'event_id' => $eventId,
            'rating' => $request->rating,
            'review' => $request->review,
            'guest_name' => $guestName,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda telah disimpan.');
    }
}