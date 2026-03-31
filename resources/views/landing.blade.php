<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iLibrary – Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="text-gray-800 bg-white overflow-hidden h-screen">

<!-- NAVBAR -->
<header class="fixed w-full bg-white/80 backdrop-blur shadow-sm z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- LOGO -->
        <h1 class="text-2xl font-bold text-blue-600">
            iLibrary
        </h1>

        <!-- MENU -->
        <nav class="hidden md:flex space-x-10 text-sm font-medium">
            <a href="{{ url('/') }}" class="hover:text-blue-600 transition">Home</a>
            <a href="{{ url('/about') }}" class="hover:text-blue-600 transition">About</a>
            <a href="{{ url('/library') }}" class="hover:text-blue-600 transition">Library</a>
            <a href="{{ url('/contact') }}" class="hover:text-blue-600 transition">Contact</a>
        </nav>

        <!-- SIGN IN - Terlihat di semua ukuran layar -->
        <a href="{{ route('login') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2 rounded-full hover:bg-blue-700 transition shadow">
            Sign In
        </a>

    </div>
</header>

<!-- HERO SECTION -->
<section class="h-screen flex items-center bg-gradient-to-br from-blue-50 via-white to-gray-50 pt-24">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <!-- TEXT -->
        <div>
            <span class="inline-block mb-4 text-sm font-semibold text-blue-600 bg-blue-100 px-4 py-1 rounded-full">
                Perpustakaan Digital Modern
            </span>

            <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6">
                Membaca Jadi<br>
                <span class="text-blue-600">Lebih Mudah & Cepat</span>
            </h2>

            <p class="text-gray-600 mb-8 leading-relaxed">
                iLibrary adalah platform perpustakaan digital modern yang dirancang
                untuk mendukung budaya literasi dengan akses cepat, tampilan bersih,
                dan pengalaman membaca yang nyaman kapan saja.
            </p>

            <div class="flex items-center gap-4">
                <a href="{{ url('/library') }}"
                   class="bg-blue-600 text-white px-7 py-3 rounded-full hover:bg-blue-700 transition shadow-lg">
                    Jelajahi Buku
                </a>

                <a href="{{ url('/contact') }}"
                   class="px-7 py-3 rounded-full border border-gray-300 hover:border-blue-600 hover:text-blue-600 transition">
                    Hubungi Kami
                </a>
            </div>
        </div>

        
        <!-- IMAGE HOME -->
    <div class="hidden md:flex justify-center items-center relative">
    
    <!-- efek blur background -->
    <div class="absolute -inset-6 bg-blue-200 rounded-full blur-3xl opacity-30"></div>

    <img
        src="https://images.unsplash.com/photo-1519682337058-a94d519337bc"
        alt="Perpustakaan Digital"
        class="relative w-[420px] h-[420px] object-cover rounded-3xl shadow-2xl"
    >
</div>


    </div>
</section>

</body>
</html>
