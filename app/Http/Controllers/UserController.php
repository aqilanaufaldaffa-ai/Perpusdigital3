<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\KoleksiPribadi;
use App\Models\UlasanBuku;

class UserController extends Controller
{
    /**
     * Dashboard User
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        // Statistik user
        $bukuDipinjam = Peminjaman::where('UserID', $user->id)
            ->where('StatusPeminjaman', 'dipinjam')
            ->count();
            
        $totalPinjaman = Peminjaman::where('UserID', $user->id)->count();
        
        $bukuFavorit = KoleksiPribadi::where('UserID', $user->id)->count();
        
        // Buku yang sedang dipinjam
        $peminjamanAktif = Peminjaman::with('buku')
            ->where('UserID', $user->id)
            ->where('StatusPeminjaman', 'dipinjam')
            ->latest()
            ->take(3)
            ->get();
        
        // Rekomendasi buku (buku yang belum dipinjam user)
        $bukuDipinjamIds = Peminjaman::where('UserID', $user->id)
            ->pluck('BukuID')
            ->toArray();
            
        $rekomendasiBuku = Buku::whereNotIn('BukuID', $bukuDipinjamIds)
            ->latest()
            ->take(4)
            ->get();
        
        return view('dashboard.user', compact(
            'bukuDipinjam',
            'totalPinjaman',
            'bukuFavorit',
            'peminjamanAktif',
            'rekomendasiBuku'
        ));
    }

    /**
     * Library / Koleksi Buku Favorit User
     */
    public function library()
    {
        // Ambil hanya buku yang ada di koleksi pribadi user
        $koleksiBukuIds = KoleksiPribadi::where('UserID', auth()->id())
            ->pluck('BukuID')
            ->toArray();
        
        $bukus = Buku::with('kategoris')
            ->whereIn('BukuID', $koleksiBukuIds)
            ->paginate(12);
            
        return view('dashboard.koleksi-favorit', compact('bukus'));
    }

    /**
     * Koleksi Favorit (alias untuk library)
     */
    public function koleksiFavorit()
    {
        // Ambil hanya buku yang ada di koleksi pribadi user
        $koleksiBukuIds = KoleksiPribadi::where('UserID', auth()->id())
            ->pluck('BukuID')
            ->toArray();
        
        $bukus = Buku::with('kategoris')
            ->whereIn('BukuID', $koleksiBukuIds)
            ->paginate(12);
            
        return view('dashboard.koleksi-favorit', compact('bukus'));
    }

    /**
     * Katalog Buku - Semua Buku yang Tersedia
     */
    public function katalogBuku()
    {
        $bukus = Buku::with('kategoris')->paginate(12);
        
        // Ambil ID buku yang sudah ada di koleksi user
        $koleksiBukuIds = KoleksiPribadi::where('UserID', auth()->id())
            ->pluck('BukuID')
            ->toArray();
            
        return view('dashboard.katalog-buku', compact('bukus', 'koleksiBukuIds'));
    }

    /**
     * Riwayat Peminjaman User
     */
    public function riwayatPeminjaman()
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('UserID', auth()->id())
            ->latest()
            ->paginate(10);
            
        return view('dashboard.riwayat', compact('peminjaman'));
    }

    /**
     * Pinjam Buku - Ajukan Peminjaman
     */
    public function pinjamBuku(Request $request, $bukuId)
    {
        $buku = Buku::findOrFail($bukuId);
        
        // Cek apakah buku tersedia
        if (!$buku->isAvailable()) {
            return back()->with('error', 'Buku sedang dipinjam oleh orang lain');
        }
        
        // Cek apakah user sudah meminjam buku ini dan belum dikembalikan
        $sudahPinjam = Peminjaman::where('UserID', auth()->id())
            ->where('BukuID', $bukuId)
            ->whereIn('StatusPeminjaman', ['menunggu_konfirmasi', 'dipinjam', 'menunggu_pengembalian'])
            ->exists();
            
        if ($sudahPinjam) {
            return back()->with('error', 'Anda sudah meminjam buku ini atau sedang menunggu konfirmasi');
        }
        
        // Buat peminjaman baru dengan status menunggu konfirmasi
        $peminjaman = Peminjaman::create([
            'UserID' => auth()->id(),
            'BukuID' => $bukuId,
            'TanggalPeminjaman' => now(),
            'StatusPeminjaman' => 'menunggu_konfirmasi',
        ]);
        
        return redirect()->route('user.peminjaman.bukti', $peminjaman->PeminjamanID)
            ->with('success', 'Pengajuan peminjaman berhasil! Silakan cetak bukti peminjaman dan tunggu konfirmasi dari admin/petugas.');
    }

    /**
     * Tampilkan Bukti Peminjaman (Pop-up)
     */
    public function buktiPeminjaman($peminjamanId)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->where('UserID', auth()->id())
            ->findOrFail($peminjamanId);
        
        $dueDate = \Carbon\Carbon::parse($peminjaman->TanggalPeminjaman)->addDays(7);
        
        return view('dashboard.bukti-peminjaman', compact('peminjaman', 'dueDate'));
    }

    /**
     * Ajukan Pengembalian Buku
     */
    public function ajukanPengembalian($peminjamanId)
    {
        $peminjaman = Peminjaman::where('UserID', auth()->id())
            ->findOrFail($peminjamanId);
        
        if ($peminjaman->StatusPeminjaman !== 'dipinjam') {
            return back()->with('error', 'Buku tidak dalam status dipinjam');
        }
        
        $peminjaman->update([
            'StatusPeminjaman' => 'menunggu_pengembalian',
            'TanggalPengajuanPengembalian' => now(),
        ]);
        
        return back()->with('success', 'Pengajuan pengembalian berhasil! Silakan tunggu konfirmasi dari admin/petugas.');
    }

    /**
     * Tambah ke Koleksi Pribadi
     */
    public function tambahKoleksi($bukuId)
    {
        $exists = KoleksiPribadi::where('UserID', auth()->id())
            ->where('BukuID', $bukuId)
            ->exists();
            
        if ($exists) {
            return back()->with('error', 'Buku sudah ada di koleksi Anda');
        }
        
        KoleksiPribadi::create([
            'UserID' => auth()->id(),
            'BukuID' => $bukuId,
        ]);
        
        return back()->with('success', 'Buku ditambahkan ke koleksi favorit!');
    }

    /**
     * Hapus dari Koleksi Pribadi
     */
    public function hapusKoleksi($bukuId)
    {
        KoleksiPribadi::where('UserID', auth()->id())
            ->where('BukuID', $bukuId)
            ->delete();
            
        return back()->with('success', 'Buku dihapus dari koleksi favorit');
    }

    /**
     * Tambah atau Edit Ulasan per Peminjaman
     */
    public function tambahUlasan(Request $request, $peminjamanId)
    {
        $request->validate([
            'ulasan' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);
        
        $peminjaman = Peminjaman::where('UserID', auth()->id())
            ->where('PeminjamanID', $peminjamanId)
            ->where('StatusPeminjaman', 'dikembalikan')
            ->firstOrFail();
        
        // Cek apakah sudah ada ulasan untuk peminjaman ini
        $existingUlasan = UlasanBuku::where('PeminjamanID', $peminjamanId)->first();
        
        if ($existingUlasan) {
            // Update ulasan yang sudah ada
            $existingUlasan->update([
                'Ulasan' => $request->ulasan,
                'Rating' => $request->rating,
            ]);
            
            return back()->with('success', 'Ulasan berhasil diperbarui!');
        } else {
            // Buat ulasan baru
            UlasanBuku::create([
                'UserID' => auth()->id(),
                'BukuID' => $peminjaman->BukuID,
                'PeminjamanID' => $peminjamanId,
                'Ulasan' => $request->ulasan,
                'Rating' => $request->rating,
            ]);
            
            return back()->with('success', 'Ulasan berhasil ditambahkan!');
        }
    }

    /**
     * Hapus Ulasan
     */
    public function hapusUlasan($peminjamanId)
    {
        $ulasan = UlasanBuku::where('PeminjamanID', $peminjamanId)
            ->where('UserID', auth()->id())
            ->firstOrFail();
        
        $ulasan->delete();
        
        return back()->with('success', 'Ulasan berhasil dihapus!');
    }

    /**
     * Cetak Bukti Peminjaman
     */
    public function cetakBuktiPeminjaman($peminjamanId)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->where('UserID', auth()->id())
            ->findOrFail($peminjamanId);
        
        $dueDate = \Carbon\Carbon::parse($peminjaman->TanggalPeminjaman)->addDays(7);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.bukti-peminjaman', compact('peminjaman', 'dueDate'));
        
        return $pdf->download('bukti-peminjaman-' . $peminjamanId . '.pdf');
    }
}
