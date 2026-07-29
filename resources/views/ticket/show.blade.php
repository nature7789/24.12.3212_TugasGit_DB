<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-indigo-600 flex items-center justify-center min-h-screen py-10 font-sans">
    <div class="text-center w-full max-w-sm px-4">
        
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full border-2 border-white text-white mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h1 class="text-2xl font-bold text-white mb-1">Pembayaran Berhasil!</h1>
        <p class="text-indigo-200 text-xs mb-8">Tiket Anda telah terbit dan siap digunakan.</p>

        <div class="bg-white rounded-[2rem] p-6 shadow-2xl relative text-left">
            
            <div class="absolute w-8 h-8 bg-indigo-600 rounded-full -left-4 top-[100px]"></div>
            <div class="absolute w-8 h-8 bg-indigo-600 rounded-full -right-4 top-[100px]"></div>

            <div class="text-center border-b-2 border-dashed border-slate-200 pb-6 mb-6">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">E-Ticket Resmi</p>
                <h2 class="text-lg font-black text-slate-800">{{ $transaction->event->title ?? 'Nama Event' }}</h2>
            </div>

            <div class="grid grid-cols-2 gap-y-6 gap-x-4 mb-6">
                <div>
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mb-1">Nama Pembeli</p>
                    <p class="font-bold text-sm text-slate-800">{{ $transaction->customer_name }}</p>
                </div>
                <div>
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mb-1">Tanggal & Waktu</p>
                    <p class="font-bold text-sm text-slate-800">{{ $transaction->event->date->format('Y-m-d') }}<br>22:55:00</p>
                </div>
                <div>
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mb-1">Order ID</p>
                    <p class="font-bold text-xs text-slate-800 break-words">{{ $transaction->order_id }}</p>
                </div>
                <div>
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mb-1">Lokasi</p>
                    <p class="font-bold text-sm text-slate-800">{{ $transaction->event->location ?? 'Ruang Cinema Amikom' }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl flex flex-col items-center justify-center mb-6 border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 mb-3 tracking-widest">SCAN QR UNTUK CHECK-IN</p>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $transaction->order_id }}" alt="QR Code" class="w-32 h-32 rounded-xl shadow-sm mix-blend-multiply">
            </div>

            <button onclick="window.print()" class="w-full bg-indigo-600 text-white font-bold py-3.5 rounded-xl hover:bg-indigo-700 transition mb-4 text-sm shadow-lg shadow-indigo-200">
                Cetak / Simpan PDF
            </button>
            
            <a href="/" class="block text-center text-xs font-bold text-slate-400 hover:text-indigo-600 transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>