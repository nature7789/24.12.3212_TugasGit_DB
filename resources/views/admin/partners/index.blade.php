@extends('layouts.admin')
@section('content')

<div class="mb-8">
    <h2 class="text-3xl font-bold text-slate-800">Kelola Partner</h2>
    <p class="text-slate-500 mt-2">Daftar mitra pendukung yang akan ditampilkan di halaman beranda.</p>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-lg font-medium shadow-sm">
    {{ session('success') }}
</div>
@endif

<div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6 bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
    <form action="{{ route('admin.partners.index') }}" method="GET" class="flex gap-3 w-full md:w-auto">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Partner..." class="border border-slate-200 bg-slate-50 px-4 py-2.5 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none w-full md:w-64 transition-all">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md shadow-indigo-200 transition-all">Cari</button>
        @if(request('search')) 
            <a href="{{ route('admin.partners.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-2.5 rounded-xl font-semibold transition-all">Reset</a> 
        @endif
    </form>
    
    <form action="{{ route('admin.partners.store') }}" method="POST" class="flex gap-3 w-full md:w-auto">
        @csrf
        <input type="text" name="name" placeholder="Nama Partner" class="border border-slate-200 bg-slate-50 px-4 py-2.5 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none w-full md:w-48 transition-all" required>
        <input type="text" name="logo_url" placeholder="Link Logo URL" class="border border-slate-200 bg-slate-50 px-4 py-2.5 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none w-full md:w-40 transition-all">
        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md shadow-emerald-200 transition-all">+ Tambah</button>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50/80 border-b border-slate-100">
            <tr>
                <th class="p-5 font-bold text-slate-600 text-sm text-center w-32">Logo</th>
                <th class="p-5 font-bold text-slate-600 text-sm">Nama Partner</th>
                <th class="p-5 font-bold text-slate-600 text-sm text-center w-52">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($partners as $p)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="p-5 text-center">
                    {{-- PERBAIKAN UTAMA: Gunakan asset(), tambahkan alt, dan onerror untuk mencegah "Gagal" --}}
                    <img src="{{ asset($p->logo_url) }}" 
                         alt="Logo {{ $p->name }}" 
                         class="h-10 mx-auto object-contain rounded"
                         onerror="this.onerror=null; this.src='https://placehold.co/100x50?text=No+Logo';">
                </td>
                <td class="p-5 font-bold text-slate-800">{{ $p->name }}</td>
                <td class="p-5 flex justify-center gap-3">
                    <button onclick="editPartner({{ $p->id }}, '{{ $p->name }}', '{{ $p->logo_url }}')" class="bg-amber-100 text-amber-700 hover:bg-amber-200 px-4 py-2 rounded-xl text-sm font-bold transition-colors">Edit</button>
                    <form action="{{ route('admin.partners.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin menghapus partner ini?');">
                        @csrf @method('DELETE')
                        <button class="bg-rose-100 text-rose-700 hover:bg-rose-200 px-4 py-2 rounded-xl text-sm font-bold transition-colors">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="p-10 text-center text-slate-400 font-medium">Belum ada data partner.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Edit Partner --}}
<div id="modal-edit-partner" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center transition-all">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 transform transition-all">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-slate-800">Edit Partner</h3>
            <button type="button" onclick="document.getElementById('modal-edit-partner').classList.add('hidden')" class="text-slate-400 hover:text-rose-500 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="form-edit-partner" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-2">Nama Partner</label>
                <input type="text" id="edit-partner-name" name="name" class="w-full border border-slate-200 bg-slate-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-amber-500 focus:bg-white outline-none transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-600 mb-2">Link Logo URL</label>
                <input type="text" id="edit-partner-logo" name="logo_url" class="w-full border border-slate-200 bg-slate-50 px-4 py-3 rounded-xl focus:ring-2 focus:ring-amber-500 focus:bg-white outline-none transition-all">
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="document.getElementById('modal-edit-partner').classList.add('hidden')" class="px-5 py-2.5 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl font-bold transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold shadow-md shadow-amber-200 transition-all">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editPartner(id, name, logo) {
        document.getElementById('modal-edit-partner').classList.remove('hidden');
        document.getElementById('form-edit-partner').action = '/admin/partners/' + id;
        document.getElementById('edit-partner-name').value = name;
        document.getElementById('edit-partner-logo').value = logo;
    }
</script>
@endsection