<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Lapor Pak</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-1.5 border border-[#19140035] rounded-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-1.5">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-1.5 border border-[#19140035] rounded-sm">Register</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="flex items-center justify-center w-full grow">
            <div class="p-20 bg-white dark:bg-[#161615] shadow-lg rounded-lg text-center">
                <h1 class="text-3xl font-bold mb-4">Selamat Datang di Lapor Pak</h1>
                <p class="text-gray-600">Sistem Informasi Pelaporan Mahasiswa</p>
            </div>
        </main>

    </body>
</html>