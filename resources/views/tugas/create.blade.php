@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Tugas</h1>

<form action="{{ route('tugas.store') }}" method="POST">
    @csrf
    <div class="mb-2">
        <label>Mata Kuliah:</label>
        <select name="mata_kuliah_id" class="border p-1 w-full rounded" required>
            @foreach($mataKuliah as $mk)
                <option value="{{ $mk->id }}">{{ $mk->nama_matkul }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2">
        <label>Judul Tugas:</label>
        <input type="text" name="judul_tugas" class="border p-1 w-full rounded" required>
    </div>
    <div class="mb-2">
        <label>Deskripsi:</label>
        <textarea name="deskripsi" class="border p-1 w-full rounded"></textarea>
    </div>
    <div class="mb-2">
        <label>Deadline:</label>
        <input type="date" name="deadline" class="border p-1 w-full rounded" required>
    </div>
    <div class="mb-2">
        <label>Status:</label>
        <select name="status" class="border p-1 w-full rounded" required>
            <option value="belum">Belum</option>
            <option value="sedang">Sedang</option>
            <option value="selesai">Selesai</option>
        </select>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
