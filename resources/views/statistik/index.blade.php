@extends('layouts.app')

@section('title', 'Statistik Tugas')

@section('content')
<div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">Statistik Tugas</h1>

    <form method="GET" action="{{ route('statistik-tugas.index') }}" class="flex flex-wrap gap-4 mb-6 items-center">
        <select name="status" class="border rounded p-2">
            <option value="">-- Semua Status --</option>
            <option value="belum" {{ request('status')=='belum' ? 'selected' : '' }}>Belum</option>
            <option value="sedang" {{ request('status')=='sedang' ? 'selected' : '' }}>Sedang</option>
            <option value="selesai" {{ request('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
        </select>

        <div class="flex gap-2 items-center">
            <label class="text-sm text-gray-600">Dari</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="border rounded p-2">
            <label class="text-sm text-gray-600">Sampai</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="border rounded p-2">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600">Filter</button>
    </form>

    <div class="bg-white shadow rounded-lg p-6 grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div>
            <h2 class="font-semibold text-gray-700">Total Tugas:</h2>
            <p class="text-2xl font-bold text-gray-900">{{ $totalTugas }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">Selesai:</h2>
            <p class="text-2xl font-bold text-green-600">{{ $tugasSelesai }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">Sedang:</h2>
            <p class="text-2xl font-bold" style="color:#ffd900;">
                {{ $tugasSedang }}
            </p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">Belum Selesai:</h2>
            <p class="text-2xl font-bold text-red-500">{{ $tugasBelum }}</p>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-6">
        <div class="bg-white shadow rounded-lg p-6 flex-1">
            <h2 class="font-semibold text-gray-700 mb-4 text-center">Persentase Status Tugas</h2>
            <div class="flex justify-center">
                <canvas id="statusChart" style="max-width:320px; max-height:320px;"></canvas>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-6 flex-1">
            <h2 class="font-semibold text-gray-700 mb-4 text-center">Jumlah Tugas per Mata Kuliah</h2>
            <div class="overflow-x-auto">
                <canvas id="matkulChart" style="max-width:520px; max-height:320px;"></canvas>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    const statusData = [{{ $tugasBelum }}, {{ $tugasSedang }}, {{ $tugasSelesai }}];
    const statusTotal = statusData.reduce((a,b) => a + b, 0);

    const statusChart = new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Belum', 'Sedang', 'Selesai'],
            datasets: [{
                data: statusData,
                backgroundColor: ['#f87171', '#fbbf24', '#4ade80'],
                borderWidth: 1,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 10, bottom: 10, left: 10, right: 10 } },
            plugins: {
                legend: { position: 'bottom' },
                datalabels: {
                    color: '#ffffff',
                    clamp: true,
                    clip: false,
                    formatter: function(value) {
                        if (!statusTotal) return '0%';
                        const pct = (value / statusTotal * 100);
                        return pct ? pct.toFixed(0) + '%' : '0%';
                    },
                    font: { weight: 'bold', size: 12 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const v = context.raw;
                            const pct = statusTotal ? (v / statusTotal * 100).toFixed(1) : 0;
                            return context.label + ': ' + v + ' (' + pct + '%)';
                        }
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });

    const matkulLabels = {!! json_encode($perMatkulData->pluck('nama_matkul')) !!};
    const matkulCounts = {!! json_encode($perMatkulData->pluck('tugas_count')) !!};

    const maxCount = Math.max(...matkulCounts, 0);
    const suggestedSteps = 5;
    const stepSize = maxCount > 0 ? Math.ceil(maxCount / suggestedSteps) : 1;

    const matkulChart = new Chart(document.getElementById('matkulChart'), {
        type: 'bar',
        data: {
            labels: matkulLabels,
            datasets: [{
                label: 'Jumlah Tugas',
                data: matkulCounts,
                backgroundColor: '#60a5fa',
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 8, bottom: 8, left: 10, right: 30 } },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: stepSize,
                        callback: function(value) { return Number(value).toFixed(0); }
                    },
                    grid: { drawBorder: false }
                },
                y: {
                    ticks: { autoSkip: false, maxRotation: 0, minRotation: 0 },
                }
            },
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: 'end',
                    align: 'right',
                    offset: 6,
                    color: '#0b2447',
                    clip: false,
                    formatter: function(value) { return value; },
                    font: { weight: '600', size: 12 }
                }
            }
        },
        plugins: [ChartDataLabels]
    });
</script>
@endsection