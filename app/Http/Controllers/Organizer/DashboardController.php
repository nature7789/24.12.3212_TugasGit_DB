<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $organizerId = Auth::user()->organizer_id;

        // PERBAIKAN: Gunakan whereIn untuk mencari status 'paid' ATAU 'success'
        $sales = Transaction::where('organizer_id', $organizerId)
                    ->whereIn('status', ['paid', 'success'])
                    ->select(DB::raw('DATE(created_at) as date'), DB::raw('sum(total_price) as total'))
                    ->groupBy('date')
                    ->orderBy('date', 'ASC')
                    ->get();

        $totalRevenue = $sales->sum('total');

        return view('organizer.dashboard', compact('sales', 'totalRevenue'));
    }
}