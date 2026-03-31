@extends('layouts.petugas')

@section('title', 'Kelola Ulasan')
@section('page-title', 'Kelola Ulasan Buku')
@section('page-subtitle', 'Lihat semua ulasan dari user')

@section('content')
    <!-- STATISTIK -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Ulasan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUlasan }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-comments text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Rating Rata-rata</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2 flex items-center">
                        {{ $totalUlasan > 0 ? number_format($ratingRataRata, 1) : '0.0' }}
                        <i class="fas fa-star text-yellow-400 text-2xl ml-2"></i>
                    </h3>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Ulasan Bulan Ini</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $ulasanBulanIni }}</h3>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR ULASAN -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white">
            <h3 class="text-xl font-bold flex items-center">
                <i class="fas fa-list mr-2"></i>
                Daftar Ulasan
            </h3>
        </div>

        @if($ulasan->count() > 0)
        <div class="divide-y divide-gray-200">
            @foreach($ulasan as $review)
            <div class="p-6 hover:bg-gray-50 transition">
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user text-blue-600 text-xl"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h4 class="font-semibold text-gray-800">{{ $review->user->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $review->user->email }}</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center space-x-1 mb-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->Rating)
                                            <i class="fas fa-star text-yellow-400 text-lg"></i>
                                        @else
                                            <i class="far fa-star text-gray-300 text-lg"></i>
                                        @endif
                                    @endfor
                                    <span class="text-sm text-gray-600 ml-2">({{ $review->Rating }}/5)</span>
                                </div>
                                <p class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        <div class="bg-blue-50 p-4 rounded-lg mb-3">
                            <div class="flex items-center space-x-2 mb-2">
                                <i class="fas fa-book text-blue-600"></i>
                                <h5 class="font-semibold text-gray-800">{{ $review->buku->Judul }}</h5>
                            </div>
                            <p class="text-sm text-gray-600">{{ $review->buku->Penulis }} • {{ $review->buku->Penerbit }}</p>
                        </div>
                        
                        <p class="text-gray-700 leading-relaxed">{{ $review->Ulasan }}</p>
                        
                        @if($review->peminjaman)
                        <div class="mt-3 flex items-center justify-between">
                            <p class="text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i>
                                Ulasan dari peminjaman tanggal {{ $review->peminjaman->TanggalPeminjaman->format('d M Y') }}
                            </p>
                            <form action="{{ route('petugas.ulasan.hapus', $review->UlasanID) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-xs font-medium">
                                    <i class="fas fa-trash mr-1"></i>
                                    Hapus Ulasan
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($ulasan->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t">
            {{ $ulasan->links() }}
        </div>
        @endif
        @else
        <div class="p-12 text-center">
            <i class="fas fa-comments text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Belum ada ulasan</p>
        </div>
        @endif
    </div>
@endsection
