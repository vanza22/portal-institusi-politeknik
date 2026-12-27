<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') - Portal Politeknik</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-800">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-red-900 text-white md:min-h-screen md:w-64 md:shrink-0">

            <!-- Identitas Portal -->
            <div class="border-b border-red-800 px-6 py-5">
                <h1 class="text-xl font-bold">Portal Politeknik</h1>
                <p class="mt-1 text-sm text-red-200">Panel Administrator</p>
            </div>

            <!-- Navigasi -->
            <nav class="space-y-1 p-4">

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.dashboard') ? 'bg-red-800 font-semibold' : '' }}">
                    Dashboard
                </a>

                <!-- Mitra Industri -->
                <a href="{{ route('admin.partners.index') }}"
                   class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.partners.*') ? 'bg-red-800 font-semibold' : '' }}">
                    Mitra Industri
                </a>

                <!-- Lowongan Magang -->
                <a href="{{ route('admin.internships.index') }}"
                   class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.internships.*') ? 'bg-red-800 font-semibold' : '' }}">
                    Lowongan Magang
                </a>

                <!-- Berita -->
                <a href="{{ route('admin.news.index') }}"
                   class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.news.*') ? 'bg-red-800 font-semibold' : '' }}">
                    Berita
                </a>

                <!-- Pengumuman -->
                <a href="{{ route('admin.announcements.index') }}"
                   class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.announcements.*') ? 'bg-red-800 font-semibold' : '' }}">
                    Pengumuman
                </a>

                <!-- Menu Khusus Admin -->
                @if (auth()->user()->role === 'Admin')

                    <!-- Program Studi -->
                    <a href="{{ route('admin.study-programs.index') }}"
                       class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.study-programs.*') ? 'bg-red-800 font-semibold' : '' }}">
                        Program Studi
                    </a>

                    <!-- Fasilitas Kampus -->
                    <a href="{{ route('admin.facilities.index') }}"
                       class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.facilities.*') ? 'bg-red-800 font-semibold' : '' }}">
                        Fasilitas Kampus
                    </a>

                    <!-- Manajemen Pengguna -->
                    <a href="{{ route('admin.users.index') }}"
                       class="block rounded-lg px-4 py-3 hover:bg-red-800 {{ request()->routeIs('admin.users.*') ? 'bg-red-800 font-semibold' : '' }}">
                        Manajemen Pengguna
                    </a>

                @endif

            </nav>

            <!-- Informasi Pengguna dan Logout -->
            <div class="border-t border-red-800 p-4">

                <p class="mb-1 text-sm font-semibold">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </p>

                <p class="mb-3 text-xs text-red-200">
                    {{ auth()->user()->role ?? '' }}
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-lg border border-red-700 px-4 py-2 text-left text-sm hover:bg-red-800">
                        Keluar
                    </button>
                </form>

            </div>

        </aside>

        <!-- Konten Utama -->
        <main class="min-w-0 flex-1">

            <!-- Header -->
            <header class="border-b border-stone-200 bg-white px-6 py-5">

                <h2 class="text-lg font-semibold">
                    @yield('title', 'Dashboard')
                </h2>

                <p class="mt-1 text-sm text-stone-500">
                    Sistem Informasi Portal Institusi Politeknik
                </p>

            </header>

            <!-- Isi Halaman -->
            <div class="p-6">

                <!-- Notifikasi Berhasil -->
                @if (session('success'))
                    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Notifikasi Kesalahan -->
                @if (session('error'))
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Validasi Form -->
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">

                        <p class="font-semibold">
                            Terdapat kesalahan:
                        </p>

                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                <!-- Konten Halaman -->
                @yield('content')

            </div>

        </main>

    </div>

</body>
</html>