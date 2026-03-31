<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #2563eb;
            margin-bottom: 5px;
        }
        .date {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }
        .stats {
            margin-bottom: 20px;
        }
        .stat-box {
            display: inline-block;
            width: 23%;
            padding: 10px;
            margin: 5px;
            border: 1px solid #ddd;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #2563eb;
            color: white;
            padding: 8px;
            text-align: left;
        }
        td {
            padding: 6px;
            border-bottom: 1px solid #ddd;
        }
        h2 {
            color: #2563eb;
            margin-top: 20px;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .page-break {
            page-break-after: always;
        }
        .section-title {
            background-color: #2563eb;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- HALAMAN 1: COVER & STATISTIK -->
    <h1>LAPORAN PERPUSTAKAAN</h1>
    <div class="date">Tanggal: {{ date('d F Y') }}</div>

    <h2>Statistik Umum</h2>
    <div class="stats">
        <div class="stat-box">
            <strong>Total Buku</strong><br>
            {{ $totalBuku }}
        </div>
        <div class="stat-box">
            <strong>Total Peminjaman</strong><br>
            {{ $totalPeminjaman }}
        </div>
        <div class="stat-box">
            <strong>Sedang Dipinjam</strong><br>
            {{ $sedangDipinjam }}
        </div>
        <div class="stat-box">
            <strong>Total Anggota</strong><br>
            {{ $totalAnggota }}
        </div>
    </div>

    <div class="page-break"></div>

    <!-- HALAMAN 2: BUKU TERPOPULER -->
    <div class="section-title">LAPORAN BUKU TERPOPULER</div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Jumlah Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bukuTerpopuler as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->buku->Judul }}</td>
                <td>{{ $item->buku->Penulis }}</td>
                <td>{{ $item->buku->Penerbit }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $item->total }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>

    <!-- HALAMAN 3: KATEGORI TERPOPULER -->
    <div class="section-title">LAPORAN KATEGORI TERPOPULER</div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Jumlah Buku</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategoriTerpopuler as $index => $kategori)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $kategori->NamaKategori }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $kategori->total_buku }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>

    <!-- HALAMAN 4: PEMINJAMAN TERBARU -->
    <div class="section-title">LAPORAN PEMINJAMAN TERBARU</div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamanTerbaru as $index => $peminjaman)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $peminjaman->user->name }}</td>
                <td>{{ $peminjaman->buku->Judul }}</td>
                <td>{{ \Carbon\Carbon::parse($peminjaman->TanggalPeminjaman)->format('d/m/Y') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $peminjaman->StatusPeminjaman)) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>

    <!-- HALAMAN 5: ANGGOTA TERAKTIF -->
    <div class="section-title">LAPORAN ANGGOTA TERAKTIF</div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Email</th>
                <th>Total Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggotaTeraktif as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->user->email }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $item->total }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
