<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('landing') }}" class="text-2xl font-bold text-blue-600">
                        iLibrary
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('landing') }}" class="text-gray-600 hover:text-gray-900 transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-600 hover:text-gray-900 transition">About</a>
                    <a href="{{ route('library') }}" class="text-blue-600 font-medium">Library</a>
                    <a href="{{ route('contact') }}" class="text-gray-600 hover:text-gray-900 transition">Contact</a>
                </div>

                <!-- Sign In Button -->
                <div>
                    @auth
                        <a href="{{ route('user.dashboard') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- Header Section -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Koleksi <span class="text-blue-600">Buku</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Saya mengelola sebuah perpustakaan yang berfokus pada penyediaan sumber bacaan dan informasi 
                untuk mendukung kegiatan belajar dan pengembangan wawasan. Perpustakaan ini dirancang sebagai 
                ruang yang nyaman dan tenang, sehingga pengunjung dapat membaca, belajar, dan mengeksplorasi 
                pengetahuan dengan lebih fokus.
            </p>
        </div>

        <!-- Book Collection -->
        @if($bukus->count() > 0)
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    <i class="fas fa-book text-blue-500 mr-2"></i>
                    Katalog Buku
                </h2>
                <span class="text-gray-600">{{ $bukus->total() }} buku</span>
            </div>

            <!-- Book Grid -->
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($bukus as $buku)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <!-- Book Cover -->
                    <div class="relative bg-gradient-to-br from-blue-400 to-blue-600 overflow-hidden" style="height: 192px;">
                        @if($buku->cover_image)
                            <img src="{{ asset('storage/' . $buku->cover_image) }}"
                                 alt="{{ $buku->Judul }}"
                                 class="absolute inset-0 w-full h-full object-cover object-top">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-book text-white text-5xl opacity-80"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Book Info -->
                    <div class="p-4">
                        <h3 class="font-bold text-gray-800 mb-1 line-clamp-2 text-sm">{{ $buku->Judul }}</h3>
                        <p class="text-xs text-gray-500 mb-2">{{ $buku->Penulis }}</p>
                        <p class="text-xs text-gray-400 mb-3">{{ $buku->TahunTerbit }}</p>
                        
                        <!-- Categories -->
                        <div class="flex flex-wrap gap-1 mb-3">
                            @foreach($buku->kategoris->take(2) as $kategori)
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">
                                {{ $kategori->NamaKategori }}
                            </span>
                            @endforeach
                        </div>

                        <!-- Status -->
                        <div class="text-center">
                            @if($buku->isAvailable())
                                <span class="text-xs text-green-600 font-medium">
                                    <i class="fas fa-check-circle"></i> Tersedia
                                </span>
                            @else
                                <span class="text-xs text-red-600 font-medium">
                                    <i class="fas fa-times-circle"></i> Dipinjam
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $bukus->links() }}
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Belum Ada Buku</h3>
            <p class="text-gray-600 mb-6 max-w-md mx-auto">
                Koleksi buku belum tersedia saat ini.
            </p>
        </div>
        @endif

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-600">
                <p>&copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
