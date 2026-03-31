<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\KategoriBuku;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    /**
     * Dashboard Petugas
     */
    public function dashboard()
    {
        // Statistik buku
        $totalBuku = Buku::count();
        
        $bukuDipinjam = Peminjaman::where('StatusPeminjaman', 'dipinjam')->count();
        
        $bukuTersedia = $totalBuku - $bukuDipinjam;
        
        $bukuTerlambat = Peminjaman::where('StatusPeminjaman', 'dipinjam')
            ->whereRaw('DATE_ADD(TanggalPeminjaman, INTERVAL 7 DAY) < NOW()')
            ->count();
        
        // Peminjaman terbaru
        $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(5)
            ->get();
        
        return view('petugas.dashboard', compact(
            'totalBuku',
            'bukuTersedia',
            'bukuDipinjam',
            'bukuTerlambat',
            'peminjamanTerbaru'
        ));
    }

    /**
     * Kelola Peminjaman
     */
    public function peminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->paginate(15);
            
        return view('petugas.peminjaman', compact('peminjaman'));
    }

    /**
     * Kelola Katalog Buku
     */
    public function katalogBuku()
    {
        $bukus = Buku::with('kategoris')->paginate(12);
        return view('petugas.katalog-buku', compact('bukus'));
    }

    /**
     * Laporan Petugas
     */
    public function laporan()
    {
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $sedangDipinjam = Peminjaman::where('StatusPeminjaman', 'dipinjam')->count();
        $totalAnggota = User::where('role', 'user')->count();
        
        $bukuTerpopuler = Peminjaman::select('BukuID', DB::raw('COUNT(*) as total'))
            ->with('buku')
            ->groupBy('BukuID')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();
        
        $kategoriTerpopuler = KategoriBuku::withCount('bukus as total_buku')
            ->orderBy('total_buku', 'desc')
            ->take(5)
            ->get();
        
        $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(10)
            ->get();
        
        $anggotaTeraktif = Peminjaman::select('UserID', DB::raw('COUNT(*) as total'))
            ->with('user')
            ->groupBy('UserID')
            ->orderBy('total', 'desc')
            ->take(3)
            ->get();
        
        return view('petugas.laporan', compact(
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

    /**
     * Proses Pengembalian Buku
     */
    public function kembalikanBuku($peminjamanId)
    {
        $peminjaman = Peminjaman::findOrFail($peminjamanId);
        
        if ($peminjaman->StatusPeminjaman === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan sebelumnya');
        }
        
        $peminjaman->update([
            'StatusPeminjaman' => 'dikembalikan',
            'TanggalPengembalian' => now(),
        ]);
        
        return back()->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Setujui Peminjaman
     */
    public function setujuiPeminjaman($peminjamanId)
    {
        $peminjaman = Peminjaman::findOrFail($peminjamanId);
        
        if ($peminjaman->StatusPeminjaman !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Peminjaman tidak dalam status menunggu konfirmasi');
        }
        
        $peminjaman->update([
            'StatusPeminjaman' => 'dipinjam',
        ]);
        
        return back()->with('success', 'Peminjaman berhasil disetujui!');
    }

    /**
     * Tolak Peminjaman
     */
    public function tolakPeminjaman($peminjamanId)
    {
        $peminjaman = Peminjaman::findOrFail($peminjamanId);
        
        if ($peminjaman->StatusPeminjaman !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Peminjaman tidak dalam status menunggu konfirmasi');
        }
        
        $peminjaman->update([
            'StatusPeminjaman' => 'ditolak',
        ]);
        
        return back()->with('success', 'Peminjaman berhasil ditolak!');
    }

    /**
     * Setujui Pengembalian
     */
    public function setujuiPengembalian($peminjamanId)
    {
        $peminjaman = Peminjaman::findOrFail($peminjamanId);
        
        if ($peminjaman->StatusPeminjaman !== 'menunggu_pengembalian') {
            return back()->with('error', 'Pengembalian tidak dalam status menunggu konfirmasi');
        }
        
        $peminjaman->update([
            'StatusPeminjaman' => 'dikembalikan',
            'TanggalPengembalian' => now(),
        ]);
        
        return back()->with('success', 'Pengembalian berhasil disetujui!');
    }

    /**
     * Tolak Pengembalian
     */
    public function tolakPengembalian($peminjamanId)
    {
        $peminjaman = Peminjaman::findOrFail($peminjamanId);
        
        if ($peminjaman->StatusPeminjaman !== 'menunggu_pengembalian') {
            return back()->with('error', 'Pengembalian tidak dalam status menunggu konfirmasi');
        }
        
        $peminjaman->update([
            'StatusPeminjaman' => 'dipinjam',
            'TanggalPengajuanPengembalian' => null,
        ]);
        
        return back()->with('success', 'Pengembalian ditolak! User harus mengajukan kembali.');
    }

    /**
     * Form Tambah Buku
     */
    public function createBuku()
    {
        $kategoris = KategoriBuku::all();
        return view('petugas.buku-create', compact('kategoris'));
    }

    /**
     * Simpan Buku Baru
     */
    public function storeBuku(Request $request)
    {
        $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Penerbit' => 'required|string|max:255',
            'TahunTerbit' => 'required|integer|min:1900|max:' . date('Y'),
            'kategoris' => 'array',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
        ];

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('covers', $imageName, 'public');
            $data['cover_image'] = $imagePath;
        }

        $buku = Buku::create($data);

        if ($request->has('kategoris')) {
            $buku->kategoris()->attach($request->kategoris);
        }

        return redirect()->route('petugas.katalog.buku')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Form Edit Buku
     */
    public function editBuku($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategoris = KategoriBuku::all();
        return view('petugas.buku-edit', compact('buku', 'kategoris'));
    }

    /**
     * Update Buku
     */
    public function updateBuku(Request $request, $id)
    {
        $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Penerbit' => 'required|string|max:255',
            'TahunTerbit' => 'required|integer|min:1900|max:' . date('Y'),
            'kategoris' => 'array',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $buku = Buku::findOrFail($id);
        
        $data = [
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
        ];

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($buku->cover_image && \Storage::disk('public')->exists($buku->cover_image)) {
                \Storage::disk('public')->delete($buku->cover_image);
            }
            
            $image = $request->file('cover_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('covers', $imageName, 'public');
            $data['cover_image'] = $imagePath;
        }

        $buku->update($data);

        if ($request->has('kategoris')) {
            $buku->kategoris()->sync($request->kategoris);
        } else {
            $buku->kategoris()->detach();
        }

        return redirect()->route('petugas.katalog.buku')->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Hapus Buku
     */
    public function deleteBuku($id)
    {
        $buku = Buku::findOrFail($id);
        
        $sedangDipinjam = Peminjaman::where('BukuID', $id)
            ->where('StatusPeminjaman', 'dipinjam')
            ->exists();
            
        if ($sedangDipinjam) {
            return back()->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam');
        }

        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Export Laporan PDF
     */
    public function exportLaporanPDF()
    {
    $totalBuku = Buku::count();
    $totalPeminjaman = Peminjaman::count();
    $sedangDipinjam = Peminjaman::where('StatusPeminjaman', 'dipinjam')->count();
    $totalAnggota = User::where('role', 'user')->count();

    $bukuTerpopuler = Peminjaman::select('BukuID', DB::raw('COUNT(*) as total'))
        ->with('buku')
        ->groupBy('BukuID')
        ->orderBy('total', 'desc')
        ->take(5)
        ->get();

    $kategoriTerpopuler = KategoriBuku::withCount('bukus as total_buku')
        ->orderBy('total_buku', 'desc')
        ->take(5)
        ->get();

    $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
        ->latest()
        ->take(10)
        ->get();

    $anggotaTeraktif = Peminjaman::select('UserID', DB::raw('COUNT(*) as total'))
        ->with('user')
        ->groupBy('UserID')
        ->orderBy('total', 'desc')
        ->take(3)
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan', compact(
        'totalBuku',
        'totalPeminjaman',
        'sedangDipinjam',
        'totalAnggota',
        'bukuTerpopuler',
        'kategoriTerpopuler',
        'peminjamanTerbaru',
        'anggotaTeraktif'
    ));

    return $pdf->download('laporan-perpustakaan-' . date('Y-m-d') . '.pdf');
}

/**
 * Export Laporan Buku PDF
 */
public function exportLaporanBukuPDF()
{
    $bukuTerpopuler = Peminjaman::select('BukuID', DB::raw('COUNT(*) as total'))
        ->with('buku')
        ->groupBy('BukuID')
        ->orderBy('total', 'desc')
        ->take(10)
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan-buku', compact('bukuTerpopuler'));
    return $pdf->download('laporan-buku-terpopuler-' . date('Y-m-d') . '.pdf');
}

/**
 * Export Laporan Kategori PDF
 */
public function exportLaporanKategoriPDF()
{
    $kategoriTerpopuler = KategoriBuku::withCount('bukus as total_buku')
        ->orderBy('total_buku', 'desc')
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan-kategori', compact('kategoriTerpopuler'));
    return $pdf->download('laporan-kategori-' . date('Y-m-d') . '.pdf');
}

/**
 * Export Laporan Peminjaman PDF
 */
public function exportLaporanPeminjamanPDF()
{
    $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
        ->latest()
        ->take(50)
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan-peminjaman', compact('peminjamanTerbaru'));
    return $pdf->download('laporan-peminjaman-' . date('Y-m-d') . '.pdf');
}

/**
 * Export Laporan Anggota PDF
 */
public function exportLaporanAnggotaPDF()
{
    $anggotaTeraktif = Peminjaman::select('UserID', DB::raw('COUNT(*) as total'))
        ->with('user')
        ->groupBy('UserID')
        ->orderBy('total', 'desc')
        ->take(20)
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan-anggota', compact('anggotaTeraktif'));
    return $pdf->download('laporan-anggota-teraktif-' . date('Y-m-d') . '.pdf');
}

/**
 * Kelola Kategori (Opsional)
 */
public function kelolaKategori()
{
    $kategoris = KategoriBuku::withCount('bukus')->get();
    return view('petugas.kelola-kategori', compact('kategoris'));
}

/**
 * Simpan Kategori Baru
 */
public function storeKategori(Request $request)
{
    $request->validate([
        'NamaKategori' => 'required|string|max:255|unique:kategoribuku,NamaKategori',
    ]);

    KategoriBuku::create([
        'NamaKategori' => $request->NamaKategori,
    ]);

    return back()->with('success', 'Kategori berhasil ditambahkan!');
}

/**
 * Update Kategori
 */
public function updateKategori(Request $request, $id)
{
    $request->validate([
        'NamaKategori' => 'required|string|max:255|unique:kategoribuku,NamaKategori,' . $id . ',KategoriID',
    ]);

    $kategori = KategoriBuku::findOrFail($id);
    $kategori->update([
        'NamaKategori' => $request->NamaKategori,
    ]);

    return back()->with('success', 'Kategori berhasil diupdate!');
}

/**
 * Hapus Kategori
 */
public function deleteKategori($id)
{
    $kategori = KategoriBuku::findOrFail($id);

    if ($kategori->bukus()->count() > 0) {
        return back()->with('error', 'Tidak dapat menghapus kategori yang masih digunakan oleh buku');
    }

    $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    /**
     * Lihat Semua Ulasan
     */
    public function lihatUlasan()
    {
        $ulasan = \App\Models\UlasanBuku::with(['user', 'buku', 'peminjaman'])
            ->latest()
            ->paginate(20);
        
        // Hitung rating rata-rata dari semua ulasan (bukan hanya yang di halaman ini)
        $ratingRataRata = \App\Models\UlasanBuku::avg('Rating');
        $totalUlasan = \App\Models\UlasanBuku::count();
        $ulasanBulanIni = \App\Models\UlasanBuku::where('created_at', '>=', now()->startOfMonth())->count();
        
        return view('petugas.ulasan', compact('ulasan', 'ratingRataRata', 'totalUlasan', 'ulasanBulanIni'));
    }

    /**
     * Hapus Ulasan
     */
    public function hapusUlasan($id)
    {
        $ulasan = \App\Models\UlasanBuku::findOrFail($id);
        $ulasan->delete();
        
        return back()->with('success', 'Ulasan berhasil dihapus!');
    }
}
