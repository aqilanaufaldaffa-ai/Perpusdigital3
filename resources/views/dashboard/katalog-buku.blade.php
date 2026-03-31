@extends('layouts.user')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')
@section('page-subtitle', 'Jelajahi semua koleksi buku perpustakaan')

@section('content')
    <!-- STATS CARDS -->
    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm mb-1">Total Buku</p>
                    <h3 class="text-4xl font-bold">{{ $bukus->total() }}</h3>
                    <p class="text-blue-100 text-xs mt-2">Koleksi perpustakaan</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fas fa-book text-3xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm mb-1">Buku Tersedia</p>
                    <h3 class="text-4xl font-bold">{{ $bukus->filter(fn($b) => $b->isAvailable())->count() }}</h3>
                    <p class="text-green-100 text-xs mt-2">Siap dipinjam</p>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fas fa-check-circle text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- INFO BANNER -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg mb-6 shadow-sm">
        <div class="flex items-center">
            <i class="fas fa-info-circle text-blue-500 mr-3 text-xl"></i>
            <p class="text-sm text-blue-800">
                Klik <span class="font-semibold">+ Favorit</span> untuk menambahkan buku ke koleksi favorit Anda
            </p>
        </div>
    </div>

    <!-- TABEL BUKU -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">No</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Judul Buku</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Penulis</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Tahun</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Kategori</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($bukus as $index => $buku)
                    <tr class="hover:bg-blue-50 transition duration-150">
                        <td class="px-6 py-4 text-gray-600 font-medium">{{ $bukus->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                @if($buku->cover_image)
                                    <img src="{{ asset('storage/' . $buku->cover_image) }}" 
                                         alt="{{ $buku->Judul }}" 
                                         class="w-12 h-16 object-cover rounded-lg border-2 border-gray-200 flex-shrink-0">
                                @else
                                    <div class="bg-blue-100 w-12 h-16 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-book text-blue-600"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $buku->Judul }}</p>
                                    <p class="text-xs text-gray-500">{{ $buku->Penerbit }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $buku->Penulis }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $buku->TahunTerbit }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($buku->kategoris->take(2) as $kategori)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $kategori->NamaKategori }}
                                </span>
                                @endforeach
                                @if($buku->kategoris->count() > 2)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    +{{ $buku->kategoris->count() - 2 }}
                                </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($buku->isAvailable())
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i> Dipinjam
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                @if(in_array($buku->BukuID, $koleksiBukuIds))
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-gray-100 text-gray-600">
                                        <i class="fas fa-heart mr-1"></i> Di Favorit
                                    </span>
                                @else
                                    <form action="{{ route('user.koleksi.tambah', $buku->BukuID) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                            <i class="fas fa-heart mr-1"></i> Favorit
                                        </button>
                                    </form>
                                @endif
                                
                                @if($buku->isAvailable())
                                    <form action="{{ route('user.pinjam.buku', $buku->BukuID) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200 transition">
                                            <i class="fas fa-book-reader mr-1"></i> Pinjam
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-gray-100 text-gray-400 cursor-not-allowed">
                                        <i class="fas fa-ban mr-1"></i> Tidak Tersedia
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                                <p class="text-gray-500 text-lg font-medium">Belum ada buku tersedia</p>
                                <p class="text-gray-400 text-sm mt-2">Buku akan segera ditambahkan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($bukus->hasPages())
    <div class="mt-6">
        {{ $bukus->links() }}
    </div>
    @endif
@endsection
