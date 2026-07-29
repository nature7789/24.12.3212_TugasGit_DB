@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Kelola Event Saya</h1>
        <a href="{{ route('organizer.events.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 transition">
            + Buat Event Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-indigo-600">{{ $event->title }}</h3>
                <p class="text-sm text-slate-500">{{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }} • {{ $event->location }}</p>
                <div class="mt-4 flex justify-end gap-3">
                    <a href="{{ route('organizer.events.edit', $event) }}" class="text-indigo-600 hover:underline text-sm font-bold">Edit</a>
                    <form action="{{ route('organizer.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline text-sm font-bold">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-slate-500 italic text-center py-10">Anda belum memiliki event. Buat event pertama Anda sekarang!</p>
    @endif
</div>
@endsection