<!-- EXPORT PDF -->
<div class="bg-white rounded-xl shadow-md p-6 mb-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">
        <i class="fas fa-file-pdf text-red-500 mr-2"></i>
        Export Laporan PDF
    </h3>
    <div class="grid md:grid-cols-3 gap-4">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.laporan.pdf.buku') : route('petugas.laporan.pdf.buku') }}" 
           class="flex items-center justify-center px-4 py-3 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">
            <i class="fas fa-book mr-2"></i>
            Laporan Buku Terpopuler
        </a>
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.laporan.pdf.kategori') : route('petugas.laporan.pdf.kategori') }}" 
           class="flex items-center justify-center px-4 py-3 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
            <i class="fas fa-tags mr-2"></i>
            Laporan Kategori
        </a>
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.laporan.pdf.peminjaman') : route('petugas.laporan.pdf.peminjaman') }}" 
           class="flex items-center justify-center px-4 py-3 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition">
            <i class="fas fa-exchange-alt mr-2"></i>
            Laporan Peminjaman
        </a>
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.laporan.pdf.anggota') : route('petugas.laporan.pdf.anggota') }}" 
           class="flex items-center justify-center px-4 py-3 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition">
            <i class="fas fa-users mr-2"></i>
            Laporan Anggota Teraktif
        </a>
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.laporan.pdf') : route('petugas.laporan.pdf') }}" 
           class="flex items-center justify-center px-4 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
            <i class="fas fa-file-pdf mr-2"></i>
            Export Semua Laporan
        </a>
    </div>
</div>

<!-- STATISTIK OVERVIEW -->
<div class="grid md:grid-cols-4 gap-6 mb-8">
    
    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Buku</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalBuku ?? 0 }}</h3>
                <p class="text-xs text-gray-500 mt-1">Koleksi perpustakaan</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-lg">
                <i class="fas fa-book text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Peminjaman</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalPeminjaman ?? 0 }}</h3>
                <p class="text-xs text-green-600 mt-1">
                    <i class="fas fa-arrow-up"></i> Semua waktu
                </p>
            </div>
            <div class="bg-green-100 p-3 rounded-lg">
                <i class="fas fa-exchange-alt text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-medium">Sedang Dipinjam</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $sedangDipinjam ?? 0 }}</h3>
                <p class="text-xs text-yellow-600 mt-1">Aktif saat ini</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-lg">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Anggota</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalAnggota ?? 0 }}</h3>
                <p class="text-xs text-blue-600 mt-1">User terdaftar</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-lg">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

</div>

<!-- CHARTS ROW -->
<div class="grid md:grid-cols-2 gap-6 mb-8">
    
    <!-- BUKU TERPOPULER -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">
            <i class="fas fa-star text-yellow-500 mr-2"></i>
            Buku Terpopuler
        </h3>
        
        @if(isset($bukuTerpopuler) && $bukuTerpopuler->count() > 0)
        <div class="space-y-4">
            @foreach($bukuTerpopuler as $index => $item)
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-blue-600 font-bold text-sm">{{ $index + 1 }}</span>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-gray-800">{{ $item->buku->Judul }}</p>
                    <p class="text-xs text-gray-500">{{ $item->buku->Penulis }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-blue-600">{{ $item->total }}</p>
                    <p class="text-xs text-gray-500">peminjaman</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-chart-bar text-4xl mb-3 opacity-50"></i>
            <p>Belum ada data peminjaman</p>
        </div>
        @endif
    </div>

    <!-- KATEGORI TERPOPULER -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">
            <i class="fas fa-tags text-blue-500 mr-2"></i>
            Kategori Terpopuler
        </h3>
        
        @if(isset($kategoriTerpopuler) && $kategoriTerpopuler->count() > 0)
        <div class="space-y-4">
            @foreach($kategoriTerpopuler as $index => $item)
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-blue-600 font-bold text-sm">{{ $index + 1 }}</span>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-gray-800">{{ $item->NamaKategori }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-blue-600">{{ $item->total_buku }}</p>
                    <p class="text-xs text-gray-500">buku</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-tags text-4xl mb-3 opacity-50"></i>
            <p>Belum ada data kategori</p>
        </div>
        @endif
    </div>

</div>

<!-- PEMINJAMAN TERBARU -->
<div class="bg-white rounded-xl shadow-md p-6 mb-8">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">
            <i class="fas fa-history text-green-600 mr-2"></i>
            Peminjaman Terbaru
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
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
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
        <p>Belum ada data peminjaman</p>
    </div>
    @endif
</div>

<!-- ANGGOTA TERAKTIF -->
<div class="bg-white rounded-xl shadow-md p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-6">
        <i class="fas fa-trophy text-yellow-500 mr-2"></i>
        Anggota Teraktif
    </h3>
    
    @if(isset($anggotaTeraktif) && $anggotaTeraktif->count() > 0)
    <div class="grid md:grid-cols-3 gap-4">
        @foreach($anggotaTeraktif as $index => $item)
        <div class="border rounded-lg p-4 hover:shadow-md transition">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    @if($index === 0)
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-crown text-yellow-500 text-xl"></i>
                        </div>
                    @elseif($index === 1)
                        <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                            <i class="fas fa-medal text-gray-500 text-xl"></i>
                        </div>
                    @else
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-award text-orange-500 text-xl"></i>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="font-medium text-gray-800">{{ $item->user->name }}</p>
                    <p class="text-xs text-gray-500">{{ $item->user->email }}</p>
                    <p class="text-sm font-bold text-blue-600 mt-1">{{ $item->total }} peminjaman</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-8 text-gray-500">
        <i class="fas fa-users text-4xl mb-3 opacity-50"></i>
        <p>Belum ada data anggota</p>
    </div>
    @endif
</div>
