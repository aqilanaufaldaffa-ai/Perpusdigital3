@extends('layouts.admin')

@section('title', 'Inbox Pesan')
@section('page-title', 'Inbox Pesan')
@section('page-subtitle', 'Pesan masuk dari halaman Contact')

@section('content')
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg mb-6 flex items-center justify-between">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-3"></i>
            <p class="text-sm text-green-800 font-medium">{{ session('success') }}</p>
        </div>
        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    <!-- STATS -->
    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm mb-1">Total Pesan</p>
                    <h3 class="text-4xl font-bold">{{ $pesans->total() }}</h3>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fas fa-envelope text-3xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm mb-1">Belum Dibaca</p>
                    <h3 class="text-4xl font-bold">{{ $belumDibaca }}</h3>
                </div>
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fas fa-envelope-open text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL PESAN -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        @if($pesans->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Pengirim</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Pesan</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Waktu</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($pesans as $pesan)
                    <tr class="{{ !$pesan->sudah_dibaca ? 'bg-blue-50' : 'hover:bg-gray-50' }} transition">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-800 {{ !$pesan->sudah_dibaca ? 'font-bold' : '' }}">{{ $pesan->nama }}</p>
                            <p class="text-xs text-gray-500">{{ $pesan->email }}</p>
                        </td>
                        <td class="px-6 py-4 max-w-xs">
                            <p class="text-sm text-gray-700 line-clamp-2">{{ $pesan->pesan }}</p>
                            <button onclick="lihatPesan('{{ addslashes($pesan->nama) }}', '{{ addslashes($pesan->email) }}', '{{ addslashes($pesan->pesan) }}', {{ $pesan->id }})"
                                    class="text-xs text-blue-600 hover:underline mt-1">
                                Lihat selengkapnya
                            </button>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            {{ $pesan->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($pesan->sudah_dibaca)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    <i class="fas fa-check mr-1"></i> Dibaca
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                    <i class="fas fa-circle mr-1 text-xs"></i> Baru
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                @if(!$pesan->sudah_dibaca)
                                <form action="{{ route('admin.inbox.baca', $pesan->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-green-100 text-green-700 hover:bg-green-200 transition">
                                        <i class="fas fa-check mr-1"></i> Tandai Dibaca
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.inbox.hapus', $pesan->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus pesan ini?')"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-red-100 text-red-700 hover:bg-red-200 transition">
                                        <i class="fas fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($pesans->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t">
            {{ $pesans->links() }}
        </div>
        @endif
        @else
        <div class="p-12 text-center">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg font-medium">Belum ada pesan masuk</p>
        </div>
        @endif
    </div>

    <!-- MODAL DETAIL PESAN -->
    <div id="pesanModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-4 rounded-t-xl flex justify-between items-center">
                <h3 class="text-lg font-bold"><i class="fas fa-envelope mr-2"></i>Detail Pesan</h3>
                <button onclick="tutupModal()" class="text-white hover:text-blue-200"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <p class="text-xs text-gray-500 mb-1">Dari</p>
                    <p id="modalNama" class="font-bold text-gray-800"></p>
                    <p id="modalEmail" class="text-sm text-blue-600"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Pesan</p>
                    <p id="modalPesan" class="text-gray-700 whitespace-pre-wrap bg-gray-50 p-4 rounded-lg text-sm"></p>
                </div>
                <div class="mt-4 flex justify-end gap-2">
                    <button id="modalBacaBtn" class="hidden px-4 py-2 bg-green-100 text-green-700 rounded-lg text-sm hover:bg-green-200 transition">
                        <i class="fas fa-check mr-1"></i> Tandai Dibaca
                    </button>
                    <button onclick="tutupModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentPesanId = null;

        function lihatPesan(nama, email, pesan, id) {
            currentPesanId = id;
            document.getElementById('modalNama').textContent = nama;
            document.getElementById('modalEmail').textContent = email;
            document.getElementById('modalPesan').textContent = pesan;
            document.getElementById('pesanModal').classList.remove('hidden');

            // Auto tandai dibaca via fetch
            fetch(`/admin/inbox/${id}/baca`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') 
                        ? document.querySelector('meta[name="csrf-token"]').content 
                        : '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'X-HTTP-Method-Override': 'PATCH'
                }
            });
        }

        function tutupModal() {
            document.getElementById('pesanModal').classList.add('hidden');
        }

        document.getElementById('pesanModal').addEventListener('click', function(e) {
            if (e.target === this) tutupModal();
        });
    </script>
@endsection
