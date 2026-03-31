@extends('layouts.petugas')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')
@section('page-subtitle', 'Kelola peminjaman dan pengembalian buku')

@section('content')
    <!-- FILTER & STATS -->
    <div class="grid md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">Total Peminjaman</p>
            <p class="text-2xl font-bold text-gray-800">{{ $peminjaman->total() }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-yellow-500">
            <p class="text-sm text-gray-500">Menunggu Konfirmasi</p>
            <p class="text-2xl font-bold text-gray-800">{{ $peminjaman->where('StatusPeminjaman', 'menunggu_konfirmasi')->count() }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-green-500">
            <p class="text-sm text-gray-500">Dipinjam</p>
            <p class="text-2xl font-bold text-gray-800">{{ $peminjaman->where('StatusPeminjaman', 'dipinjam')->count() }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-orange-500">
            <p class="text-sm text-gray-500">Menunggu Pengembalian</p>
            <p class="text-2xl font-bold text-gray-800">{{ $peminjaman->where('StatusPeminjaman', 'menunggu_pengembalian')->count() }}</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-md border-l-4 border-gray-500">
            <p class="text-sm text-gray-500">Dikembalikan</p>
            <p class="text-2xl font-bold text-gray-800">{{ $peminjaman->where('StatusPeminjaman', 'dikembalikan')->count() }}</p>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-list text-blue-600 mr-2"></i>
                Daftar Peminjaman
            </h3>
            <div class="flex gap-2">
                <input type="text" placeholder="Cari peminjam atau buku..." 
                       class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        @if($peminjaman->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Peminjam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Buku</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tgl Pinjam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tgl Kembali</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($peminjaman as $index => $pinjam)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600">{{ $peminjaman->firstItem() + $index }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-3">
                                <div class="bg-blue-100 w-10 h-10 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $pinjam->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $pinjam->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $pinjam->buku->Judul }}</p>
                            <p class="text-xs text-gray-500">{{ $pinjam->buku->Penulis }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-sm">{{ $pinjam->TanggalPeminjaman->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-gray-500 text-sm">
                            @if($pinjam->TanggalPengembalian)
                                {{ $pinjam->TanggalPengembalian->format('d M Y') }}
                            @else
                                <span class="text-gray-400">{{ $pinjam->TanggalPeminjaman->addDays(7)->format('d M Y') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($pinjam->StatusPeminjaman === 'menunggu_konfirmasi')
                                <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full font-medium">
                                    <i class="fas fa-clock"></i> Menunggu Konfirmasi
                                </span>
                            @elseif($pinjam->StatusPeminjaman === 'ditolak')
                                <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full font-medium">
                                    <i class="fas fa-times-circle"></i> Ditolak
                                </span>
                            @elseif($pinjam->StatusPeminjaman === 'menunggu_pengembalian')
                                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full font-medium">
                                    <i class="fas fa-hourglass-half"></i> Menunggu Pengembalian
                                </span>
                            @elseif($pinjam->StatusPeminjaman === 'dikembalikan')
                                <span class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded-full font-medium">
                                    <i class="fas fa-check-circle"></i> Dikembalikan
                                </span>
                            @elseif($pinjam->isOverdue())
                                <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full font-medium">
                                    <i class="fas fa-exclamation-triangle"></i> Terlambat
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full font-medium">
                                    <i class="fas fa-book-reader"></i> Dipinjam
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                @if($pinjam->StatusPeminjaman === 'menunggu_konfirmasi')
                                    <form action="{{ route('petugas.peminjaman.setujui', $pinjam->PeminjamanID) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700 transition"
                                                onclick="return confirm('Setujui peminjaman ini?')">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('petugas.peminjaman.tolak', $pinjam->PeminjamanID) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded-lg hover:bg-red-700 transition"
                                                onclick="return confirm('Tolak peminjaman ini?')">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </form>
                                @elseif($pinjam->StatusPeminjaman === 'menunggu_pengembalian')
                                    <form action="{{ route('petugas.pengembalian.setujui', $pinjam->PeminjamanID) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700 transition"
                                                onclick="return confirm('Setujui pengembalian ini?')">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('petugas.pengembalian.tolak', $pinjam->PeminjamanID) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded-lg hover:bg-red-700 transition"
                                                onclick="return confirm('Tolak pengembalian ini?')">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </form>
                                @elseif($pinjam->StatusPeminjaman === 'dipinjam')
                                    <span class="text-xs text-gray-500">Sedang Dipinjam</span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $peminjaman->links() }}
        </div>
        @else
        <div class="text-center py-12 text-gray-500">
            <i class="fas fa-inbox text-6xl mb-4 opacity-50"></i>
            <p class="text-lg font-medium mb-2">Belum Ada Data Peminjaman</p>
            <p class="text-sm">Belum ada transaksi peminjaman buku</p>
        </div>
        @endif
    </div>
@endsection
