@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('admin.announcements.index') }}" class="text-sm text-red-800 hover:underline">← Kembali ke Pengumuman</a>
        <h1 class="mt-3 text-2xl font-bold text-stone-900">Tambah Pengumuman</h1>
        <p class="mt-1 text-sm text-stone-500">Masukkan informasi pengumuman resmi institusi.</p>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @include('admin.announcements._form', ['submitLabel' => 'Simpan Pengumuman'])
        </form>
    </div>
</div>
@endsection