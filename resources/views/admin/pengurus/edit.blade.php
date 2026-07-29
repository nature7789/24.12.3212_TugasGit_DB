@extends('layouts.admin')

@section('page_title', 'Edit Pengurus')

@section('content')
<div class="bg-white p-6 border border-gray-200 rounded shadow-sm max-w-lg">
    <form action="{{ route('admin.pengurus.update', $pengurus->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 mb-2 font-medium">Nama Pengurus</label>
            <input type="text" name="name" value="{{ $pengurus->name }}" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2 font-medium">Jabatan</label>
            <select name="jabatan_id" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-blue-500 bg-white">
                <option value="">-- Pilih Jabatan --</option>
                @foreach($jabatans as $j)
                    <option value="{{ $j->id }}" {{ $pengurus->jabatan_id == $j->id ? 'selected' : '' }}>{{ $j->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2 font-medium">Gaji (Rp)</label>
            <input type="number" name="salary" value="{{ (int)$pengurus->salary }}" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 mb-2 font-medium">Deskripsi Pekerjaan</label>
            <textarea name="description" rows="3" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-blue-500">{{ $pengurus->description }}</textarea>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update Data</button>
            <a href="{{ route('admin.pengurus.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded ml-2">Batal</a>
        </div>
    </form>
</div>
@endsection