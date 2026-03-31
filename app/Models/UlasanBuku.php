<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UlasanBuku extends Model
{
    use HasFactory;

    protected $table = 'ulasanbuku';
    protected $primaryKey = 'UlasanID';

    protected $fillable = [
        'UserID',
        'BukuID',
        'PeminjamanID',
        'Ulasan',
        'Rating',
    ];

    // Relasi dengan User
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    // Relasi dengan Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'BukuID');
    }

    // Relasi dengan Peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'PeminjamanID');
    }
}
