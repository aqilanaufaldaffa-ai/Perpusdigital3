<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'PeminjamanID';

    protected $fillable = [
        'UserID',
        'BukuID',
        'TanggalPeminjaman',
        'TanggalPengembalian',
        'TanggalPengajuanPengembalian',
        'StatusPeminjaman',
    ];

    protected $casts = [
        'TanggalPeminjaman' => 'date',
        'TanggalPengembalian' => 'date',
        'TanggalPengajuanPengembalian' => 'date',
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

    // Relasi dengan Ulasan
    public function ulasan()
    {
        return $this->hasOne(UlasanBuku::class, 'PeminjamanID');
    }

    // Check if overdue
    public function isOverdue()
    {
        if ($this->StatusPeminjaman === 'dikembalikan') {
            return false;
        }

        $dueDate = $this->TanggalPeminjaman->addDays(7); // 7 hari masa pinjam
        return now()->gt($dueDate);
    }

    // Get days remaining
    public function daysRemaining()
    {
        if ($this->StatusPeminjaman === 'dikembalikan') {
            return 0;
        }

        $dueDate = $this->TanggalPeminjaman->addDays(7);
        return now()->diffInDays($dueDate, false);
    }
}
