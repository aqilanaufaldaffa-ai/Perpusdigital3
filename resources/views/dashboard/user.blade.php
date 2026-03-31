@extends('layouts.user')

@section('title', 'Dashboard User')
@section('page-title', 'Dashboard Member')
@section('page-subtitle', 'Selamat membaca dan belajar!')

@section('content')
    <!-- WELCOME CARD -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-8 rounded-xl shadow-lg mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold mb-2">Halo, {{ auth()->check() ? auth()->user()->name : 'Guest' }}! 📚</h3>
                <p class="text-blue-100">Selamat datang di Perpustakaan Digital</p>
                <p class="text-sm text-blue-200 mt-2">Jelajahi koleksi buku kami dan mulai membaca hari ini!</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-book-reader text-6xl opacity-20"></i>
            </div>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Buku Dipinjam</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $bukuDipinjam }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Sedang dipinjam</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-book-open text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Pinjaman</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalPinjaman }}</h3>
                    <p class="text-xs text-green-600 mt-1">
                        <i class="fas fa-check"></i> Riwayat lengkap
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-history text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Buku Favorit</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $bukuFavorit }}</h3>
                    <p class="text-xs text-blue-600 mt-1">Koleksi favorit</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-heart text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        
        <a href="{{ route('user.katalog.buku') }}" class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition group">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 p-4 rounded-lg group-hover:bg-blue-200 transition">
                    <i class="fas fa-book text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Katalog Buku</h4>
                    <p class="text-sm text-gray-500">Lihat semua buku</p>
                </div>
            </div>
        </a>

        <a href="{{ route('user.riwayat') }}" class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition group">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 p-4 rounded-lg group-hover:bg-blue-200 transition">
                    <i class="fas fa-history text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Riwayat Peminjaman</h4>
                    <p class="text-sm text-gray-500">Lihat riwayat & tulis ulasan</p>
                </div>
            </div>
        </a>

    </div>

    <!-- CURRENT LOANS -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-book-open text-blue-600 mr-2"></i>
                Buku yang Sedang Dipinjam
            </h3>
            <a href="{{ route('user.riwayat') }}" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
        </div>

        @if($peminjamanAktif->count() > 0)
        <div class="grid md:grid-cols-3 gap-4">
            @foreach($peminjamanAktif as $pinjam)
            <div class="border rounded-lg p-4 hover:shadow-md transition">
                <div class="flex items-start space-x-4">
                    @if($pinjam->buku->cover_image)
                        <img src="{{ asset('storage/' . $pinjam->buku->cover_image) }}"
                             alt="{{ $pinjam->buku->Judul }}"
                             class="w-14 h-20 object-cover object-top rounded-lg flex-shrink-0 border border-gray-200">
                    @else
                        <div class="bg-blue-100 p-3 rounded-lg flex-shrink-0">
                            <i class="fas fa-book text-blue-600 text-2xl"></i>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-800 mb-1">{{ $pinjam->buku->Judul }}</h4>
                        <p class="text-xs text-gray-500 mb-2">{{ $pinjam->buku->Penulis }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                Kembali: {{ $pinjam->TanggalPeminjaman->addDays(7)->format('d M Y') }}
                            </span>
                            @if($pinjam->isOverdue())
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Terlambat</span>
                            @elseif($pinjam->daysRemaining() <= 2)
                                <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Segera</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Aktif</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-book-open text-4xl mb-3 opacity-50"></i>
            <p>Anda belum meminjam buku</p>
            <a href="{{ route('user.katalog.buku') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                Jelajahi Katalog Buku
            </a>
        </div>
        @endif
    </div>

    <!-- RECOMMENDED BOOKS -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-star text-yellow-500 mr-2"></i>
                Rekomendasi Buku
            </h3>
            <a href="{{ route('user.katalog.buku') }}" class="text-blue-600 text-sm hover:underline">Lihat Katalog</a>
        </div>

        <div class="grid md:grid-cols-4 gap-4">
            @foreach($rekomendasiBuku as $buku)
            <div class="border rounded-lg overflow-hidden hover:shadow-md transition text-center">
                <div class="relative bg-gradient-to-br from-blue-400 to-blue-600 overflow-hidden" style="height: 128px;">
                    @if($buku->cover_image)
                        <img src="{{ asset('storage/' . $buku->cover_image) }}"
                             alt="{{ $buku->Judul }}"
                             class="absolute inset-0 w-full h-full object-cover object-top">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-book text-white text-3xl opacity-80"></i>
                        </div>
                    @endif
                </div>
                <div class="p-3">
                    <h4 class="font-semibold text-gray-800 text-sm mb-1">{{ Str::limit($buku->Judul, 20) }}</h4>
                    <p class="text-xs text-gray-500 mb-2">{{ Str::limit($buku->Penulis, 20) }}</p>
                    <form action="{{ route('user.pinjam.buku', $buku->BukuID) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 text-white text-xs py-2 rounded-lg hover:bg-blue-700 transition">
                            Pinjam
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
