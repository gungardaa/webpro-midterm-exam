<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midterm App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 flex flex-col items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md text-center max-w-md">
        <h1 class="text-4xl font-bold mb-4 text-blue-700">Selamat Datang di EduTask</h1>
        <p class="mb-6 text-gray-600">Kelola mata kuliah dan tugasmu dengan mudah</p>

        @auth
            <a href="{{ url('/dashboard') }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
               Pergi ke Dashboard
            </a>
        @else
            <div class="flex justify-center gap-4">
                <a href="{{ route('login') }}"
                   class="bg-blue-500 text-white px-5 py-2 rounded-lg hover:bg-blue-600 transition">
                   Login
                </a>
                <a href="{{ route('register') }}"
                   class="bg-gray-300 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-400 transition">
                   Register
                </a>
            </div>
        @endauth
    </div>

    <footer class="mt-10 text-sm text-gray-500">
        &copy; {{ date('Y') }} Midterm Project — dibuat oleh Arda Nareswara
    </footer>
</body>
</html>
