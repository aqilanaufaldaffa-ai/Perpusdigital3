<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\KategoriBuku;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat Kategori
        $fiksi = KategoriBuku::create(['NamaKategori' => 'Fiksi']);
        $nonFiksi = KategoriBuku::create(['NamaKategori' => 'Non-Fiksi']);
        $sejarah = KategoriBuku::create(['NamaKategori' => 'Sejarah']);
        $teknologi = KategoriBuku::create(['NamaKategori' => 'Teknologi']);
        $bisnis = KategoriBuku::create(['NamaKategori' => 'Bisnis']);

        // Buat Buku
        $buku1 = Buku::create([
            'Judul' => 'Laskar Pelangi',
            'Penulis' => 'Andrea Hirata',
            'Penerbit' => 'Bentang Pustaka',
            'TahunTerbit' => 2005,
            'stok' => 3,
        ]);
        $buku1->kategoris()->attach($fiksi->KategoriID);

        $buku2 = Buku::create([
            'Judul' => 'Bumi Manusia',
            'Penulis' => 'Pramoedya Ananta Toer',
            'Penerbit' => 'Hasta Mitra',
            'TahunTerbit' => 1980,
            'cover_image' => 'covers/1773198677_bumi-manusia.jpg',
            'stok' => 5,
        ]);
        $buku2->kategoris()->attach([$fiksi->KategoriID, $sejarah->KategoriID]);

        $buku3 = Buku::create([
            'Judul' => 'Atomic Habits',
            'Penulis' => 'James Clear',
            'Penerbit' => 'Avery',
            'TahunTerbit' => 2018,
            'cover_image' => 'covers/1773200236_Atomic Habits.jpg',
            'stok' => 4,
        ]);
        $buku3->kategoris()->attach($nonFiksi->KategoriID);

        $buku4 = Buku::create([
            'Judul' => 'Sapiens',
            'Penulis' => 'Yuval Noah Harari',
            'Penerbit' => 'Harper',
            'TahunTerbit' => 2011,
            'cover_image' => 'covers/1773200279_Sapiens_ A Brief History of Humankind.jpg',
            'stok' => 2,
        ]);
        $buku4->kategoris()->attach([$nonFiksi->KategoriID, $sejarah->KategoriID]);

        $buku5 = Buku::create([
            'Judul' => 'Clean Code',
            'Penulis' => 'Robert C. Martin',
            'Penerbit' => 'Prentice Hall',
            'TahunTerbit' => 2008,
            'stok' => 3,
        ]);
        $buku5->kategoris()->attach($teknologi->KategoriID);

        $buku6 = Buku::create([
            'Judul' => 'Rich Dad Poor Dad',
            'Penulis' => 'Robert Kiyosaki',
            'Penerbit' => 'Warner Books',
            'TahunTerbit' => 1997,
            'stok' => 6,
        ]);
        $buku6->kategoris()->attach($bisnis->KategoriID);

        $buku7 = Buku::create([
            'Judul' => 'Filosofi Teras',
            'Penulis' => 'Henry Manampiring',
            'Penerbit' => 'Kompas',
            'TahunTerbit' => 2018,
            'stok' => 4,
        ]);
        $buku7->kategoris()->attach($nonFiksi->KategoriID);

        $buku8 = Buku::create([
            'Judul' => 'The Alchemist',
            'Penulis' => 'Paulo Coelho',
            'Penerbit' => 'HarperCollins',
            'TahunTerbit' => 1988,
            'stok' => 2,
        ]);
        $buku8->kategoris()->attach($fiksi->KategoriID);

        $buku9 = Buku::create([
            'Judul' => 'Sejarah Dunia yang Disembunyikan',
            'Penulis' => 'Jonathan Black',
            'Penerbit' => 'Alvabet',
            'TahunTerbit' => 2007,
            'stok' => 3,
        ]);
        $buku9->kategoris()->attach($sejarah->KategoriID);

        $buku10 = Buku::create([
            'Judul' => 'The Lean Startup',
            'Penulis' => 'Eric Ries',
            'Penerbit' => 'Crown Business',
            'TahunTerbit' => 2011,
            'stok' => 5,
        ]);
        $buku10->kategoris()->attach($bisnis->KategoriID);
    }
}
