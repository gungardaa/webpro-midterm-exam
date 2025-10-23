@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
<div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-4">Detail Tugas</h1>

    <div class="bg-white shadow rounded-lg p-6 space-y-4">
        <div>
            <h2 class="font-semibold text-gray-700">Judul:</h2>
            <p class="text-gray-900">{{ $tugas->judul_tugas }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">Mata Kuliah:</h2>
            <p class="text-gray-900">{{ $tugas->mataKuliah->nama_matkul ?? '-' }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">Deskripsi:</h2>
            <p class="text-gray-900">{{ $tugas->deskripsi ?? '-' }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">Deadline:</h2>
            <p class="text-gray-900">{{ $tugas->deadline->format('d-m-Y') }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">Status:</h2>
            <p class="text-gray-900">{{ ucfirst($tugas->status) }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-700">File:</h2>
            @if($tugas->file_path)
                <a href="{{ asset('storage/' . $tugas->file_path) }}" target="_blank" class="text-blue-600 underline">Lihat File</a>
            @else
                <p class="text-gray-900">Tidak ada file</p>
            @endif
        </div>
        <div class="flex gap-2">
            <a href="{{ route('tugas.edit', $tugas) }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded shadow">Edit</a>
            <form action="{{ route('tugas.destroy', $tugas) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded shadow">Hapus</button>
            </form>
            <a href="{{ route('tugas.index') }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded shadow">Kembali</a>
        </div>
    </div>
</div>
@endsection
