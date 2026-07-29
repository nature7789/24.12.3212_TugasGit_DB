<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Review; // Tambahkan ini untuk mengambil data Review
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index(Request $request)
    {
        $query = Partner::query();
        
        // Fitur Search
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $partners = $query->latest()->get();
        return view('admin.partners.index', compact('partners'));
    }

    // TAMBAHAN: Fungsi Show untuk menampilkan detail profil penyelenggara beserta review-nya
    public function show($id)
    {
        $partner = Partner::findOrFail($id);

        // Ambil semua review dari event yang dimiliki oleh partner ini
        $reviews = Review::whereHas('event', function($q) use ($id) {
            $q->where('partner_id', $id);
        })->with('user')->latest()->get();

        // Hitung rata-rata rating untuk nilai tambah di UI
        $averageRating = $reviews->avg('rating');

        return view('admin.partners.show', compact('partner', 'reviews', 'averageRating'));
    }

    public function store(Request $request)
    {
        Partner::create($request->all());
        return back()->with('success', 'Partner berhasil ditambahkan!');
    }

    public function update(Request $request, Partner $partner)
    {
        $partner->update($request->all());
        return back()->with('success', 'Partner berhasil diedit!');
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();
        return back()->with('success', 'Partner berhasil dihapus!');
    }
}