@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    {{-- Header Dashboard --}}
    <div class="flex justify-between items-center mb-6 border-b pb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Organizer</h1>
            <p class="text-slate-500 text-sm">Hanya menampilkan data event milik anda.</p>
        </div>
        
        <div class="flex items-center gap-4">
            {{-- TAMBAHAN: Tombol ke Halaman Kelola Event Organizer --}}
            <a href="{{ route('organizer.events.index') }}" 
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-indigo-700 transition">
                Kelola Event Saya
            </a>

            {{-- Form Logout Organizer --}}
            <form action="{{ route('organizer.logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-red-500 font-bold hover:text-red-700 transition">
                    Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Kartu Total Pendapatan --}}
    <div class="bg-white p-6 rounded-xl shadow mb-6 border-l-4 border-indigo-600">
        <p class="text-sm text-slate-500 uppercase tracking-widest font-bold">Total Pendapatan Anda</p>
        <h2 class="text-4xl font-black text-indigo-600">
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        </h2>
    </div>

    {{-- Grafik Pendapatan --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold mb-4 text-slate-700">Grafik Pendapatan Event</h3>
        <canvas id="revenueChart" class="w-full h-64"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($sales->pluck('date'));
    const data = @json($sales->pluck('total'));

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: data,
                borderColor: '#6366f1',
                borderWidth: 3,
                fill: false,
                tension: 0.3
            }]
        }
    });
</script>
@endsection