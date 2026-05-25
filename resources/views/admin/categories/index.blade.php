@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold">Manajemen Kategori</h1>
    <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
        + Tambah Kategori
    </button>
</div>

<div class="bg-white rounded-xl border shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-100 text-slate-600 font-semibold">
            <tr>
                <th class="p-4 border-b">No</th>
                <th class="p-4 border-b">Nama Kategori</th>
                <th class="p-4 border-b">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4 border-b">1</td>
                <td class="p-4 border-b font-medium">Seminar</td>
                <td class="p-4 border-b">
                    <div class="flex gap-2">
                        <button class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-md text-sm font-medium hover:bg-amber-200 transition">Edit</button>
                        <button class="px-3 py-1.5 bg-rose-100 text-rose-700 rounded-md text-sm font-medium hover:bg-rose-200 transition">Hapus</button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4 border-b">2</td>
                <td class="p-4 border-b font-medium">Konser</td>
                <td class="p-4 border-b">
                    <div class="flex gap-2">
                        <button class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-md text-sm font-medium hover:bg-amber-200 transition">Edit</button>
                        <button class="px-3 py-1.5 bg-rose-100 text-rose-700 rounded-md text-sm font-medium hover:bg-rose-200 transition">Hapus</button>
                    </div>
                </td>
            </tr>
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4 border-b">3</td>
                <td class="p-4 border-b font-medium">Workshop</td>
                <td class="p-4 border-b">
                    <div class="flex gap-2">
                        <button class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-md text-sm font-medium hover:bg-amber-200 transition">Edit</button>
                        <button class="px-3 py-1.5 bg-rose-100 text-rose-700 rounded-md text-sm font-medium hover:bg-rose-200 transition">Hapus</button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection