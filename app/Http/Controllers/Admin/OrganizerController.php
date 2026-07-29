<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizer;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class OrganizerController extends Controller
{
    public function index()
    {
        // Ambil semua data organizer
        $organizers = Organizer::withCount('events')->get();

        // Hitung total pendapatan per organizer (dari tabel transactions yang statusnya success/paid)
        $revenues = Transaction::whereIn('status', ['success', 'paid'])
            ->join('events', 'transactions.event_id', '=', 'events.id')
            ->selectRaw('events.organizer_id, sum(transactions.total_price) as total')
            ->groupBy('events.organizer_id')
            ->pluck('total', 'events.organizer_id');

        return view('admin.organizers.index', compact('organizers', 'revenues'));
    }

    public function store(Request $request)
    {
        $organizer = Organizer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        User::create([
            'name' => $request->name . ' Admin',
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'role' => 'organizer',
            'organizer_id' => $organizer->id,
        ]);

        return back()->with('success', 'Tenant Organizer berhasil dibuat!');
    }
}