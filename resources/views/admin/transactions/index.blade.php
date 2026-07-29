@extends('layouts.admin')

@section('title', 'Laporan Transaksi - Admin')

@section('page_title', 'Laporan Transaksi')
@section('page_subtitle', 'Pantau arus kas dan penjualan tiket Anda dengan tampilan modern.')

@section('content')
<div class="bg-white rounded-3xl border border-slate-100 shadow-2xl shadow-slate-200/40 overflow-hidden">
    
    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-slate-50 to-white">
        <div>
            <h3 class="font-black text-slate-800 text-lg tracking-tight">Daftar Transaksi Terbaru</h3>
            <p class="text-xs text-slate-500 mt-1 font-medium">Menampilkan seluruh data pesanan tiket masuk</p>
        </div>
        <span class="bg-indigo-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-200 tracking-wide">
            Total: {{ $transactions->total() }} Pesanan
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-white text-slate-400 uppercase text-[10px] font-black tracking-widest border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5">Order ID</th>
                    <th class="px-8 py-5">Detail Pembeli</th>
                    <th class="px-8 py-5">Event</th>
                    <th class="px-8 py-5">Tanggal</th>
                    <th class="px-8 py-5">Status</th>
                    <th class="px-8 py-5 text-right">Total Tagihan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-50/80 transition-all duration-300 group {{ $trx->status == 'pending' ? 'bg-slate-50/30' : '' }}">
                        
                        <td class="px-8 py-5 align-middle">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white text-slate-600 rounded-lg font-mono text-[11px] font-bold border border-dashed border-slate-300 shadow-sm group-hover:border-indigo-300 group-hover:text-indigo-600 transition-colors">
                                # {{ $trx->order_id }}
                            </div>
                        </td>

                        <td class="px-8 py-5 align-middle">
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-lg shrink-0 border border-indigo-100 shadow-inner">
                                    {{ strtoupper(substr($trx->customer_name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-extrabold text-slate-800 text-sm mb-1">{{ $trx->customer_name }}</p>
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        {{ $trx->customer_email }}
                                    </div>
                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium mt-0.5">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $trx->customer_phone }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-8 py-5 align-middle">
                            <p class="font-bold text-slate-700 text-sm">{{ $trx->event->title ?? 'Event Dihapus' }}</p>
                        </td>

                        <td class="px-8 py-5 align-middle">
                            <div class="flex flex-col">
                                <span class="font-bold text-slate-700 text-sm">{{ $trx->created_at->format('d M Y') }}</span>
                                <span class="text-[11px] text-slate-500 font-medium flex items-center gap-1 mt-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $trx->created_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </td>

                        <td class="px-8 py-5 align-middle">
                            @if($trx->status === 'settlement' || $trx->status === 'success')
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-50 text-emerald-700 rounded-full text-[10px] font-black tracking-widest ring-1 ring-emerald-200/60 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></span>
                                    SUCCESS
                                </span>
                            @elseif($trx->status === 'pending')
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-amber-50 text-amber-700 rounded-full text-[10px] font-black tracking-widest ring-1 ring-amber-200/60 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse shadow-[0_0_8px_rgba(245,158,11,0.8)]"></span>
                                    PENDING
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-rose-50 text-rose-700 rounded-full text-[10px] font-black tracking-widest ring-1 ring-rose-200/60 shadow-sm uppercase">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    {{ $trx->status }}
                                </span>
                            @endif
                        </td>

                        <td class="px-8 py-5 align-middle text-right">
                            <span class="font-black text-slate-800 text-lg tracking-tight">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100 shadow-sm">
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <h4 class="text-lg font-black text-slate-600">Belum Ada Transaksi</h4>
                                <p class="text-slate-400 text-sm mt-1 font-medium">Transaksi penjualan tiket akan otomatis muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-8 py-5 border-t border-slate-100 bg-slate-50/50">
        {{ $transactions->links() }}
    </div>
</div>
@endsection