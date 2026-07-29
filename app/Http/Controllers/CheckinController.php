<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    // Menampilkan Halaman Scanner
    public function index()
    {
        return view('checkin.scanner');
    }

    // API Validasi QR Code (Dipanggil saat scan berhasil)
    public function validateTicket(Request $request)
    {
        // Ambil kode yang dikirim dari scanner
        $code = $request->input('code');
        
        // 1. Coba cari berdasarkan ticket_code (format TCK-...)
        $ticket = Transaction::where('ticket_code', $code)->first();

        // 2. Jika tidak ditemukan, coba cari berdasarkan order_id (format TRX-...)
        if (!$ticket) {
            $ticket = Transaction::where('order_id', $code)->first();
        }

        // Jika tetap tidak ditemukan, kembalikan error
        if (!$ticket) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tiket tidak ditemukan! Pastikan QR Code yang discan adalah E-Ticket yang valid.'
            ]);
        }

        // Jika tiket sudah digunakan (status used)
        if ($ticket->status === 'used') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tiket sudah pernah digunakan!'
            ]);
        }

        // Jika tiket ditemukan dan masih valid, ubah status menjadi used
        $ticket->update(['status' => 'used']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Check-in Berhasil!'
        ]);
    }
}