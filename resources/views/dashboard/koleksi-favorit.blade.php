@extends('layouts.user')

@section('title', 'Koleksi Favorit')
@section('page-title', 'Koleksi Favorit Saya')
@section('page-subtitle', 'Buku-buku yang Anda sukai')

@section('content')
    <!-- HEADER INFO -->
    <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white p-6 rounded-xl shadow-lg mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold mb-2">
                    <i class="fas fa-heart mr-2"></i>
                    Koleksi Favorit Saya
                </h3>
                <p class="text-red-100">Buku-buku pilihan yang Anda sukai</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold">{{ $bukus->total() }}</p>
                <p class="text-sm text-red-100">Total Buku</p>
            </div>
        </div>
    </div>

    @if($bukus->count() > 0)
    <!-- BOOK GRID -->
    <div class="grid md:grid-cols-4 gap-6">
        @foreach($bukus as $buku)
        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition group">
            <!-- Book Cover -->
            <div class="relative bg-gradient-to-br from-green-400 to-green-600 overflow-hidden" style="height: 192px;">
                @if($buku->cover_image)
                    <img src="{{ asset('storage/' . $buku->cover_image) }}" 
                         alt="{{ $buku->Judul }}" 
                         class="absolute inset-0 w-full h-full object-cover object-top">
                @else
                    <div class="absolute inset-0 flex items-center justify-center">
                        <i class="fas fa-book text-white text-5xl opacity-80"></i>
                    </div>
                @endif
                <div class="absolute top-2 right-2">
                    <form action="{{ route('user.koleksi.hapus', $buku->BukuID) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 p-2 rounded-full transition" title="Hapus dari favorit">
                            <i class="fas fa-heart text-white"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Book Info -->
            <div class="p-4">
                <h4 class="font-bold text-gray-800 mb-1 line-clamp-2">{{ $buku->Judul }}</h4>
                <p class="text-sm text-gray-500 mb-2">{{ $buku->Penulis }}</p>
                <p class="text-xs text-gray-400 mb-3">{{ $buku->Penerbit }} • {{ $buku->TahunTerbit }}</p>
                
                <!-- Categories -->
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach($buku->kategoris as $kategori)
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                        {{ $kategori->NamaKategori }}
                    </span>
                    @endforeach
                </div>

                <!-- Rating -->
                <div class="flex items-center mb-3">
                    @php
                        $rating = $buku->averageRating();
                        $fullStars = floor($rating);
                        $halfStar = ($rating - $fullStars) >= 0.5;
                    @endphp
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $fullStars)
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                        @elseif($i == $fullStars + 1 && $halfStar)
                            <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                        @else
                            <i class="far fa-star text-yellow-400 text-sm"></i>
                        @endif
                    @endfor
                    <span class="text-xs text-gray-500 ml-2">({{ number_format($rating, 1) }})</span>
                </div>

                <!-- Status & Action -->
                <div class="flex items-center justify-between">
                    @if($buku->isAvailable())
                        <span class="text-xs text-green-600 font-medium">
                            <i class="fas fa-check-circle"></i> Tersedia
                        </span>
                        <form action="{{ route('user.pinjam.buku', $buku->BukuID) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-600 transition">
                                Pinjam
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-red-600 font-medium">
                            <i class="fas fa-times-circle"></i> Dipinjam
                        </span>
                        <button disabled class="bg-gray-300 text-gray-500 px-4 py-2 rounded-lg text-sm cursor-not-allowed">
                            Tidak Tersedia
                        </button>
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
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-md p-12 text-center">
        <div class="max-w-md mx-auto">
            <i class="fas fa-heart-broken text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Koleksi Favorit Kosong</h3>
            <p class="text-gray-500 mb-6">Anda belum menambahkan buku ke koleksi favorit. Jelajahi rekomendasi buku di dashboard dan tambahkan buku yang Anda sukai!</p>
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                <p class="text-sm text-gray-700 mb-2">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                    <strong>Tips:</strong> Untuk menambahkan buku ke favorit:
                </p>
                <ol class="text-sm text-gray-600 text-left list-decimal list-inside space-y-1">
                    <li>Kembali ke Dashboard</li>
                    <li>Lihat rekomendasi buku</li>
                    <li>Klik tombol <i class="fas fa-heart text-red-500"></i> pada buku yang Anda suka</li>
                </ol>
            </div>
            
            <a href="{{ route('user.dashboard') }}" class="inline-block bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
    @endif
@endsection
