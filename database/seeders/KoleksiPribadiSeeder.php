<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KoleksiPribadi;
use App\Models\User;
use App\Models\Buku;

class KoleksiPribadiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil user dengan role 'user'
        $user = User::where('role', 'user')->first();
        
        if ($user) {
            // Ambil beberapa buku untuk ditambahkan ke koleksi favorit
            $bukus = Buku::take(5)->get();
            
            foreach ($bukus as $buku) {
                KoleksiPribadi::updateOrCreate([
                    'UserID' => $user->id,
                    'BukuID' => $buku->BukuID,
                ]);
            }
        }
    }
}
