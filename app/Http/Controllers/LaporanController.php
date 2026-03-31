<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\KategoriBuku;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Halaman Laporan
     */
    public function index()
    {
        // Statistik Overview
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $sedangDipinjam = Peminjaman::where('StatusPeminjaman', 'dipinjam')->count();
        $totalAnggota = User::where('role', 'user')->count();
        
        // Buku Terpopuler (paling banyak dipinjam)
        $bukuTerpopuler = Peminjaman::select('BukuID', DB::raw('COUNT(*) as total'))
            ->with('buku')
            ->groupBy('BukuID')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();
        
        // Kategori Terpopuler
        $kategoriTerpopuler = KategoriBuku::withCount('bukus as total_buku')
            ->orderBy('total_buku', 'desc')
            ->take(5)
            ->get();
        
        // Peminjaman Terbaru
        $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(10)
            ->get();
        
        // Anggota Teraktif (paling banyak meminjam)
        $anggotaTeraktif = Peminjaman::select('UserID', DB::raw('COUNT(*) as total'))
            ->with('user')
            ->groupBy('UserID')
            ->orderBy('total', 'desc')
            ->take(3)
            ->get();
        
        return view('laporan', compact(
            'totalBuku',
            'totalPeminjaman',
            'sedangDipinjam',
            'totalAnggota',
            'bukuTerpopuler',
            'kategoriTerpopuler',
            'peminjamanTerbaru',
            'anggotaTeraktif'
        ));
    }
}
