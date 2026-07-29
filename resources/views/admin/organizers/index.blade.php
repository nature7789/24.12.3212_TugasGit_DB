@extends('layouts.admin')

@section('page_title', 'Kelola Organizer')
@section('page_subtitle', 'Pantau dan kelola seluruh penyelenggara event di platform.')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-8">
        <h3 class="font-bold text-lg mb-4 text-slate-700">Buat Akun Penyelenggara Baru</h3>
        <form action="{{ route('admin.organizers.store') }}" method="POST" class="flex flex-col md:flex-row gap-4 items-end">
            @csrf
            <div class="flex-1 w-full">
                <label class="block text-xs font-bold text-slate-600 mb-1 uppercase tracking-wider">Nama HIMA/Kepanitiaan</label>
                <input type="text" name="name" placeholder="Contoh: HIMA TI" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div class="flex-1 w-full">
                <label class="block text-xs font-bold text-slate-600 mb-1 uppercase tracking-wider">Email Login Organizer</label>
                <input type="email" name="email" placeholder="hima@email.com" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <button type="submit" class="w-full md:w-auto bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-200">
                + Buat Akun Tenant
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-lg text-slate-700">Daftar Penyelenggara Aktif</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Nama Organizer</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4 text-center">Total Event</th>
                        <th class="px-6 py-4 text-right">Total Pendapatan</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($organizers as $org)
                    <tr class="hover:bg-indigo-50/30 transition">
                        <td class="px-6 py-4 font-bold text-indigo-600">{{ $org->name }}</td>
                        <td class="px-6 py-4">{{ $org->email }}</td>
                        <td class="px-6 py-4 text-center font-medium">{{ $org->events_count }}</td>
                        <td class="px-6 py-4 text-right font-bold text-slate-800">
                            {{-- Tampilkan pendapatan hasil perhitungan Controller --}}
                            Rp {{ number_format($revenues[$org->id] ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Aktif</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection