@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">Profil Pengguna</h1>

    {{-- Notifikasi sukses --}}
    @if (session('status') === 'profile-updated')
        <div class="mb-4 p-3 rounded bg-green-100 text-green-700">
            Profil berhasil diperbarui.
        </div>
    @endif

    {{-- Form Update Profil --}}
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('patch')

            <div>
                <label class="block text-gray-700 font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded p-2 mt-1">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded p-2 mt-1">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Hapus Akun</h2>
        <p class="text-gray-600 mb-4">
            Menghapus akun akan menghapus semua data secara permanen. Tindakan ini tidak dapat dibatalkan.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="mb-4">
                <label class="block text-gray-700 font-medium">Konfirmasi Password</label>
                <input type="password" name="password" class="w-full border rounded p-2 mt-1" required>
                @error('password', 'userDeletion')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                style="background-color: #e63946;"
                class="text-white px-4 py-2 rounded shadow hover:opacity-90 transition">
                Hapus Akun
            </button>
        </form>
    </div>
</div>
@endsection
