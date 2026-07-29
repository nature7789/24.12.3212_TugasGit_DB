<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Tambahkan ini untuk upload file

class EventController extends Controller
{
    public function index()
    {
        $organizerId = Auth::user()->organizer_id;
        $events = Event::where('organizer_id', $organizerId)->latest()->get();
        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('organizer.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'date' => 'required|date',
            'location' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'poster_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar
        ]);

        $data = $request->except('poster_path'); // Ambil data tanpa file
        $data['organizer_id'] = Auth::user()->organizer_id;

        // Proses upload file
        if ($request->hasFile('poster_path')) {
            // Simpan file ke folder storage/app/public/posters
            $file = $request->file('poster_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('posters', $filename, 'public');
            $data['poster_path'] = $path; // Simpan path ke database (contoh: posters/namafile.jpg)
        }

        Event::create($data);

        return redirect()->route('organizer.events.index')->with('success', 'Event berhasil dibuat!');
    }

    public function edit(Event $event)
    {
        if ($event->organizer_id !== Auth::user()->organizer_id) {
            abort(403, 'Anda tidak memiliki akses ke event ini.');
        }

        $categories = Category::all();
        return view('organizer.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->organizer_id !== Auth::user()->organizer_id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'date' => 'required|date',
            'location' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'poster_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('poster_path');

        // Proses update gambar
        if ($request->hasFile('poster_path')) {
            // Hapus gambar lama jika ada (opsional, biar ga numpuk di server)
            if ($event->poster_path && Storage::disk('public')->exists($event->poster_path)) {
                Storage::disk('public')->delete($event->poster_path);
            }

            // Upload gambar baru
            $file = $request->file('poster_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('posters', $filename, 'public');
            $data['poster_path'] = $path;
        }

        $event->update($data);

        return redirect()->route('organizer.events.index')->with('success', 'Event berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        if ($event->organizer_id !== Auth::user()->organizer_id) {
            abort(403);
        }

        // Hapus juga gambar dari storage saat event dihapus (Best practice)
        if ($event->poster_path && Storage::disk('public')->exists($event->poster_path)) {
            Storage::disk('public')->delete($event->poster_path);
        }

        $event->delete();
        return redirect()->route('organizer.events.index')->with('success', 'Event berhasil dihapus!');
    }
}