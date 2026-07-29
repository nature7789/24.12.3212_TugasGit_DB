@extends('layouts.admin')

@section('page_title', 'Edit Jabatan')

@section('content')
<div class="bg-white p-6 border border-gray-200 rounded shadow-sm max-w-lg">
    <form action="{{ route('admin.jabatan.update', $jabatan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700 mb-2 font-medium">Nama Jabatan</label>
            <input type="text" name="name" value="{{ $jabatan->name }}" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>
        <div class="mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update Data</button>
            <a href="{{ route('admin.jabatan.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded ml-2">Batal</a>
        </div>
    </form>
</div>
@endsection