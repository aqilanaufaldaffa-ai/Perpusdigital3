<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoleksiPribadi extends Model
{
    use HasFactory;

    protected $table = 'koleksipribadi';
    protected $primaryKey = 'KoleksiID';

    protected $fillable = [
        'UserID',
        'BukuID',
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
}
