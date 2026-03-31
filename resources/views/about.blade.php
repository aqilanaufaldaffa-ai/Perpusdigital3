<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - iLibrary</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<!-- BODY DIKUNCI (NO SCROLL) -->
<body class="text-gray-800 bg-gray-50 overflow-hidden h-screen">

<!-- NAVBAR -->
<header class="fixed w-full bg-white shadow z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center">

        <!-- LOGO -->
        <h1 class="text-xl font-bold text-blue-600 w-1/4">
            iLibrary
        </h1>

        <!-- MENU -->
        <nav class="w-1/2 text-center space-x-8 hidden md:block">
            <a href="{{ url('/') }}" class="hover:text-blue-600">Home</a>
            <a href="{{ url('/about') }}" class="text-blue-600 font-semibold">About</a>
            <a href="{{ url('/library') }}" class="hover:text-blue-600">Library</a>
            <a href="{{ url('/contact') }}" class="hover:text-blue-600">Contact</a>
        </nav>

        <!-- SIGN IN -->
        <div class="w-1/4 text-right">
            <a href="{{ route('login') }}"
               class="hidden md:inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Sign In
            </a>
        </div>

    </div>
</header>

<!-- ABOUT ME SECTION -->
<section class="h-screen flex items-center pt-20">
    <div class="max-w-4xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold mb-6">
            About <span class="text-blue-600">Me</span>
        </h2>

        <p class="text-gray-600 leading-relaxed text-lg">
            Saya mengelola sebuah perpustakaan yang berfokus pada penyediaan
            sumber bacaan dan informasi untuk mendukung kegiatan belajar
            dan pengembangan wawasan. Perpustakaan ini dirancang sebagai
            ruang yang nyaman dan tenang, sehingga pengunjung dapat membaca,
            belajar, dan mengeksplorasi pengetahuan dengan lebih fokus.
        </p>

    </div>
</section>

</body>
</html>
 