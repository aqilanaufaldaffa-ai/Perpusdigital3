@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas')
@section('page-subtitle', 'Kelola perpustakaan dengan mudah')

@section('content')
    <!-- WELCOME CARD -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-8 rounded-xl shadow-lg mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->check() ? auth()->user()->name : 'Guest' }}! 👋</h3>
                <p class="text-blue-100">Anda login sebagai Petugas Perpustakaan</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-user-tie text-6xl opacity-20"></i>
            </div>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="grid md:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Buku</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalBuku ?? 0 }}</h3>
                    <p class="text-xs text-green-600 mt-1">
                        <i class="fas fa-arrow-up"></i> Koleksi lengkap
                    </p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-book text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Tersedia</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $bukuTersedia ?? 0 }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Siap dipinjam</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Dipinjam</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $bukuDipinjam ?? 0 }}</h3>
                    <p class="text-xs text-yellow-600 mt-1">Sedang dipinjam</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-hand-holding text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-red-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Terlambat</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $bukuTerlambat ?? 0 }}</h3>
                    <p class="text-xs text-red-600 mt-1">
                        <i class="fas fa-exclamation-triangle"></i> Perlu tindakan
                    </p>
                </div>
                <div class="bg-red-100 p-3 rounded-lg">
                    <i class="fas fa-clock text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        
        <a href="{{ route('petugas.katalog.buku') }}" class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition group">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 p-4 rounded-lg group-hover:bg-blue-200 transition">
                    <i class="fas fa-book text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Kelola Buku</h4>
                    <p class="text-sm text-gray-500">Tambah, edit, hapus buku</p>
                </div>
            </div>
        </a>

        <a href="{{ route('petugas.peminjaman') }}" class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition group">
            <div class="flex items-center space-x-4">
                <div class="bg-green-100 p-4 rounded-lg group-hover:bg-green-200 transition">
                    <i class="fas fa-exchange-alt text-green-600 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Peminjaman</h4>
                    <p class="text-sm text-gray-500">Proses pinjam & kembali</p>
                </div>
            </div>
        </a>

        <a href="{{ route('laporan') }}" class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition group">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 p-4 rounded-lg group-hover:bg-blue-200 transition">
                    <i class="fas fa-chart-bar text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Laporan</h4>
                    <p class="text-sm text-gray-500">Lihat statistik</p>
                </div>
            </div>
        </a>

    </div>

    <!-- RECENT TRANSACTIONS -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-history text-blue-600 mr-2"></i>
                Transaksi Terbaru
            </h3>
            <a href="{{ route('petugas.peminjaman') }}" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
        </div>

        @if(isset($peminjamanTerbaru) && $peminjamanTerbaru->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Buku</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal Pinjam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($peminjamanTerbaru as $pinjam)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-3">
                                <div class="bg-blue-100 w-8 h-8 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600 text-xs"></i>
                                </div>
                                <span class="font-medium text-gray-800">{{ $pinjam->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $pinjam->buku->Judul }}</td>
                        <td class="px-4 py-3 text-gray-500 text-sm">{{ $pinjam->TanggalPeminjaman->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            @if($pinjam->StatusPeminjaman === 'dikembalikan')
                                <span class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded-full font-medium">
                                    Dikembalikan
                                </span>
                            @elseif($pinjam->isOverdue())
                                <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full font-medium">
                                    Terlambat
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full font-medium">
                                    Aktif
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
            <p>Belum ada transaksi peminjaman</p>
        </div>
        @endif
    </div>
@endsection
