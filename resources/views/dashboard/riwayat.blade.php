@extends('layouts.user')

@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')
@section('page-subtitle', 'Lihat semua riwayat peminjaman buku Anda')

@section('content')
    <!-- INFO BANNER -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg mb-6 shadow-sm">
        <div class="flex items-center">
            <i class="fas fa-info-circle text-blue-500 mr-3 text-xl"></i>
            <p class="text-sm text-blue-800">
                Klik <span class="font-semibold">Cetak Bukti</span> untuk download bukti peminjaman atau <span class="font-semibold">Tulis Ulasan</span> untuk memberikan review buku
            </p>
        </div>
    </div>

    <!-- TABEL RIWAYAT -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        @if($peminjaman->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">No</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Judul Buku</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Penulis</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Tgl Pinjam</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Tgl Kembali</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($peminjaman as $index => $pinjam)
                    <tr class="hover:bg-blue-50 transition duration-150">
                        <td class="px-6 py-4 text-gray-600 font-medium">{{ $peminjaman->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                @if($pinjam->buku->cover_image)
                                    <img src="{{ asset('storage/' . $pinjam->buku->cover_image) }}" 
                                         alt="{{ $pinjam->buku->Judul }}" 
                                         class="w-12 h-16 object-cover rounded-lg border-2 border-gray-200 flex-shrink-0">
                                @else
                                    <div class="bg-blue-100 w-12 h-16 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-book text-blue-600"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $pinjam->buku->Judul }}</p>
                                    <p class="text-xs text-gray-500">{{ $pinjam->buku->Penerbit }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $pinjam->buku->Penulis }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>
                                <span class="text-sm">{{ $pinjam->TanggalPeminjaman->format('d M Y') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar-check mr-2 text-green-500"></i>
                                <span class="text-sm">
                                    @if($pinjam->TanggalPengembalian)
                                        {{ $pinjam->TanggalPengembalian->format('d M Y') }}
                                    @else
                                        {{ $pinjam->TanggalPeminjaman->addDays(7)->format('d M Y') }}
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($pinjam->StatusPeminjaman === 'menunggu_konfirmasi')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i> Menunggu Konfirmasi
                                </span>
                            @elseif($pinjam->StatusPeminjaman === 'ditolak')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i> Ditolak
                                </span>
                            @elseif($pinjam->StatusPeminjaman === 'menunggu_pengembalian')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                    <i class="fas fa-hourglass-half mr-1"></i> Menunggu Pengembalian
                                </span>
                            @elseif($pinjam->StatusPeminjaman === 'dikembalikan')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                    <i class="fas fa-check-circle mr-1"></i> Dikembalikan
                                </span>
                            @elseif($pinjam->isOverdue())
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Terlambat
                                </span>
                            @elseif($pinjam->daysRemaining() <= 2)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i> Segera Kembali
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    <i class="fas fa-book-reader mr-1"></i> Dipinjam
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('user.peminjaman.cetak', $pinjam->PeminjamanID) }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 transition" 
                                   target="_blank">
                                    <i class="fas fa-print mr-1"></i> Cetak Bukti
                                </a>
                                
                                @if($pinjam->StatusPeminjaman === 'dipinjam')
                                    <button onclick="openReturnModal({{ $pinjam->PeminjamanID }}, '{{ addslashes($pinjam->buku->Judul) }}')" 
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-orange-100 text-orange-700 hover:bg-orange-200 transition">
                                        <i class="fas fa-undo mr-1"></i> Ajukan Pengembalian
                                    </button>
                                @endif
                                
                                @if($pinjam->StatusPeminjaman === 'dikembalikan')
                                    @php
                                        $ulasanExist = $pinjam->ulasan;
                                    @endphp
                                    @if($ulasanExist)
                                        <button onclick="openReviewModal({{ $pinjam->PeminjamanID }}, '{{ addslashes($pinjam->buku->Judul) }}', {{ $ulasanExist->Rating }}, '{{ addslashes($ulasanExist->Ulasan) }}')" 
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition">
                                            <i class="fas fa-edit mr-1"></i> Edit Ulasan
                                        </button>
                                        <form action="{{ route('user.ulasan.hapus', $pinjam->PeminjamanID) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-red-100 text-red-700 hover:bg-red-200 transition">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <button onclick="openReviewModal({{ $pinjam->PeminjamanID }}, '{{ addslashes($pinjam->buku->Judul) }}', 0, '')" 
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200 transition">
                                            <i class="fas fa-star mr-1"></i> Tulis Ulasan
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($peminjaman->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t">
            {{ $peminjaman->links() }}
        </div>
        @endif
        @else
        <div class="p-12 text-center">
            <div class="flex flex-col items-center justify-center">
                <i class="fas fa-history text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg font-medium mb-2">Belum Ada Riwayat Peminjaman</p>
                <p class="text-gray-400 text-sm mb-6">Anda belum pernah meminjam buku</p>
                <a href="{{ route('user.katalog.buku') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-md">
                    <i class="fas fa-book mr-2"></i>
                    Jelajahi Katalog Buku
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- MODAL TULIS ULASAN -->
    <div id="reviewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 transform transition-all">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-4 rounded-t-xl">
                <h3 class="text-xl font-bold flex items-center">
                    <i class="fas fa-star mr-2"></i>
                    <span id="reviewModalTitle">Tulis Ulasan</span>
                </h3>
            </div>
            
            <div class="p-6">
                <p id="reviewBookTitle" class="text-gray-700 mb-4 font-medium"></p>
                
                <form id="reviewForm" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-3">Rating Buku</label>
                        <div class="flex items-center space-x-2">
                            <div class="flex space-x-1" id="starRating">
                                @for($i = 1; $i <= 5; $i++)
                                <button type="button" onclick="setRating({{ $i }})" class="star-btn focus:outline-none transition-all duration-200">
                                    <i class="far fa-star text-4xl text-gray-300 hover:text-yellow-400"></i>
                                </button>
                                @endfor
                            </div>
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" required>
                        <p class="text-xs text-gray-500 mt-2">Klik bintang untuk memberikan rating (1-5)</p>
                        <p id="ratingText" class="text-sm font-semibold text-blue-600 mt-1"></p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Ulasan Anda</label>
                        <textarea name="ulasan" id="ulasanText" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" 
                                  placeholder="Bagikan pengalaman Anda membaca buku ini..." required></textarea>
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition font-semibold shadow-md">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Ulasan
                        </button>
                        <button type="button" onclick="closeReviewModal()" 
                                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL AJUKAN PENGEMBALIAN -->
    <div id="returnModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 transform transition-all">
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 text-white px-6 py-4 rounded-t-xl">
                <h3 class="text-xl font-bold flex items-center">
                    <i class="fas fa-undo mr-2"></i>
                    Ajukan Pengembalian
                </h3>
            </div>
            
            <div class="p-6">
                <p id="returnBookTitle" class="text-gray-700 mb-4 font-medium"></p>
                
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg mb-6">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        Setelah mengajukan pengembalian, harap tunggu konfirmasi dari admin/petugas. Buku dapat dikembalikan setelah disetujui.
                    </p>
                </div>
                
                <form id="returnForm" method="POST">
                    @csrf
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-orange-600 to-orange-700 text-white px-6 py-3 rounded-lg hover:from-orange-700 hover:to-orange-800 transition font-semibold shadow-md">
                            <i class="fas fa-check mr-2"></i>
                            Ajukan Pengembalian
                        </button>
                        <button type="button" onclick="closeReturnModal()" 
                                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentRating = 0;
        
        function setRating(rating) {
            currentRating = rating;
            document.getElementById('ratingInput').value = rating;
            
            // Update star icons
            const stars = document.querySelectorAll('.star-btn i');
            stars.forEach((star, index) => {
                if (index < rating) {
                    // Filled star (solid)
                    star.classList.remove('far', 'text-gray-300');
                    star.classList.add('fas', 'text-yellow-400');
                } else {
                    // Empty star (outline)
                    star.classList.remove('fas', 'text-yellow-400');
                    star.classList.add('far', 'text-gray-300');
                }
            });
            
            // Update rating text
            const ratingTexts = ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Bagus', 'Sangat Bagus'];
            document.getElementById('ratingText').textContent = ratingTexts[rating] + ' (' + rating + '/5)';
        }
        
        function openReviewModal(peminjamanId, judulBuku, existingRating = 0, existingUlasan = '') {
            document.getElementById('reviewModal').classList.remove('hidden');
            document.getElementById('reviewForm').action = '/user/ulasan/' + peminjamanId;
            document.getElementById('reviewBookTitle').innerHTML = '<i class="fas fa-book text-blue-600 mr-2"></i>' + judulBuku;
            
            // Set modal title
            if (existingRating > 0) {
                document.getElementById('reviewModalTitle').textContent = 'Edit Ulasan';
            } else {
                document.getElementById('reviewModalTitle').textContent = 'Tulis Ulasan';
            }
            
            // Set existing rating and ulasan if editing
            if (existingRating > 0) {
                setRating(existingRating);
                document.getElementById('ulasanText').value = existingUlasan;
            } else {
                currentRating = 0;
                document.getElementById('ratingInput').value = '';
                document.getElementById('ulasanText').value = '';
                document.getElementById('ratingText').textContent = '';
                
                // Reset all stars to outline
                const stars = document.querySelectorAll('.star-btn i');
                stars.forEach(star => {
                    star.classList.remove('fas', 'text-yellow-400');
                    star.classList.add('far', 'text-gray-300');
                });
            }
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
            document.getElementById('reviewForm').reset();
            currentRating = 0;
            
            // Reset stars to outline
            const stars = document.querySelectorAll('.star-btn i');
            stars.forEach(star => {
                star.classList.remove('fas', 'text-yellow-400');
                star.classList.add('far', 'text-gray-300');
            });
            document.getElementById('ratingText').textContent = '';
        }

        function openReturnModal(peminjamanId, judulBuku) {
            document.getElementById('returnModal').classList.remove('hidden');
            document.getElementById('returnForm').action = '/user/pengembalian/ajukan/' + peminjamanId;
            document.getElementById('returnBookTitle').innerHTML = '<i class="fas fa-book text-orange-600 mr-2"></i>' + judulBuku;
        }

        function closeReturnModal() {
            document.getElementById('returnModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('reviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeReviewModal();
            }
        });

        document.getElementById('returnModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeReturnModal();
            }
        });
    </script>
@endsection
