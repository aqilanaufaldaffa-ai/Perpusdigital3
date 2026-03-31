@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Halaman utama admin')

@section('content')

<!-- KOTAK ANGKA -->
<div class="grid grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded border-l-4 border-blue-600">
        <p class="text-3xl font-bold text-blue-600">{{ $totalAdmin ?? 0 }}</p>
        <p class="text-gray-600">Admin</p>
    </div>
    <div class="bg-white p-4 rounded border-l-4 border-blue-600">
        <p class="text-3xl font-bold text-blue-600">{{ $totalPetugas ?? 0 }}</p>
        <p class="text-gray-600">Petugas</p>
    </div>
    <div class="bg-white p-4 rounded border-l-4 border-blue-600">
        <p class="text-3xl font-bold text-blue-600">{{ $totalUsers ?? 0 }}</p>
        <p class="text-gray-600">User</p>
    </div>
    <div class="bg-white p-4 rounded border-l-4 border-blue-600">
        <p class="text-3xl font-bold text-blue-600">{{ ($totalAdmin ?? 0) + ($totalPetugas ?? 0) + ($totalUsers ?? 0) }}</p>
        <p class="text-gray-600">Total</p>
    </div>
</div>

<!-- MENU -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <a href="{{ route('admin.manajemen.anggota') }}" class="bg-white p-4 block rounded hover:bg-blue-50 border border-gray-200">
        <p class="font-bold text-blue-600">Kelola Anggota</p>
        <p class="text-sm text-gray-600">Atur user</p>
    </a>
    <a href="{{ route('admin.katalog.buku') }}" class="bg-white p-4 block rounded hover:bg-blue-50 border border-gray-200">
        <p class="font-bold text-blue-600">Katalog Buku</p>
        <p class="text-sm text-gray-600">Lihat buku</p>
    </a>
    <a href="{{ route('admin.laporan') }}" class="bg-white p-4 block rounded hover:bg-blue-50 border border-gray-200">
        <p class="font-bold text-blue-600">Laporan</p>
        <p class="text-sm text-gray-600">Lihat data</p>
    </a>
</div>

<!-- AKTIVITAS -->
<div class="bg-white p-4 rounded border border-gray-200">
    <p class="font-bold mb-3 text-blue-600">Aktivitas Terbaru</p>
    <p class="mb-2 text-gray-600">✓ User baru terdaftar</p>
    <p class="mb-2 text-gray-600">✓ Buku baru ditambahkan</p>
    <p class="text-gray-600">✓ Peminjaman baru</p>
</div>

@endsection
