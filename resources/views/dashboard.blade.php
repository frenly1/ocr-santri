@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div>
        <h2 class="text-2xl font-bold">📊 Dashboard OCR</h2>
        <p class="text-gray-400 text-sm">Monitoring sistem santri berbasis OCR</p>
    </div>

    @php
        $avg = \App\Models\Berkas::avg('akurasi');

        $hariLabels = $perHari->pluck('tanggal')->toArray();
        $hariData = $perHari->pluck('total')->toArray();

        $bulanLabels = $perBulan->pluck('bulan')->toArray();
        $bulanData = $perBulan->pluck('total')->toArray();

        $akurasiLabels = \App\Models\Berkas::pluck('id')->toArray();
        $akurasiData = \App\Models\Berkas::pluck('akurasi')->toArray();
    @endphp

    <!-- ================= STATS ================= -->
    <div class="grid md:grid-cols-5 gap-6">

        <div class="bg-indigo-600 p-5 rounded-xl shadow">
            <p class="text-xs text-gray-200">Total Santri</p>
            <h2 class="text-2xl font-bold">{{ $total_santri }}</h2>
        </div>

        <div class="bg-blue-600 p-5 rounded-xl shadow">
            <p class="text-xs text-gray-200">Total OCR</p>
            <h2 class="text-2xl font-bold">{{ $total_berkas }}</h2>
        </div>

        <div class="bg-pink-600 p-5 rounded-xl shadow">
            <p class="text-xs text-gray-200">Hari Ini</p>
            <h2 class="text-2xl font-bold">
                {{ ($perHari->last()->total ?? 0) }}
            </h2>
        </div>

        <div class="bg-green-600 p-5 rounded-xl shadow">
            <p class="text-xs text-gray-200">Status</p>
            <h2 class="text-lg font-bold">Online</h2>
        </div>

        <div class="bg-purple-600 p-5 rounded-xl shadow">
            <p class="text-xs text-gray-200">Akurasi Rata-rata</p>
            <h2 class="text-2xl font-bold">
                {{ $avg ? round($avg,2) : 0 }}%
            </h2>
        </div>

    </div>

    <!-- ================= CHART ================= -->
    <div class="grid md:grid-cols-2 gap-6">

        <!-- LINE -->
        <div class="bg-gray-900 p-6 rounded-xl shadow border border-gray-800">
            <h3 class="mb-4 text-sm text-gray-300">📈 OCR per Hari</h3>
            <canvas id="lineChart"></canvas>
        </div>

        <!-- BAR -->
        <div class="bg-gray-900 p-6 rounded-xl shadow border border-gray-800">
            <h3 class="mb-4 text-sm text-gray-300">📊 OCR per Bulan</h3>
            <canvas id="barChart"></canvas>
        </div>

        <!-- PIE -->
        <div class="bg-gray-900 p-6 rounded-xl shadow border border-gray-800">
            <h3 class="mb-4 text-sm text-gray-300">🥧 Status OCR</h3>
            <canvas id="pieChart"></canvas>
        </div>

        <!-- AKURASI -->
        <div class="bg-gray-900 p-6 rounded-xl shadow border border-gray-800">
            <h3 class="mb-4 text-sm text-gray-300">🎯 Grafik Akurasi OCR</h3>
            <canvas id="akurasiChart"></canvas>
        </div>

    </div>

    <!-- ================= INSIGHT ================= -->
    <div class="bg-gray-900 p-6 rounded-xl border border-gray-800">
        <h3 class="mb-3 text-sm text-gray-300">🧠 Insight Sistem</h3>

        <ul class="text-sm text-gray-400 space-y-2">
            <li>✔ Total OCR diproses: <b>{{ $total_berkas }}</b></li>
            <li>✔ Rata-rata akurasi:
                <b>{{ $avg ? round($avg,2) : 0 }}%</b>
            </li>
            <li>✔ Sistem OCR membaca teks dari gambar</li>
            <li>✔ Akurasi dipengaruhi kualitas gambar</li>
        </ul>
    </div>

    <!-- ================= RIWAYAT ================= -->
    <div class="bg-gray-900 p-6 rounded-xl border border-gray-800">

        <h3 class="mb-4 text-sm text-gray-300">📂 Riwayat OCR Terbaru</h3>

        @forelse($riwayat->take(5) as $item)
            <div class="flex items-center gap-4 mb-4 bg-gray-800 p-3 rounded-lg">

                <img src="{{ asset('storage/'.$item->nama_file) }}"
                     class="w-16 h-16 object-cover rounded">

                <div class="flex-1">
                    <p class="text-sm text-gray-300">
                        {{ \Illuminate\Support\Str::limit($item->hasil_ocr, 100) }}
                    </p>

                    <span class="text-xs text-gray-500">
                        {{ $item->created_at }}
                    </span>
                </div>

                <div class="text-indigo-400 font-bold">
                    {{ $item->akurasi ?? 0 }}%
                </div>

            </div>
        @empty
            <p class="text-gray-500 text-sm">Belum ada data OCR</p>
        @endforelse

    </div>

</div>

<!-- ================= SCRIPT ================= -->
<script>

// LINE
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: @json(count($hariLabels) ? $hariLabels : ['0']),
        datasets: [{
            label: 'OCR per Hari',
            data: @json(count($hariData) ? $hariData : [0]),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99,102,241,0.2)',
            fill: true
        }]
    }
});

// BAR
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: @json(count($bulanLabels) ? $bulanLabels : ['0']),
        datasets: [{
            label: 'OCR per Bulan',
            data: @json(count($bulanData) ? $bulanData : [0]),
            backgroundColor: '#22c55e'
        }]
    }
});

// PIE
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: ['Berhasil','Gagal'],
        datasets: [{
            data: [
                {{ $status['Berhasil'] ?? 0 }},
                {{ $status['Gagal'] ?? 0 }}
            ],
            backgroundColor: ['#6366f1','#ef4444']
        }]
    }
});

// AKURASI
new Chart(document.getElementById('akurasiChart'), {
    type: 'bar',
    data: {
        labels: @json(count($akurasiLabels) ? $akurasiLabels : ['0']),
        datasets: [{
            label: 'Akurasi OCR (%)',
            data: @json(count($akurasiData) ? $akurasiData : [0]),
            backgroundColor: '#a855f7'
        }]
    }
});

</script>

@endsection