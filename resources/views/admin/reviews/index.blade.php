@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Kelola Semua Ulasan & Penilaian</h1>
        
        <!-- Form Pencarian -->
        <form method="GET" class="mt-4 md:mt-0 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Cari event atau nama user..." 
                   class="border border-slate-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-bold hover:bg-indigo-700 transition">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-500">
                <thead class="text-xs text-slate-700 uppercase bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Pengguna / Guest</th>
                        <th class="px-6 py-3">Event</th>
                        <th class="px-6 py-3">Rating</th>
                        <th class="px-6 py-3">Testimoni</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($reviews as $index => $review)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-medium">{{ $reviews->firstItem() + $index }}</td>
                        <td class="px-6 py-4 font-bold text-indigo-600">
                            {{ $review->guest_name ?? $review->user->name ?? 'Anonim' }}
                            @if($review->user && !$review->guest_name) 
                                <span class="text-xs font-normal text-green-500 ml-1">(User Terverifikasi)</span> 
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $review->event->title ?? 'Event Dihapus' }}</td>
                        <td class="px-6 py-4 text-yellow-400 text-lg">
                            @for($i = 1; $i <= 5; $i++) @if($i <= $review->rating) ★ @else ☆ @endif @endfor
                        </td>
                        <td class="px-6 py-4 max-w-[200px] truncate">{{ $review->review ?? '-' }}</td>
                        <td class="px-6 py-4 text-xs">{{ $review->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200">
            {{ $reviews->links() }}
        </div>
    </div>
</div>
@endsection