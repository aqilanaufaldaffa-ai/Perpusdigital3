<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Terbaru</title>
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
            margin-bottom: 30px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f59e0b;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .section-title {
            background-color: #f59e0b;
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
    <div class="section-title">LAPORAN PEMINJAMAN TERBARU</div>
    <div class="date">Tanggal: {{ date('d F Y') }}</div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Peminjam</th>
                <th style="width: 35%;">Judul Buku</th>
                <th style="width: 15%;">Tanggal Pinjam</th>
                <th style="width: 20%;">Status</th>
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
</body>
</html>
