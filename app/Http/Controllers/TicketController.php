<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function show(Transaction $transaction)
    {
        // Panggil data transaksi sekalian bawa data event-nya
        $transaction->load('event');
        
        return view('ticket.show', compact('transaction'));
    }
}