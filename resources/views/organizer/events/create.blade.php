@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Buat Event Baru</h1>
    
    {{-- Tempat menampilkan error validasi yang "diam" tadi --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('organizer.events.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-md">
        @csrf
        <div class="mb-4">
            <label class="block font-bold mb-2">Judul Event</label>
            <input type="text" name="title" class="w-full border p-2 rounded @error('title') border-red-500 @enderror" value="{{ old('title') }}" required>
            @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-2">Deskripsi</label>
            <textarea name="description" class="w-full border p-2 rounded @error('description') border-red-500 @enderror" required>{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-2">Kategori</label>
            <select name="category_id" class="w-full border p-2 rounded @error('category_id') border-red-500 @enderror" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-bold mb-2">Poster / Gambar Event</label>
            <input type="file" name="poster_path" class="w-full border p-2 rounded bg-white @error('poster_path') border-red-500 @enderror" accept="image/*">
            @error('poster_path') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, GIF. Maks 2MB.</p>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-bold mb-2">Tanggal & Waktu</label>
                <input type="datetime-local" name="date" class="w-full border p-2 rounded @error('date') border-red-500 @enderror" value="{{ old('date') }}" required>
                @error('date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-bold mb-2">Lokasi</label>
                <input type="text" name="location" class="w-full border p-2 rounded @error('location') border-red-500 @enderror" value="{{ old('location') }}" required>
                @error('location') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block font-bold mb-2">Harga (Rp)</label>
                <input type="number" name="price" class="w-full border p-2 rounded @error('price') border-red-500 @enderror" value="{{ old('price') }}" required>
                @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-bold mb-2">Stok Tiket</label>
                <input type="number" name="stock" class="w-full border p-2 rounded @error('stock') border-red-500 @enderror" value="{{ old('stock') }}" required>
                @error('stock') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 transition">
            Simpan Event
        </button>
    </form>
</div>
@endsection