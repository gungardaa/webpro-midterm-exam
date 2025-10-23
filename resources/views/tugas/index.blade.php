@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Daftar Tugas</h1>
        <a href="{{ route('tugas.create') }}" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded shadow">
            Tambah Tugas
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deadline</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($tugas as $t)
                <tr>
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">{{ $t->judul_tugas }}</td>
                    <td class="px-6 py-4">{{ $t->mataKuliah->nama_matkul ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $t->deadline->format('d-m-Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('tugas.show', $t) }}" class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded">Detail</a>
                            <a href="{{ route('tugas.edit', $t) }}" class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded">Edit</a>
                            <form action="{{ route('tugas.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 text-white rounded" style="background-color: #EF4444;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada tugas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
