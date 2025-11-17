<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Warga | Laporan Infrastruktur</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
        <div>
            <a href="{{ url('/') }}">
                <h1 class="text-2xl font-bold text-blue-700">DAFTAR SEKARANG</h1>
            </a>
        </div>

        <!-- Bagian penting: ini tempat konten form register/login ditampilkan -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-lg rounded-lg">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
