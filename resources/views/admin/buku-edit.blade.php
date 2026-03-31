@extends('layouts.admin')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')
@section('page-subtitle', 'Update informasi buku')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('admin.buku.update', $buku->BukuID) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-image mr-2 text-blue-600"></i>
                        Cover Buku
                    </label>
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <img id="coverPreview" 
                                 src="{{ $buku->cover_image ? asset('storage/' . $buku->cover_image) : 'https://via.placeholder.com/150x200?text=No+Cover' }}" 
                                 class="w-32 h-44 object-cover rounded-lg border-2 border-gray-300 shadow-sm">
                        </div>
                        <div class="flex-1">
                            <input type="file" name="cover_image" id="coverInput" accept="image/*"
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('cover_image') border-red-500 @enderror"
                                   onchange="previewCover(event)">
                            <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, JPEG (Max: 2MB) - Kosongkan jika tidak ingin mengubah</p>
                            @error('cover_image')
                                <p class="text-red-500 text-xs mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-book mr-2 text-blue-600"></i>
                        Judul Buku
                    </label>
                    <input type="text" name="Judul" value="{{ old('Judul', $buku->Judul) }}" 
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('Judul') border-red-500 @enderror" 
                           placeholder="Masukkan judul buku..."
                           required>
                    @error('Judul')
                        <p class="text-red-500 text-xs mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-user-edit mr-2 text-blue-600"></i>
                        Penulis
                    </label>
                    <input type="text" name="Penulis" value="{{ old('Penulis', $buku->Penulis) }}" 
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('Penulis') border-red-500 @enderror" 
                           placeholder="Masukkan nama penulis..."
                           required>
                    @error('Penulis')
                        <p class="text-red-500 text-xs mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-building mr-2 text-blue-600"></i>
                        Penerbit
                    </label>
                    <input type="text" name="Penerbit" value="{{ old('Penerbit', $buku->Penerbit) }}" 
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('Penerbit') border-red-500 @enderror" 
                           placeholder="Masukkan nama penerbit..."
                           required>
                    @error('Penerbit')
                        <p class="text-red-500 text-xs mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-calendar mr-2 text-blue-600"></i>
                        Tahun Terbit
                    </label>
                    <input type="number" name="TahunTerbit" value="{{ old('TahunTerbit', $buku->TahunTerbit) }}" 
                           min="1900" max="{{ date('Y') }}"
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('TahunTerbit') border-red-500 @enderror" 
                           placeholder="Contoh: {{ date('Y') }}"
                           required>
                    @error('TahunTerbit')
                        <p class="text-red-500 text-xs mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-boxes mr-2 text-blue-600"></i>
                        Stok Buku
                    </label>
                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" 
                           min="1"
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('stok') border-red-500 @enderror" 
                           placeholder="Masukkan jumlah stok..."
                           required>
                    @error('stok')
                        <p class="text-red-500 text-xs mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-2">Jumlah total buku yang tersedia</p>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-tags mr-2 text-blue-600"></i>
                        Kategori Buku
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        @php
                            $selectedKategoris = old('kategoris', $buku->kategoris->pluck('KategoriID')->toArray());
                        @endphp
                        @foreach($kategoris as $kategori)
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 cursor-pointer transition">
                            <input type="checkbox" name="kategoris[]" value="{{ $kategori->KategoriID }}" 
                                   class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500" 
                                   {{ in_array($kategori->KategoriID, $selectedKategoris) ? 'checked' : '' }}>
                            <span class="ml-3 text-sm font-medium text-gray-700">{{ $kategori->NamaKategori }}</span>
                        </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Pilih satu atau lebih kategori yang sesuai</p>
                </div>

                <div class="flex gap-3 pt-6 border-t">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-lg font-semibold">
                        <i class="fas fa-save mr-2"></i>
                        Update Buku
                    </button>
                    <a href="{{ route('admin.katalog.buku') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewCover(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('coverPreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
