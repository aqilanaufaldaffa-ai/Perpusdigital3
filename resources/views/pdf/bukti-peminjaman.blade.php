<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Peminjaman Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 10px;
        }
        h1 {
            color: #2563eb;
            margin: 0;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-label {
            font-weight: bold;
            color: #333;
            display: inline-block;
            width: 150px;
        }
        .info-value {
            color: #666;
        }
        .book-details {
            background-color: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .important {
            background-color: #fef3c7;
            padding: 10px;
            border-left: 4px solid #f59e0b;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BUKTI PEMINJAMAN BUKU</h1>
        <p>Perpustakaan Digital</p>
    </div>

    <div class="info-section">
        <div><span class="info-label">ID Peminjaman:</span> <span class="info-value">#{{ $peminjaman->PeminjamanID }}</span></div>
        <div><span class="info-label">Tanggal Peminjaman:</span> <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->TanggalPeminjaman)->format('d F Y') }}</span></div>
        <div><span class="info-label">Tanggal Jatuh Tempo:</span> <span class="info-value">{{ $dueDate->format('d F Y') }}</span></div>
        <div><span class="info-label">Status:</span> <span class="info-value">{{ ucfirst($peminjaman->StatusPeminjaman) }}</span></div>
    </div>

    <h3 style="color: #2563eb;">Informasi Peminjam</h3>
    <div class="info-section">
        <div><span class="info-label">Nama:</span> <span class="info-value">{{ $peminjaman->user->name }}</span></div>
        <div><span class="info-label">Email:</span> <span class="info-value">{{ $peminjaman->user->email }}</span></div>
        @if($peminjaman->user->phone)
        <div><span class="info-label">Telepon:</span> <span class="info-value">{{ $peminjaman->user->phone }}</span></div>
        @endif
    </div>

    <h3 style="color: #2563eb;">Informasi Buku</h3>
    <div class="book-details">
        <div><span class="info-label">Judul:</span> <span class="info-value">{{ $peminjaman->buku->Judul }}</span></div>
        <div><span class="info-label">Penulis:</span> <span class="info-value">{{ $peminjaman->buku->Penulis }}</span></div>
        <div><span class="info-label">Penerbit:</span> <span class="info-value">{{ $peminjaman->buku->Penerbit }}</span></div>
        <div><span class="info-label">Tahun Terbit:</span> <span class="info-value">{{ $peminjaman->buku->TahunTerbit }}</span></div>
    </div>

    <div class="important">
        <strong>⚠️ Penting:</strong> Harap kembalikan buku tepat waktu sebelum tanggal jatuh tempo ({{ $dueDate->format('d F Y') }}). Keterlambatan pengembalian dapat dikenakan sanksi.
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak pada {{ date('d F Y H:i') }}</p>
        <p>Terima kasih telah menggunakan layanan perpustakaan kami</p>
    </div>
</body>
</html>
