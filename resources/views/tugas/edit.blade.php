@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-4">Edit Tugas</h1>

    <form action="{{ route('tugas.update', $tugas) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-medium">Judul Tugas:</label>
            <input type="text" name="judul_tugas" class="border p-2 w-full rounded" value="{{ $tugas->judul_tugas }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Mata Kuliah:</label>
            <select name="mata_kuliah_id" class="border p-2 w-full rounded" required>
                @foreach($mataKuliah as $mk)
                    <option value="{{ $mk->id }}" @selected($mk->id == $tugas->mata_kuliah_id)>{{ $mk->nama_matkul }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Deskripsi:</label>
            <textarea name="deskripsi" class="border p-2 w-full rounded" rows="4">{{ $tugas->deskripsi }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Deadline:</label>
            <input type="date" name="deadline" class="border p-2 w-full rounded" value="{{ $tugas->deadline->format('Y-m-d') }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Status:</label>
            <select name="status" class="border p-2 w-full rounded" required>
                <option value="belum" @selected($tugas->status == 'belum')>Belum</option>
                <option value="sedang" @selected($tugas->status == 'sedang')>Sedang</option>
                <option value="selesai" @selected($tugas->status == 'selesai')>Selesai</option>
            </select>
        </div>

        <div class="mb-4">
            @if($tugas->file_path)
                <p class="block font-medium">File saat ini: <a href="{{ asset('storage/' . $tugas->file_path) }}" target="_blank" class="text-blue-600 underline">Lihat</a></p>
            @endif
            <input type="file" name="file" class="border p-2 w-full rounded">
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded">Update</button>
    </form>
</div>
@endsection
