<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Terpopuler</title>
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
            background-color: #2563eb;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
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
    <div class="section-title">LAPORAN BUKU TERPOPULER</div>
    <div class="date">Tanggal: {{ date('d F Y') }}</div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Judul Buku</th>
                <th style="width: 25%;">Penulis</th>
                <th style="width: 20%;">Penerbit</th>
                <th style="width: 15%; text-align: center;">Jumlah Peminjaman</th>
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
</body>
</html>
