@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Edit Event: {{ $event->title }}</h1>
    
    <form action="{{ route('organizer.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-md">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block font-bold mb-2">Judul Event</label>
            <input type="text" name="title" value="{{ $event->title }}" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-2">Deskripsi</label>
            <textarea name="description" class="w-full border p-2 rounded" required>{{ $event->description }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-2">Kategori</label>
            <select name="category_id" class="w-full border p-2 rounded" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $event->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-2">Poster / Gambar Event</label>
            
            {{-- Tampilkan gambar lama jika ada --}}
            @if($event->poster_path)
                <div class="mb-2">
                    <p class="text-xs text-slate-500 mb-1">Gambar Saat Ini:</p>
                    <img src="{{ asset('storage/' . $event->poster_path) }}" alt="Poster" class="w-32 h-32 object-cover rounded border">
                </div>
            @endif

            <input type="file" name="poster_path" class="w-full border p-2 rounded bg-white" accept="image/*">
            <p class="text-xs text-slate-400 mt-1">Kosongkan jika tidak ingin mengubah gambar. Format: JPG, PNG, GIF. Maks 2MB.</p>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-bold mb-2">Tanggal & Waktu</label>
                <input type="datetime-local" name="date" value="{{ \Carbon\Carbon::parse($event->date)->format('Y-m-d\TH:i') }}" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block font-bold mb-2">Lokasi</label>
                <input type="text" name="location" value="{{ $event->location }}" class="w-full border p-2 rounded" required>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block font-bold mb-2">Harga (Rp)</label>
                <input type="number" name="price" value="{{ $event->price }}" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block font-bold mb-2">Stok Tiket</label>
                <input type="number" name="stock" value="{{ $event->stock }}" class="w-full border p-2 rounded" required>
            </div>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 transition">
            Update Event
        </button>
    </form>
</div>
@endsection