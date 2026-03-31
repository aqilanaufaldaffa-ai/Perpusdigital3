@extends('layouts.admin')

@section('title', 'Manajemen Anggota')
@section('page-title', 'Manajemen Anggota')
@section('page-subtitle', 'Kelola user dan role pengguna')

@section('content')
    <!-- TABLE USER -->
    <div class="bg-white rounded-xl shadow p-6">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Nama</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Telepon</th>
                        <th class="px-4 py-2">Role</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $user)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2">{{ $user->phone ?? '-' }}</td>
                        <td class="px-4 py-2">
                            <form action="{{ route('admin.user.update.role', $user->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <select name="role" onchange="this.form.submit()" 
                                        class="px-2 py-1 text-xs rounded-full border
                                        {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $user->role === 'petugas' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $user->role === 'user' ? 'bg-green-100 text-green-700' : '' }}">
                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                    <option value="petugas" {{ $user->role === 'petugas' ? 'selected' : '' }}>Petugas</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-2 text-center">
                            <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus user ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data user
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
