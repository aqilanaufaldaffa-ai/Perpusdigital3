<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\KategoriBuku;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalAdmin = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact('totalUsers', 'totalPetugas', 'totalAdmin'));
    }

    /**
     * Manajemen Anggota
     */
    public function manajemenAnggota()
    {
        $users = User::all();
        return view('admin.manajemen-anggota', compact('users'));
    }

    /**
     * Katalog Buku Admin
     */
    public function katalogBuku()
    {
        $bukus = Buku::with('kategoris')->paginate(12);
        return view('admin.katalog-buku', compact('bukus'));
    }

    /**
     * Peminjaman Admin
     */
    public function peminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->paginate(15);
            
        return view('admin.peminjaman', compact('peminjaman'));
    }

    /**
     * Laporan Admin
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
        
        return view('admin.laporan', compact(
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
     * Update role user
     */
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,petugas,admin',
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Role berhasil diupdate');
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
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
        return view('admin.buku-create', compact('kategoris'));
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
            'stok' => 'required|integer|min:1',
            'kategoris' => 'array',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'stok' => $request->stok,
        ];

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('covers', $imageName, 'public');
            $data['cover_image'] = $imagePath;
        }

        $buku = Buku::create($data);

        // Attach kategoris
        if ($request->has('kategoris')) {
            $buku->kategoris()->attach($request->kategoris);
        }

        return redirect()->route('admin.katalog.buku')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Form Edit Buku
     */
    public function editBuku($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategoris = KategoriBuku::all();
        return view('admin.buku-edit', compact('buku', 'kategoris'));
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
            'stok' => 'required|integer|min:1',
            'kategoris' => 'array',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $buku = Buku::findOrFail($id);
        
        $data = [
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Penerbit' => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'stok' => $request->stok,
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

        // Sync kategoris
        if ($request->has('kategoris')) {
            $buku->kategoris()->sync($request->kategoris);
        } else {
            $buku->kategoris()->detach();
        }

        return redirect()->route('admin.katalog.buku')->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Hapus Buku
     */
    public function deleteBuku($id)
    {
        $buku = Buku::findOrFail($id);
        
        // Cek apakah buku sedang dipinjam atau menunggu pengembalian
        $sedangDipinjam = Peminjaman::where('BukuID', $id)
            ->whereIn('StatusPeminjaman', ['dipinjam', 'menunggu_pengembalian', 'menunggu_konfirmasi'])
            ->exists();
            
        if ($sedangDipinjam) {
            return redirect()->route('admin.katalog.buku')->with('error', 'Tidak dapat menghapus buku yang sedang dalam proses peminjaman.');
        }

        // Delete cover image if exists
        if ($buku->cover_image && \Storage::disk('public')->exists($buku->cover_image)) {
            \Storage::disk('public')->delete($buku->cover_image);
        }

        $buku->delete();

        return redirect()->route('admin.katalog.buku')->with('success', 'Buku "' . $buku->Judul . '" berhasil dihapus!');
    }

    /**
     * Kelola Kategori
     */
    public function kelolaKategori()
    {
        $kategoris = KategoriBuku::withCount('bukus')->get();
        return view('admin.kelola-kategori', compact('kategoris'));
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
        
        // Cek apakah kategori masih digunakan
        if ($kategori->bukus()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kategori yang masih digunakan oleh buku');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    /**
     * Kelola Petugas
     */
    public function kelolaPetugas()
    {
        $petugas = User::where('role', 'petugas')->get();
        return view('admin.kelola-petugas', compact('petugas'));
    }

    /**
     * Form Tambah Petugas
     */
    public function createPetugas()
    {
        return view('admin.petugas-create');
    }

    /**
     * Simpan Petugas Baru
     */
    public function storePetugas(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'petugas',
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil ditambahkan!');
    }

    /**
     * Form Edit Petugas
     */
    public function editPetugas($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        return view('admin.petugas-edit', compact('petugas'));
    }

    /**
     * Update Petugas
     */
    public function updatePetugas(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $petugas = User::where('role', 'petugas')->findOrFail($id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $petugas->update($data);

        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil diupdate!');
    }

    /**
     * Hapus Petugas
     */
    public function deletePetugas($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);

        if ($petugas->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri');
        }

        $petugas->delete();

        return back()->with('success', 'Petugas berhasil dihapus!');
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
        
        return view('admin.ulasan', compact('ulasan', 'ratingRataRata', 'totalUlasan', 'ulasanBulanIni'));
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

    /**
     * Inbox Pesan Kontak
     */
    public function inboxPesan()
    {
        $pesans = \App\Models\PesanKontak::latest()->paginate(15);
        $belumDibaca = \App\Models\PesanKontak::where('sudah_dibaca', false)->count();
        return view('admin.inbox-pesan', compact('pesans', 'belumDibaca'));
    }

    /**
     * Tandai Pesan Sudah Dibaca
     */
    public function bacaPesan($id)
    {
        $pesan = \App\Models\PesanKontak::findOrFail($id);
        $pesan->update(['sudah_dibaca' => true]);
        return back();
    }

    /**
     * Hapus Pesan
     */
    public function hapusPesan($id)
    {
        \App\Models\PesanKontak::findOrFail($id)->delete();
        return back()->with('success', 'Pesan berhasil dihapus!');
    }
}

