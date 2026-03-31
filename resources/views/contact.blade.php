<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - iLibrary</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <a href="{{ url('/about') }}" class="hover:text-blue-600">About</a>
            <a href="{{ url('/library') }}" class="hover:text-blue-600">Library</a>
            <a href="{{ url('/contact') }}" class="text-blue-600 font-semibold">Contact</a>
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

<!-- CONTACT SECTION -->
<section class="h-screen flex items-center pt-20">
    <div class="max-w-4xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold mb-6">
            Contact <span class="text-blue-600">Me</span>
        </h2>

        <p class="text-gray-600 leading-relaxed mb-10">
            Jika kamu ingin menghubungi saya terkait perpustakaan,
            kerja sama, atau informasi lainnya, silakan isi form di bawah ini.
        </p>

        <!-- CONTACT FORM -->
        <form action="{{ route('contact.kirim') }}" method="POST" class="bg-white p-8 rounded-lg shadow max-w-md mx-auto space-y-4">
            @csrf

            @if(session('success'))
            <div class="bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded text-sm">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
            @endif

            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Nama"
                class="w-full border px-4 py-2 rounded focus:outline-none focus:ring @error('nama') border-red-400 @enderror"
                required
            >
            @error('nama')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Email"
                class="w-full border px-4 py-2 rounded focus:outline-none focus:ring @error('email') border-red-400 @enderror"
                required
            >
            @error('email')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror

            <textarea
                name="pesan"
                rows="3"
                placeholder="Pesan"
                class="w-full border px-4 py-2 rounded focus:outline-none focus:ring @error('pesan') border-red-400 @enderror"
                required
            >{{ old('pesan') }}</textarea>
            @error('pesan')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                Kirim Pesan
            </button>
        </form>

    </div>
</section>

</body>
</html>
