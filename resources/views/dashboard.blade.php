@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-500 shadow rounded p-6 text-center text-white">
                <div class="text-xl font-semibold">Total Tugas</div>
                <div class="text-3xl font-bold mt-2">{{ $total ?? 0 }}</div>
            </div>

            <div class="bg-green-500 shadow rounded p-6 text-center text-white">
                <div class="text-xl font-semibold">Tugas Selesai</div>
                <div class="text-3xl font-bold mt-2">{{ $selesai ?? 0 }}</div>
            </div>

            <div class="shadow rounded p-4 text-center text-white" style="background-color: #EF4444;">
                <div class="text-xl font-semibold">Tugas Belum</div>
                <div class="text-3xl font-bold mt-2">{{ $belum ?? 0 }}</div>
            </div>
        </div>

        <div class="flex flex-wrap gap-4">
            <a href="{{ route('tugas.index') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded shadow text-center transition">
                Lihat Semua Tugas
            </a>
            <a href="{{ route('tugas.create') }}" class="px-6 py-3 text-white font-semibold rounded shadow text-center transition" style="background-color: #16A34A; hover:background-color:#15803D;">
                Buat Tugas Baru
            </a>
        </div>

    </div>
</div>
@endsection
