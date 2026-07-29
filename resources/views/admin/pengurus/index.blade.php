@extends('layouts.admin')

@section('page_title', 'Data Pengurus')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.pengurus.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-block">Tambah Pengurus</a>
</div>

<div class="bg-white border border-gray-200 rounded shadow-sm overflow-x-auto">
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b border-gray-200">
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Jabatan</th>
                <th class="px-4 py-3 text-left">Gaji</th>
                <th class="px-4 py-3 text-center w-48">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penguruses as $item)
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3">{{ $item->name }}</td>
                <td class="px-4 py-3">{{ $item->jabatan->name ?? '-' }}</td>
                <td class="px-4 py-3">Rp {{ number_format($item->salary, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-center">
                    <a href="{{ route('admin.pengurus.edit', $item->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm mr-1">Edit</a>
                    <form action="{{ route('admin.pengurus.destroy', $item->id) }}" method="POST" class="inline-block">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection