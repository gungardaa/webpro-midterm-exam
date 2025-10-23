@extends('layouts.app')

@section('title', 'Detail Mata Kuliah')

@section('content')
<div class="py-8 max-w-lg mx-auto sm:px-6 lg:px-8 bg-white shadow rounded-lg p-6">

    <h1 class="text-2xl font-bold mb-4">Detail Mata Kuliah</h1>

    <div class="mb-4">
        <label class="font-semibold">Kode Mata Kuliah:</label>
        <p class="ml-2">{{ $mataKuliah->kode_matkul }}</p>
    </div>
    <div class="mb-4">
        <label class="font-semibold">Nama Mata Kuliah:</label>
        <p class="ml-2">{{ $mataKuliah->nama_matkul }}</p>
    </div>

    <div class="flex gap-2 mt-4">
        <a href="{{ route('mata-kuliah.edit', $mataKuliah) }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded shadow">Edit</a>
        <a href="{{ route('mata-kuliah.index') }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded shadow">Kembali</a>
    </div>

</div>
@endsection
