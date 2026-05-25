@extends('layouts.app')

@section('content')

    <section class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-12">
        <div class="flex-1 space-y-8">
            <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">
                #1 Event Platform
            </span>
            <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
                Temukan & Pesan <span class="text-indigo-600">Tiket Event</span> Impianmu.
            </h1>
            <p class="text-lg text-slate-500 max-w-lg leading-relaxed">
                Dari konser musik hingga workshop teknologi, semua ada di genggamanmu. Pesan aman & cepat dengan Midtrans.
            </p>
            <div class="flex gap-4">
                <a href="#events" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-indigo-200 hover:scale-105 transition-transform">
                    Mulai Jelajah
                </a>
                <a href="#" class="px-8 py-4 border-2 border-slate-200 rounded-2xl font-bold text-lg hover:border-indigo-600 hover:text-indigo-600 transition">
                    Cara Pesan
                </a>
            </div>
        </div>
        <div class="flex-1 relative">
            <div class="absolute -top-10 -left-10 w-64 h-64 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
            <img src="{{ asset('assets/concert.png') }}" alt="Concert" class="rounded-[2rem] shadow-2xl relative z-10 w-full object-cover aspect-[4/5] object-center">

            <div class="absolute -bottom-6 -left-6 glass p-6 rounded-2xl shadow-xl z-20 border border-white bg-white/80 backdrop-blur">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase">Terverifikasi</p>
                        <p class="font-bold">Pembayaran Aman via Midtrans</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="events" class="max-w-7xl mx-auto px-6 py-20">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
            <div>
                <h2 class="text-3xl font-extrabold mb-2">Event Terdekat</h2>
                <p class="text-slate-500 font-medium">Jangan sampai ketinggalan acara seru minggu ini!</p>
            </div>
            
            <div class="flex gap-2 flex-wrap">
                <a href="/" class="p-3 border rounded-xl {{ !request('category') ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-50 hover:text-indigo-600' }} font-semibold transition">
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    <a href="/?category={{ $cat->slug }}" class="p-3 border rounded-xl {{ request('category') == $cat->slug ? 'bg-indigo-600 text-white' : 'hover:bg-indigo-50 hover:text-indigo-600' }} font-semibold transition">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($events as $event)
                <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden">
                    <div class="relative overflow-hidden aspect-[3/4] bg-indigo-500 flex items-center justify-center">
                        @if(!empty($event->poster_path))
                            <img src="{{ asset('storage/' . $event->poster_path) }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="text-white text-center p-6">
                                <p class="font-bold text-lg">{{ $event->title }}</p>
                                <p class="text-sm opacity-80">Amikom Event</p>
                            </div>
                        @endif
                        
                        <div class="absolute top-4 left-4 px-3 py-1 bg-white/90 backdrop-blur rounded-lg text-xs font-bold uppercase text-indigo-600">
                            {{ $event->category->name ?? '-' }}
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">{{ $event->title }}</h3>
                        <div class="flex items-center gap-2 text-slate-500 text-sm mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ \Carbon\Carbon::parse($event->date)->format('d F Y, H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t">
                            <span class="text-2xl font-black text-indigo-600">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                            <a href="#" class="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold hover:bg-indigo-600 hover:text-white transition">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-slate-500">
                    Belum ada event untuk kategori ini.
                </div>
            @endforelse
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-16 mb-20 bg-white rounded-3xl border border-slate-100 shadow-sm text-center">
        <h2 class="text-3xl font-extrabold text-slate-800 mb-2">Didukung Oleh Mitra Kami</h2>
        <p class="text-slate-500 font-medium mb-10">Berkolaborasi dengan brand terbaik untuk menghadirkan event berkualitas.</p>
        
        <div class="flex flex-wrap justify-center gap-10 items-center">
            @forelse($partners as $partner)
                <div class="group flex flex-col items-center">
                    <div class="w-36 h-24 flex items-center justify-center p-4 bg-slate-50 rounded-2xl group-hover:bg-white group-hover:shadow-xl transition-all duration-300 border border-transparent group-hover:border-slate-100">
                        <img src="{{ $partner->logo_url ?? 'https://placehold.co/120x50/e2e8f0/64748b?text=Logo' }}" alt="{{ $partner->name }}" class="max-h-full max-w-full object-contain grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition duration-300">
                    </div>
                    <p class="text-sm font-bold text-slate-600 mt-4 group-hover:text-indigo-600 transition-colors">{{ $partner->name }}</p>
                </div>
            @empty
                <p class="text-slate-400 italic">Belum ada data partner. Silakan tambahkan melalui halaman Admin.</p>
            @endforelse
        </div>
    </section>

@endsection