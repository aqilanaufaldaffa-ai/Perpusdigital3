@extends('layouts.petugas')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')
@section('page-subtitle', 'Kelola kategori buku perpustakaan')

@section('content')
    <!-- FORM TAMBAH KATEGORI -->
    <div class="bg-white rounded border p-6 mb-6 max-w-2xl">
        <h3 class="font-bold text-lg mb-4 text-blue-600">Tambah Kategori Baru</h3>
        <form action="{{ route('petugas.kategori.store') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="NamaKategori" placeholder="Nama Kategori" 
                   class="flex-1 px-4 py-2 border rounded focus:ring-2 focus:ring-blue-500 focus:outline-none @error('NamaKategori') border-red-500 @enderror" 
                   required>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Tambah
            </button>
        </form>
        @error('NamaKategori')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- TABEL KATEGORI -->
    <div class="bg-white rounded border">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-sm">No</th>
                    <th class="px-4 py-3 text-left text-sm">Nama Kategori</th>
                    <th class="px-4 py-3 text-left text-sm">Jumlah Buku</th>
                    <th class="px-4 py-3 text-center text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $index => $kategori)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-600">{{ $index + 1 }}</td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $kategori->NamaKategori }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $kategori->bukus_count }} buku</td>
                    <td class="px-4 py-3 text-center">
                        <button onclick="editKategori({{ $kategori->KategoriID }}, '{{ $kategori->NamaKategori }}')" 
                                class="text-blue-600 hover:underline text-sm mr-2">Edit</button>
                        <form action="{{ route('petugas.kategori.delete', $kategori->KategoriID) }}" method="POST" class="inline" 
                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                        Belum ada kategori
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODAL EDIT KATEGORI -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="font-bold text-lg mb-4 text-blue-600">Edit Kategori</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <input type="text" id="editNamaKategori" name="NamaKategori" 
                       class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-blue-500 focus:outline-none mb-4" 
                       required>
                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Update
                    </button>
                    <button type="button" onclick="closeModal()" class="px-6 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editKategori(id, nama) {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editForm').action = '/petugas/kategori/' + id + '/update';
            document.getElementById('editNamaKategori').value = nama;
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
@endsection
