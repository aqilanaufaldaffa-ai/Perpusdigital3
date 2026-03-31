<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'BukuID';

    protected $fillable = [
        'Judul',
        'Penulis',
        'Penerbit',
        'TahunTerbit',
        'cover_image',
        'stok',
    ];

    // Relasi many-to-many dengan KategoriBuku
    public function kategoris()
    {
        return $this->belongsToMany(KategoriBuku::class, 'kategoribuku_relasi', 'BukuID', 'KategoriID');
    }

    // Relasi dengan Peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'BukuID');
    }

    // Relasi dengan KoleksiPribadi
    public function koleksiPribadi()
    {
        return $this->hasMany(KoleksiPribadi::class, 'BukuID');
    }

    // Relasi dengan UlasanBuku
    public function ulasan()
    {
        return $this->hasMany(UlasanBuku::class, 'BukuID');
    }

    // Check if book is available
    public function isAvailable()
    {
        // Hitung jumlah buku yang sedang dipinjam
        $dipinjam = $this->peminjaman()
            ->whereIn('StatusPeminjaman', ['dipinjam', 'menunggu_pengembalian'])
            ->count();
        
        // Buku tersedia jika stok lebih besar dari jumlah yang dipinjam
        return $this->stok > $dipinjam;
    }
    
    // Get available stock
    public function stokTersedia()
    {
        $dipinjam = $this->peminjaman()
            ->whereIn('StatusPeminjaman', ['dipinjam', 'menunggu_pengembalian'])
            ->count();
        
        return max(0, $this->stok - $dipinjam);
    }

    // Get average rating
    public function averageRating()
    {
        return $this->ulasan()->avg('Rating') ?? 0;
    }
}
