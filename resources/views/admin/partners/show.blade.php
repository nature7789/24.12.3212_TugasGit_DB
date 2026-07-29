@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    
    <!-- Tombol Kembali -->
    <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium mb-4 transition">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali ke Daftar Partner
    </a>

    <!-- Header Profil Penyelenggara -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-8">
        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="w-20 h-20 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 font-black text-2xl">
                {{ substr($partner->name ?? 'P', 0, 1) }}
            </div>
            <div class="flex-1">
                <h1 class="text-3xl font-black text-slate-800">{{ $partner->name }}</h1>
                <p class="text-slate-500 mt-1">{{ $partner->description ?? 'Penyelenggara acara di AmikomEventHub' }}</p>
                <div class="flex gap-4 mt-3 text-sm">
                    <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-medium">
                        Total Event: {{ $partner->events->count() }}
                    </span>
                    <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-medium">
                        Total Ulasan: {{ $reviews->count() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- BAGIAN FITUR RATING & REVIEW (REKAM JEJAK ULASAN) -->
    <h3 class="font-bold text-2xl mt-8 mb-4 text-slate-800">Rekam Jejak Ulasan Peserta</h3>

    @if($reviews->count() > 0)
        <!-- Rata-rata Rating -->
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 inline-flex items-center gap-3 shadow-sm">
            <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
            </svg>
            <span class="font-bold text-lg">Rata-rata Rating: {{ number_format($averageRating, 1) }} / 5.0</span>
        </div>

        <!-- List Ulasan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 divide-y divide-slate-200">
            @foreach($reviews as $review)
            <div class="p-6 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-3">
                        {{-- PERBAIKAN: Avatar menampilkan inisial nama user login atau nama guest --}}
                        <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">
                            {{ substr($review->user->name ?? $review->guest_name ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            {{-- PERBAIKAN: Nama mengutamakan user login, lalu guest_name, lalu Anonim --}}
                            <div class="font-bold text-indigo-600 text-lg">{{ $review->user->name ?? $review->guest_name ?? 'Anonim' }}</div>
                            <div class="text-gray-500 text-xs">
                                {{ $review->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                    <!-- Tampilan Bintang -->
                    <div class="text-yellow-400 text-xl">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating) ★ @else ☆ @endif
                        @endfor
                    </div>
                </div>
                
                <div class="mt-2 pl-[3.25rem]">
                    @if($review->review)
                        <p class="text-slate-700 leading-relaxed">{{ $review->review }}</p>
                    @else
                        <p class="text-slate-400 italic">Peserta memberikan rating tanpa menuliskan testimoni.</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-10 text-center">
            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400 text-3xl">
                📝
            </div>
            <p class="text-slate-500 italic text-lg">Belum ada ulasan untuk acara dari penyelenggara ini.</p>
            <p class="text-sm text-slate-400 mt-1">Sistem akan menampilkan rekam jejak penilaian di sini setelah peserta memberikan ulasan.</p>
        </div>
    @endif

</div>
@endsection