@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="py-8 max-w-lg mx-auto sm:px-6 lg:px-8 bg-white shadow rounded-lg p-6">

    <h1 class="text-2xl font-bold mb-4">Tambah Mata Kuliah</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mata-kuliah.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block font-semibold mb-1">Kode Mata Kuliah:</label>
            <input type="text" name="kode_matkul" class="border p-2 w-full rounded" required>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Nama Mata Kuliah:</label>
            <input type="text" name="nama_matkul" class="border p-2 w-full rounded" required>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded shadow">Simpan</button>
        <a href="{{ route('mata-kuliah.index') }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded shadow ml-2">Batal</a>
    </form>

</div>
@endsection
