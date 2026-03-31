@extends('layouts.user')

@section('title', 'Bukti Peminjaman')
@section('page-title', 'Bukti Peminjaman')
@section('page-subtitle', 'Cetak bukti peminjaman Anda')

@section('content')
    <div class="max-w-3xl mx-auto">
        <!-- SUCCESS MESSAGE -->
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg mb-6 shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3 text-2xl"></i>
                <div>
                    <p class="text-green-800 font-semibold">Pengajuan Peminjaman Berhasil!</p>
                    <p class="text-sm text-green-700 mt-1">Silakan cetak bukti peminjaman dan tunggu konfirmasi dari admin/petugas</p>
                </div>
            </div>
        </div>

        <!-- BUKTI PEMINJAMAN CARD -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden" id="buktiPeminjaman">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
                <div class="text-center">
                    <i class="fas fa-book-reader text-4xl mb-3"></i>
                    <h2 class="text-2xl font-bold">BUKTI PEMINJAMAN BUKU</h2>
                    <p class="text-blue-100 text-sm mt-2">Perpustakaan Digital</p>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Info Peminjaman -->
                <div class="mb-6 pb-6 border-b">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        Informasi Peminjaman
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">No. Peminjaman</p>
                            <p class="font-semibold text-gray-800">#{{ str_pad($peminjaman->PeminjamanID, 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i> Menunggu Konfirmasi
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Peminjaman</p>
                            <p class="font-semibold text-gray-800">{{ $peminjaman->TanggalPeminjaman->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Batas Pengembalian</p>
                            <p class="font-semibold text-gray-800">{{ $dueDate->format('d F Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Peminjam -->
                <div class="mb-6 pb-6 border-b">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user text-blue-600 mr-2"></i>
                        Data Peminjam
                    </h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Nama</p>
                            <p class="font-semibold text-gray-800">{{ $peminjaman->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold text-gray-800">{{ $peminjaman->user->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Buku -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-book text-blue-600 mr-2"></i>
                        Detail Buku
                    </h3>
                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="flex items-start space-x-4">
                            <div class="bg-gradient-to-br from-blue-500 to-blue-600 w-20 h-28 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                                <i class="fas fa-book text-white text-3xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 text-lg mb-2">{{ $peminjaman->buku->Judul }}</h4>
                                <div class="space-y-1 text-sm">
                                    <p class="text-gray-700"><span class="font-semibold">Penulis:</span> {{ $peminjaman->buku->Penulis }}</p>
                                    <p class="text-gray-700"><span class="font-semibold">Penerbit:</span> {{ $peminjaman->buku->Penerbit }}</p>
                                    <p class="text-gray-700"><span class="font-semibold">Tahun Terbit:</span> {{ $peminjaman->buku->TahunTerbit }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <span class="font-semibold">Catatan:</span> Harap menunggu konfirmasi dari admin/petugas. Setelah disetujui, status akan berubah menjadi "Dipinjam" dan buku dapat diambil.
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-8 py-4 border-t">
                <p class="text-xs text-gray-500 text-center">
                    Dokumen ini dicetak pada {{ now()->format('d F Y, H:i') }} WIB
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 mt-6">
            <button onclick="window.print()" class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-lg font-semibold">
                <i class="fas fa-print mr-2"></i>
                Cetak Bukti
            </button>
            <a href="{{ route('user.riwayat') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                Lihat Riwayat
            </a>
            <a href="{{ route('user.katalog.buku') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                Kembali
            </a>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #buktiPeminjaman, #buktiPeminjaman * {
                visibility: visible;
            }
            #buktiPeminjaman {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>
@endsection
