@extends('layouts.app')

@section('content')

<main class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-12">
    {{-- SIDEBAR KIRI --}}
    <div class="lg:col-span-1">
        <div class="sticky top-32">
            <img src="{{ ($event->poster_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($event->poster_path)) ? asset('storage/' . $event->poster_path) : 'https://placehold.co/400x600' }}" alt="{{ $event->title }}"
                class="w-full rounded-[2.5rem] shadow-2xl border-8 border-white object-cover aspect-[3/4]">
            
            <div class="mt-8 p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <h4 class="font-bold mb-4">Penyelenggara</h4>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold">AH</div>
                    <div>
                        <p class="font-bold text-slate-800">AmikomEventHub</p>
                        <p class="text-xs text-slate-500">Verified Organizer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="lg:col-span-2 space-y-12">
        <div class="space-y-4">
            <span class="px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">{{ $event->category->name ?? 'Umum' }}</span>
            
            <h1 class="text-4xl md:text-5xl font-black leading-tight">{{ $event->title }}</h1>
            
            <div class="flex flex-wrap gap-6 text-slate-500 font-medium">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($event->date)->format('d F Y, H:i') }} WIB</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>{{ $event->location }}</span>
                </div>
            </div>
        </div>

        <div class="prose prose-slate max-w-none">
            <h3 class="text-2xl font-bold mb-4">Deskripsi Event</h3>
            <p class="text-lg text-slate-600 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
        </div>

        <div class="bg-indigo-600 rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl shadow-indigo-200 relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
                <div>
                    <p class="text-indigo-200 font-bold uppercase tracking-widest text-sm mb-2">Harga Tiket</p>
                    <h2 class="text-5xl font-black">Rp {{ number_format($event->price, 0, ',', '.') }} <span class="text-lg font-medium text-indigo-200">/ orang</span></h2>
                    <p class="mt-4 text-indigo-100 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Sisa stok: <span class="font-bold underline">{{ $event->stock }} Tiket lagi!</span>
                    </p>
                </div>
                <div>
                    <a href="{{ url('checkout/' . $event->id) }}" class="inline-block px-10 py-5 bg-white text-indigo-600 rounded-2xl font-black text-xl hover:scale-105 transition-transform shadow-xl">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-white opacity-10 rounded-full"></div>
            <div class="absolute -left-10 -top-10 w-32 h-32 bg-indigo-400 opacity-20 rounded-full"></div>
        </div>

        <div class="space-y-4">
            <h3 class="text-xl font-bold">Kebijakan Tiket</h3>
            <ul class="space-y-3 text-slate-500">
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-green-500 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    E-Ticket akan dikirimkan otomatis setelah pembayaran berhasil.
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-green-500 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Tiket dapat discan di pintu masuk (Check-in).
                </li>
                <li class="flex items-start gap-2 text-rose-500">
                    <svg class="w-5 h-5 text-rose-500 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tiket yang sudah dibeli tidak dapat direfund.
                </li>
            </ul>
        </div>

        {{-- ================================================ --}}
        {{-- BAGIAN FITUR RATING & REVIEW (TANPA PERLU LOGIN) --}}
        {{-- ================================================ --}}
        <div class="border-t pt-8 mt-8">
            <h3 class="text-2xl font-bold mb-6">Ulasan & Penilaian</h3>

            {{-- FORM ULASAN (Bisa diisi siapa saja, tanpa login) --}}
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200 mb-8">
                <h4 class="font-bold mb-3">Berikan Ulasan Anda</h4>
                <form action="{{ route('reviews.store', $event->id) }}" method="POST">
                    @csrf

                    {{-- Input Nama (wajib diisi) --}}
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Anda</label>
                        <input type="text" name="guest_name" required class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Tulis nama kamu...">
                        @error('guest_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Rating (1-5 Bintang)</label>
                        <div class="flex gap-6">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" required class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-yellow-400 text-xl">
                                        @for($j = 1; $j <= 5; $j++)
                                            @if($j <= $i) ★ @else ☆ @endif
                                        @endfor
                                    </span>
                                </label>
                            @endfor
                        </div>
                        @error('rating') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Testimoni</label>
                        <textarea name="review" rows="3" class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Tulis pengalaman kamu mengikuti acara ini..."></textarea>
                        @error('review') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-indigo-700 transition">Kirim Ulasan</button>
                </form>
            </div>

            {{-- Pesan Sukses / Error --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            {{-- DAFTAR ULASAN --}}
            @if($event->reviews->count() > 0)
                <div class="space-y-6">
                    @foreach($event->reviews as $review)
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            {{-- PERBAIKAN: Tampilkan nama guest jika ada, jika tidak baru user, terakhir Anonim --}}
                            <div class="font-bold text-indigo-700 text-lg">
                                {{ $review->guest_name ?? $review->user->name ?? 'Anonim' }}
                                
                                {{-- PERBAIKAN: Centang Verifikasi hanya muncul jika user login ASLI dan TIDAK pakai nama tamu --}}
                                @if($review->user && !$review->guest_name)
                                    <span class="text-xs text-green-500 ml-2">✓ Terverifikasi</span>
                                @endif
                            </div>
                            <div class="text-yellow-400 text-xl">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating) ★ @else ☆ @endif
                                @endfor
                            </div>
                        </div>
                        <div class="text-slate-400 text-xs mb-2">
                            {{ $review->created_at->diffForHumans() }}
                        </div>
                        @if($review->review)
                            <p class="text-slate-700 leading-relaxed">{{ $review->review }}</p>
                        @else
                            <p class="text-slate-400 italic text-sm">Tidak ada testimoni tertulis.</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-400 italic text-center py-4">Belum ada ulasan untuk acara ini. Jadilah yang pertama!</p>
            @endif
        </div>
        {{-- ================================================ --}}

    </div>
</main>

@endsection