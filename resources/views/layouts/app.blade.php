<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">

    <header class="bg-white shadow p-4 flex justify-between items-center">
        <div class="text-xl font-bold">{{ config('app.name', 'Test') }}</div>
        <nav class="space-x-8">
            <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-blue-600">Profile</a>
            <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">Dashboard</a>
            <a href="{{ route('mata-kuliah.index') }}" class="text-gray-700 hover:text-blue-600">Mata Kuliah</a>
            <a href="{{ route('tugas.index') }}" class="text-gray-700 hover:text-blue-600">Tugas</a>
            <a href="{{ route('statistik-tugas.index') }}" class="text-gray-700 hover:text-blue-600">Statistik</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
            </form>
        </nav>
    </header>

    <main class="p-6 max-w-7xl mx-auto">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
