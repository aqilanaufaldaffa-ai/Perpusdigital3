@extends('layouts.petugas')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')
@section('page-subtitle', 'Kelola koleksi buku perpustakaan')

@section('content')
    <!-- HEADER & BUTTON -->
    <div class="flex justify-between items-center mb-6">
        <div></div>
        <a href="{{ route('petugas.buku.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>
            Tambah Buku
        </a>
    </div>

    <!-- STATS CARDS -->
    <div class="grid md:grid-cols-3 gap-6 mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm mb-1">Total Buku</p>
                    <h3 class="text-4xl font-bold">{{ $bukus->total() }}</h3>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fas fa-book text-3xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm mb-1">Tersedia</p>
                    <h3 class="text-4xl font-bold">{{ $bukus->filter(fn($b) => $b->isAvailable())->count() }}</h3>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fas fa-check-circle text-3xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm mb-1">Dipinjam</p>
                    <h3 class="text-4xl font-bold">{{ $bukus->filter(fn($b) => !$b->isAvailable())->count() }}</h3>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fas fa-book-reader text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- GRID BUKU CARDS -->
    @if($bukus->count() > 0)
    <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($bukus as $buku)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
            <!-- Book Cover -->
            <div class="relative bg-gradient-to-br from-blue-400 via-blue-500 to-blue-600 overflow-hidden" style="height: 220px;">
                @if($buku->cover_image)
                    <img src="{{ asset('storage/' . $buku->cover_image) }}" 
                         alt="{{ $buku->Judul }}" 
                         class="absolute inset-0 w-full h-full object-cover object-top">
                @else
                    <div class="absolute inset-0 bg-black opacity-10"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
                        <i class="fas fa-book text-white text-6xl mb-4 opacity-80"></i>
                        <h3 class="text-white font-bold text-lg line-clamp-2">{{ $buku->Judul }}</h3>
                    </div>
                @endif
                
                <!-- Status Badge -->
                <div class="absolute top-4 right-4">
                    @if($buku->isAvailable())
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-500 text-white shadow-lg">
                            <i class="fas fa-check-circle mr-1"></i> Tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-white shadow-lg">
                            <i class="fas fa-times-circle mr-1"></i> Dipinjam
                        </span>
                    @endif
                </div>
            </div>
            
            <!-- Book Info -->
            <div class="p-5">
                <div class="mb-3">
                    <h4 class="font-bold text-gray-800 text-lg mb-1 line-clamp-1">{{ $buku->Judul }}</h4>
                    <p class="text-sm text-gray-600 flex items-center">
                        <i class="fas fa-user mr-2 text-blue-500"></i>
                        {{ $buku->Penulis }}
                    </p>
                </div>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                    <span class="flex items-center">
                        <i class="fas fa-building mr-1 text-gray-400"></i>
                        {{ Str::limit($buku->Penerbit, 15) }}
                    </span>
                    <span class="flex items-center">
                        <i class="fas fa-calendar mr-1 text-gray-400"></i>
                        {{ $buku->TahunTerbit }}
                    </span>
                </div>
                
                <!-- Categories -->
                <div class="flex flex-wrap gap-1 mb-4">
                    @foreach($buku->kategoris->take(2) as $kategori)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-tag mr-1"></i>
                        {{ $kategori->NamaKategori }}
                    </span>
                    @endforeach
                    @if($buku->kategoris->count() > 2)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                        +{{ $buku->kategoris->count() - 2 }}
                    </span>
                    @endif
                </div>
                
                <!-- Actions -->
                <div class="flex gap-2">
                    <a href="{{ route('petugas.buku.edit', $buku->BukuID) }}" 
                       class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-sm font-medium">
                        <i class="fas fa-edit mr-1"></i>
                        Edit
                    </a>
                    <form action="{{ route('petugas.buku.delete', $buku->BukuID) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-sm font-medium">
                            <i class="fas fa-trash mr-1"></i>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($bukus->hasPages())
    <div class="mt-8">
        {{ $bukus->links() }}
    </div>
    @endif
    
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <div class="flex flex-col items-center justify-center">
            <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg font-medium mb-2">Belum ada buku</p>
            <p class="text-gray-400 text-sm mb-6">Mulai tambahkan buku ke perpustakaan</p>
            <a href="{{ route('petugas.buku.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-md">
                <i class="fas fa-plus mr-2"></i>
                Tambah Buku Pertama
            </a>
        </div>
    </div>
    @endif
@endsection

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')
@section('page-subtitle', 'Kelola koleksi buku perpustakaan')

@section('content')
    <!-- TOMBOL TAMBAH -->
    <div class="mb-6">
        <a href="{{ route('petugas.buku.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Tambah Buku
        </a>
    </div>

    <!-- STATS SEDERHANA -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded border-l-4 border-blue-600">
            <p class="text-2xl font-bold text-blue-600">{{ $bukus->total() }}</p>
            <p class="text-sm text-gray-600">Total Buku</p>
        </div>
        <div class="bg-white p-4 rounded border-l-4 border-green-600">
            <p class="text-2xl font-bold text-green-600">{{ $bukus->filter(fn($b) => $b->isAvailable())->count() }}</p>
            <p class="text-sm text-gray-600">Tersedia</p>
        </div>
        <div class="bg-white p-4 rounded border-l-4 border-red-600">
            <p class="text-2xl font-bold text-red-600">{{ $bukus->filter(fn($b) => !$b->isAvailable())->count() }}</p>
            <p class="text-sm text-gray-600">Dipinjam</p>
        </div>
    </div>

    <!-- TABEL BUKU -->
    <div class="bg-white rounded border">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-sm">No</th>
                    <th class="px-4 py-3 text-left text-sm">Judul</th>
                    <th class="px-4 py-3 text-left text-sm">Penulis</th>
                    <th class="px-4 py-3 text-left text-sm">Tahun</th>
                    <th class="px-4 py-3 text-left text-sm">Kategori</th>
                    <th class="px-4 py-3 text-left text-sm">Status</th>
                    <th class="px-4 py-3 text-center text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bukus as $index => $buku)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-600">{{ $index + 1 }}</td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $buku->Judul }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $buku->Penulis }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $buku->TahunTerbit }}</td>
                    <td class="px-4 py-3">
                        @foreach($buku->kategoris->take(2) as $kategori)
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">{{ $kategori->NamaKategori }}</span>
                        @endforeach
                    </td>
                    <td class="px-4 py-3">
                        @if($buku->isAvailable())
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Tersedia</span>
                        @else
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">Dipinjam</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('petugas.buku.edit', $buku->BukuID) }}" class="text-blue-600 hover:underline text-sm mr-2">Edit</a>
                        <form action="{{ route('petugas.buku.delete', $buku->BukuID) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $bukus->links() }}
    </div>

    @if($bukus->count() === 0)
    <div class="bg-white rounded border p-12 text-center">
        <p class="text-gray-500 mb-4">Belum ada buku</p>
        <a href="{{ route('petugas.buku.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            + Tambah Buku
        </a>
    </div>
    @endif
@endsection
