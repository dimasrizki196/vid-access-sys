<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mediatama Video Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 antialiased overflow-hidden">

    <div class="h-screen w-screen flex flex-col items-center justify-between p-6 md:p-10">

        <header class="w-full flex justify-between items-center z-10">
            <div class="text-xl font-black tracking-tighter">MEDIATAMA<span class="text-red-500">.</span></div>
            <div class="flex gap-4 text-sm font-semibold">
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:text-red-600 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-red-600 transition">Log in</a>
                @endauth
            </div>
        </header>

        <main class="flex-grow flex flex-col justify-center items-center text-center px-4">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-4 text-gray-950">
                Portal Akses Video
            </h1>
            <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-lg">
                Sistem pengelolaan konten internal untuk tim Mediatama. Masuk untuk mulai mengelola atau mengakses
                video.
            </p>
            <div class="flex gap-4">
                <a href="{{ route('login') }}"
                    class="bg-black text-white px-8 py-3 rounded-full font-bold hover:bg-gray-800 transition transform hover:scale-105">
                    Mulai Sekarang
                </a>
            </div>
        </main>

        <footer class="text-xs text-gray-400 font-medium z-10">
            &copy; {{ date('Y') }} Mediatama. All rights reserved.
        </footer>
    </div>

</body>

</html>
