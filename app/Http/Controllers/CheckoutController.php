<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Event $event)
    {
        $categories = \App\Models\Category::all();
        return view('checkout.create', compact('event', 'categories'));
    }

    public function store(Request $request, Event $event)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);

        if ($event->stock <= 0) {
            return back()->with('error', 'Mohon maaf, tiket untuk acara ini sudah habis.');
        }

        $orderId = 'TRX-' . time() . '-' . Str::random(5);

        // =============================================
        // FITUR BYPASS ACARA GRATIS (Rp 0) - BENAR-BENAR GRATIS
        // =============================================
        if ($event->price == 0) {
            // Total harga 0, tanpa biaya layanan
            $totalPrice = 0;

            $transaction = Transaction::create([
                'event_id'       => $event->id,
                'organizer_id'   => $event->organizer_id,
                'order_id'       => $orderId,
                'ticket_code'    => 'TCK-' . $orderId, // <--- TAMBAHAN KODE TIKET
                'customer_name'  => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'total_price'    => $totalPrice,
                'status'         => 'Pending',
            ]);

            // Langsung update sukses, lewati Midtrans, dan kurangi stok
            $transaction->update(['status' => 'success', 'snap_token' => null]);
            $event->decrement('stock');

            return redirect()->route('checkout.success', $transaction->order_id);
        }

        // =============================================
        // LOGIKA UNTUK ACARA BERBAYAR (Masuk ke Midtrans)
        // =============================================
        // Biaya layanan 5000 hanya ditambahkan untuk event berbayar
        $totalPrice = $event->price + 5000;

        $transaction = Transaction::create([
            'event_id'       => $event->id,
            'organizer_id'   => $event->organizer_id,
            'order_id'       => $orderId,
            'ticket_code'    => 'TCK-' . $orderId, // <--- TAMBAHAN KODE TIKET
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'total_price'    => $totalPrice,
            'status'         => 'Pending',
        ]);

        // =============================================
        // KONFIGURASI MIDTRANS
        // =============================================
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->customer_name,
                'email' => $request->customer_email,
                'phone' => $request->customer_phone,
            ],
        ];

        try {
            // 1. Ambil token Midtrans
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // 2. Simpan token
            $transaction->snap_token = $snapToken;
            $transaction->save();

            // 3. Redirect ke halaman pembayaran
            return redirect()->route('checkout.payment', $transaction->order_id);

        } catch (\Throwable $e) {
            $transaction->delete();
            dd([
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine()
            ]);
        }
    }

    public function payment($order_id)
    {
        $transaction = Transaction::with('event')
                        ->where('order_id', $order_id)
                        ->firstOrFail();

        return view('checkout.payment', [
            'transaction' => $transaction,
            'snapToken'   => $transaction->snap_token,
        ]);
    }

    public function success($order_id)
    {
        $transaction = Transaction::with('event')->where('order_id', $order_id)->firstOrFail();
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = false;
        try {
            $status = \Midtrans\Transaction::status($order_id);
            if ($status) {
                $trx_status = is_array($status) ? ($status['transaction_status'] ?? '') : ($status->transaction_status ?? '');
                if (in_array($trx_status, ['settlement', 'capture'])) {
                    if (strtolower($transaction->status) === 'pending') {
                        $transaction->update(['status' => 'success']);
                        if ($transaction->event && $transaction->event->stock > 0) {
                            $transaction->event->decrement('stock');
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Transaksi tidak ditemukan atau gagal diproses.');
        }
        return view('checkout.success', compact('transaction'));
    }
}