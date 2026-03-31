<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;

// Public Routes
Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact/kirim', [ContactController::class, 'kirim'])->name('contact.kirim');

// Auth Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

// Logout Route (Authenticated Only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/manajemen-anggota', [AdminController::class, 'manajemenAnggota'])->name('manajemen.anggota');
    Route::get('/katalog-buku', [AdminController::class, 'katalogBuku'])->name('katalog.buku');
    Route::get('/peminjaman', [AdminController::class, 'peminjaman'])->name('peminjaman');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::put('/user/{id}/role', [AdminController::class, 'updateRole'])->name('user.update.role');
    Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('user.delete');
    
    // Fitur Pengembalian Buku
    Route::put('/kembalikan/{peminjamanId}', [AdminController::class, 'kembalikanBuku'])->name('kembalikan.buku');
    
    // Fitur Konfirmasi Peminjaman
    Route::put('/peminjaman/{peminjamanId}/setujui', [AdminController::class, 'setujuiPeminjaman'])->name('peminjaman.setujui');
    Route::put('/peminjaman/{peminjamanId}/tolak', [AdminController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');
    
    // Fitur Konfirmasi Pengembalian
    Route::put('/pengembalian/{peminjamanId}/setujui', [AdminController::class, 'setujuiPengembalian'])->name('pengembalian.setujui');
    Route::put('/pengembalian/{peminjamanId}/tolak', [AdminController::class, 'tolakPengembalian'])->name('pengembalian.tolak');
    
    // CRUD Buku
    Route::get('/buku/create', [AdminController::class, 'createBuku'])->name('buku.create');
    Route::post('/buku/store', [AdminController::class, 'storeBuku'])->name('buku.store');
    Route::get('/buku/{id}/edit', [AdminController::class, 'editBuku'])->name('buku.edit');
    Route::put('/buku/{id}/update', [AdminController::class, 'updateBuku'])->name('buku.update');
    Route::delete('/buku/{id}/delete', [AdminController::class, 'deleteBuku'])->name('buku.delete');
    
    // CRUD Kategori
    Route::get('/kategori', [AdminController::class, 'kelolaKategori'])->name('kategori');
    Route::post('/kategori/store', [AdminController::class, 'storeKategori'])->name('kategori.store');
    Route::put('/kategori/{id}/update', [AdminController::class, 'updateKategori'])->name('kategori.update');
    Route::delete('/kategori/{id}/delete', [AdminController::class, 'deleteKategori'])->name('kategori.delete');
    
    // CRUD Petugas
    Route::get('/petugas', [AdminController::class, 'kelolaPetugas'])->name('petugas');
    Route::get('/petugas/create', [AdminController::class, 'createPetugas'])->name('petugas.create');
    Route::post('/petugas/store', [AdminController::class, 'storePetugas'])->name('petugas.store');
    Route::get('/petugas/{id}/edit', [AdminController::class, 'editPetugas'])->name('petugas.edit');
    Route::put('/petugas/{id}/update', [AdminController::class, 'updatePetugas'])->name('petugas.update');
    Route::delete('/petugas/{id}/delete', [AdminController::class, 'deletePetugas'])->name('petugas.delete');
    
    // Export PDF
    Route::get('/laporan/export-pdf', [AdminController::class, 'exportLaporanPDF'])->name('laporan.pdf');
    Route::get('/laporan/export-pdf-buku', [AdminController::class, 'exportLaporanBukuPDF'])->name('laporan.pdf.buku');
    Route::get('/laporan/export-pdf-kategori', [AdminController::class, 'exportLaporanKategoriPDF'])->name('laporan.pdf.kategori');
    Route::get('/laporan/export-pdf-peminjaman', [AdminController::class, 'exportLaporanPeminjamanPDF'])->name('laporan.pdf.peminjaman');
    Route::get('/laporan/export-pdf-anggota', [AdminController::class, 'exportLaporanAnggotaPDF'])->name('laporan.pdf.anggota');
    
    // Ulasan
    Route::get('/ulasan', [AdminController::class, 'lihatUlasan'])->name('ulasan');
    Route::delete('/ulasan/{id}', [AdminController::class, 'hapusUlasan'])->name('ulasan.hapus');

    // Inbox Pesan Kontak
    Route::get('/inbox', [AdminController::class, 'inboxPesan'])->name('inbox');
    Route::patch('/inbox/{id}/baca', [AdminController::class, 'bacaPesan'])->name('inbox.baca');
    Route::delete('/inbox/{id}', [AdminController::class, 'hapusPesan'])->name('inbox.hapus');
});

// Petugas Routes
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('/peminjaman', [PetugasController::class, 'peminjaman'])->name('peminjaman');
    Route::get('/katalog-buku', [PetugasController::class, 'katalogBuku'])->name('katalog.buku');
    Route::get('/laporan', [PetugasController::class, 'laporan'])->name('laporan');
    
    // Fitur Pengembalian Buku
    Route::put('/kembalikan/{peminjamanId}', [PetugasController::class, 'kembalikanBuku'])->name('kembalikan.buku');
    
    // Fitur Konfirmasi Peminjaman
    Route::put('/peminjaman/{peminjamanId}/setujui', [PetugasController::class, 'setujuiPeminjaman'])->name('peminjaman.setujui');
    Route::put('/peminjaman/{peminjamanId}/tolak', [PetugasController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');
    
    // Fitur Konfirmasi Pengembalian
    Route::put('/pengembalian/{peminjamanId}/setujui', [PetugasController::class, 'setujuiPengembalian'])->name('pengembalian.setujui');
    Route::put('/pengembalian/{peminjamanId}/tolak', [PetugasController::class, 'tolakPengembalian'])->name('pengembalian.tolak');
    
    // CRUD Buku
    Route::get('/buku/create', [PetugasController::class, 'createBuku'])->name('buku.create');
    Route::post('/buku/store', [PetugasController::class, 'storeBuku'])->name('buku.store');
    Route::get('/buku/{id}/edit', [PetugasController::class, 'editBuku'])->name('buku.edit');
    Route::put('/buku/{id}/update', [PetugasController::class, 'updateBuku'])->name('buku.update');
    Route::delete('/buku/{id}/delete', [PetugasController::class, 'deleteBuku'])->name('buku.delete');
    
    // CRUD Kategori (Opsional)
    Route::get('/kategori', [PetugasController::class, 'kelolaKategori'])->name('kategori');
    Route::post('/kategori/store', [PetugasController::class, 'storeKategori'])->name('kategori.store');
    Route::put('/kategori/{id}/update', [PetugasController::class, 'updateKategori'])->name('kategori.update');
    Route::delete('/kategori/{id}/delete', [PetugasController::class, 'deleteKategori'])->name('kategori.delete');
    
    // Export PDF
    Route::get('/laporan/export-pdf', [PetugasController::class, 'exportLaporanPDF'])->name('laporan.pdf');
    Route::get('/laporan/export-pdf-buku', [PetugasController::class, 'exportLaporanBukuPDF'])->name('laporan.pdf.buku');
    Route::get('/laporan/export-pdf-kategori', [PetugasController::class, 'exportLaporanKategoriPDF'])->name('laporan.pdf.kategori');
    Route::get('/laporan/export-pdf-peminjaman', [PetugasController::class, 'exportLaporanPeminjamanPDF'])->name('laporan.pdf.peminjaman');
    Route::get('/laporan/export-pdf-anggota', [PetugasController::class, 'exportLaporanAnggotaPDF'])->name('laporan.pdf.anggota');
    
    // Ulasan
    Route::get('/ulasan', [PetugasController::class, 'lihatUlasan'])->name('ulasan');
    Route::delete('/ulasan/{id}', [PetugasController::class, 'hapusUlasan'])->name('ulasan.hapus');
});

// User Routes
Route::middleware(['auth', 'role:user,petugas,admin'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/library', [UserController::class, 'library'])->name('library');
    Route::get('/koleksi-favorit', [UserController::class, 'koleksiFavorit'])->name('koleksi.favorit');
    Route::get('/katalog-buku', [UserController::class, 'katalogBuku'])->name('katalog.buku');
    Route::get('/riwayat-peminjaman', [UserController::class, 'riwayatPeminjaman'])->name('riwayat');
    
    // Fitur Peminjaman
    Route::post('/pinjam/{bukuId}', [UserController::class, 'pinjamBuku'])->name('pinjam.buku');
    Route::get('/peminjaman/{id}/bukti', [UserController::class, 'buktiPeminjaman'])->name('peminjaman.bukti');
    
    // Fitur Pengembalian
    Route::post('/pengembalian/ajukan/{peminjamanId}', [UserController::class, 'ajukanPengembalian'])->name('pengembalian.ajukan');
    
    // Fitur Koleksi Pribadi
    Route::post('/koleksi/tambah/{bukuId}', [UserController::class, 'tambahKoleksi'])->name('koleksi.tambah');
    Route::delete('/koleksi/hapus/{bukuId}', [UserController::class, 'hapusKoleksi'])->name('koleksi.hapus');
    
    // Fitur Ulasan
    Route::post('/ulasan/{peminjamanId}', [UserController::class, 'tambahUlasan'])->name('ulasan.tambah');
    Route::delete('/ulasan/{peminjamanId}', [UserController::class, 'hapusUlasan'])->name('ulasan.hapus');
    
    // Cetak Bukti Peminjaman
    Route::get('/peminjaman/{id}/cetak', [UserController::class, 'cetakBuktiPeminjaman'])->name('peminjaman.cetak');
});

// Backward compatibility routes
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (!$user) return redirect('/login');
    
    return match($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        'user' => redirect()->route('user.dashboard'),
        default => redirect('/'),
    };
})->name('dashboard.admin')->middleware('auth');

Route::get('/library', function () {
    $bukus = \App\Models\Buku::with('kategoris')->paginate(12);
    return view('library', compact('bukus'));
})->name('library');

Route::get('/katalogbuku', function () {
    $user = auth()->user();
    if (!$user) return redirect('/login');
    
    return match($user->role) {
        'admin' => redirect()->route('admin.katalog.buku'),
        'petugas' => redirect()->route('petugas.katalog.buku'),
        default => redirect('/'),
    };
})->name('katalogbuku')->middleware('auth');

Route::get('/peminjaman', function () {
    $user = auth()->user();
    if (!$user) return redirect('/login');
    
    return match($user->role) {
        'admin' => redirect()->route('admin.peminjaman'),
        'petugas' => redirect()->route('petugas.peminjaman'),
        default => redirect('/'),
    };
})->name('peminjaman')->middleware('auth');

Route::get('/ManajemenAnggota', [AdminController::class, 'manajemenAnggota'])->name('manajemenanggota')->middleware(['auth', 'role:admin']);

// Backward compatibility for laporan (redirect to role-specific route)
Route::get('/laporan', function () {
    $user = auth()->user();
    if (!$user) return redirect('/login');
    
    return match($user->role) {
        'admin' => redirect()->route('admin.laporan'),
        'petugas' => redirect()->route('petugas.laporan'),
        default => redirect('/'),
    };
})->name('laporan')->middleware('auth');

// Named routes for dashboard
Route::get('/dashboard/petugas', [PetugasController::class, 'dashboard'])->name('dashboard.petugas')->middleware(['auth', 'role:petugas']);
Route::get('/dashboard/user', [UserController::class, 'dashboard'])->name('dashboard.user')->middleware(['auth', 'role:user,petugas,admin']);
