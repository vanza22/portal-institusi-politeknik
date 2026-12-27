@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-stone-900">
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>

        <p class="mt-2 text-stone-600">
            Selamat datang di Panel Administrator Portal Institusi Politeknik.
        </p>

        <p class="mt-1 text-sm text-stone-500">
            Role:
            <span class="font-semibold text-red-800">
                {{ auth()->user()->role }}
            </span>
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

        <!-- Mitra Industri -->
        <a href="{{ route('admin.partners.index') }}"
           class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <h2 class="text-lg font-bold text-stone-900">
                Mitra Industri
            </h2>

            <p class="mt-2 text-sm text-stone-600">
                Kelola data mitra industri yang bekerja sama dengan institusi.
            </p>

            <span class="mt-4 inline-block text-sm font-semibold text-red-800">
                Kelola Mitra →
            </span>
        </a>

        <!-- Lowongan Magang -->
        <a href="{{ route('admin.internships.index') }}"
           class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <h2 class="text-lg font-bold text-stone-900">
                Lowongan Magang
            </h2>

            <p class="mt-2 text-sm text-stone-600">
                Kelola informasi lowongan dan kesempatan magang mahasiswa.
            </p>

            <span class="mt-4 inline-block text-sm font-semibold text-red-800">
                Kelola Lowongan →
            </span>
        </a>

        <!-- Berita -->
        <a href="{{ route('admin.news.index') }}"
           class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <h2 class="text-lg font-bold text-stone-900">
                Berita
            </h2>

            <p class="mt-2 text-sm text-stone-600">
                Kelola berita dan informasi kegiatan institusi.
            </p>

            <span class="mt-4 inline-block text-sm font-semibold text-red-800">
                Kelola Berita →
            </span>
        </a>

        <!-- Pengumuman -->
        <a href="{{ route('admin.announcements.index') }}"
           class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

            <h2 class="text-lg font-bold text-stone-900">
                Pengumuman
            </h2>

            <p class="mt-2 text-sm text-stone-600">
                Kelola pengumuman dan informasi resmi institusi.
            </p>

            <span class="mt-4 inline-block text-sm font-semibold text-red-800">
                Kelola Pengumuman →
            </span>
        </a>

        @if (auth()->user()->role === 'Admin')

            <!-- Program Studi -->
            <a href="{{ route('admin.study-programs.index') }}"
               class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <h2 class="text-lg font-bold text-stone-900">
                    Program Studi
                </h2>

                <p class="mt-2 text-sm text-stone-600">
                    Kelola informasi program studi yang tersedia.
                </p>

                <span class="mt-4 inline-block text-sm font-semibold text-red-800">
                    Kelola Program Studi →
                </span>
            </a>

            <!-- Fasilitas Kampus -->
            <a href="{{ route('admin.facilities.index') }}"
               class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <h2 class="text-lg font-bold text-stone-900">
                    Fasilitas Kampus
                </h2>

                <p class="mt-2 text-sm text-stone-600">
                    Kelola informasi fasilitas dan sarana kampus.
                </p>

                <span class="mt-4 inline-block text-sm font-semibold text-red-800">
                    Kelola Fasilitas →
                </span>
            </a>

            <!-- Manajemen Pengguna -->
            <a href="{{ route('admin.users.index') }}"
               class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <h2 class="text-lg font-bold text-stone-900">
                    Manajemen Pengguna
                </h2>

                <p class="mt-2 text-sm text-stone-600">
                    Lihat dan kelola informasi pengguna sistem.
                </p>

                <span class="mt-4 inline-block text-sm font-semibold text-red-800">
                    Kelola Pengguna →
                </span>
            </a>

        @endif

    </div>

@endsection