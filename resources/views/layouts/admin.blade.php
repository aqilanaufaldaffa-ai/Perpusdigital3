<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">
    
    <!-- SIDEBAR -->
    <div class="w-64 bg-gradient-to-b from-blue-600 to-blue-700 text-white shadow-xl flex flex-col">
        <!-- Logo -->
        <div class="p-6 border-b border-blue-500">
            <div class="flex items-center space-x-3">
                <div class="bg-white p-2 rounded-lg">
                    <i class="fas fa-book text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-xl">iLibrary</h1>
                    <p class="text-xs text-blue-200">Admin Panel</p>
                </div>
            </div>
        </div>
        
        <!-- User Info -->
        <div class="px-6 py-4 bg-blue-700 bg-opacity-50">
            <div class="flex items-center space-x-3">
                <div class="bg-blue-500 w-10 h-10 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div>
                    <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-blue-200">Administrator</p>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-home w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.katalog.buku') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.katalog.buku') || request()->routeIs('admin.buku.*') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-book w-5"></i>
                <span>Kelola Buku</span>
            </a>
            <a href="{{ route('admin.kategori') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.kategori*') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-tags w-5"></i>
                <span>Kategori</span>
            </a>
            <a href="{{ route('admin.petugas') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.petugas*') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-user-tie w-5"></i>
                <span>Kelola Petugas</span>
            </a>
            <a href="{{ route('admin.peminjaman') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.peminjaman') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-exchange-alt w-5"></i>
                <span>Peminjaman</span>
            </a>
            <a href="{{ route('admin.manajemen.anggota') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.manajemen.anggota') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-users w-5"></i>
                <span>Kelola Anggota</span>
            </a>
            <a href="{{ route('admin.laporan') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.laporan*') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Laporan</span>
            </a>
            <a href="{{ route('admin.ulasan') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.ulasan') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-star w-5"></i>
                <span>Ulasan Buku</span>
            </a>
            <a href="{{ route('admin.inbox') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition {{ request()->routeIs('admin.inbox') ? 'bg-blue-700' : '' }}">
                <i class="fas fa-envelope w-5"></i>
                <span>Inbox Pesan</span>
                @php $belumDibaca = \App\Models\PesanKontak::where('sudah_dibaca', false)->count(); @endphp
                @if($belumDibaca > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $belumDibaca }}</span>
                @endif
            </a>
        </nav>
    </div>
    
    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white shadow-sm px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">@yield('page-title')</h2>
                    <p class="text-sm text-gray-500">@yield('page-subtitle')</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            
            @yield('content')
        </main>
    </div>
    
</div>

<!-- FLOATING BUTTONS -->
<div class="fixed bottom-4 left-4 flex flex-col space-y-2 z-50">
    <a href="{{ route('landing') }}" class="bg-blue-600 text-white px-4 py-2 rounded-full shadow-lg hover:bg-blue-700 transition flex items-center space-x-2 text-sm">
        <i class="fas fa-arrow-left text-xs"></i>
        <span>Kembali</span>
    </a>
    
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-full shadow-lg hover:bg-red-700 transition flex items-center space-x-2 w-full text-sm">
            <i class="fas fa-sign-out-alt text-xs"></i>
            <span>Logout</span>
        </button>
    </form>
</div>

</body>
</html>
