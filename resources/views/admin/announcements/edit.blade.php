@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('admin.announcements.index') }}" class="text-sm text-red-800 hover:underline">← Kembali ke Pengumuman</a>
        <h1 class="mt-3 text-2xl font-bold text-stone-900">Edit Pengumuman</h1>
        <p class="mt-1 text-sm text-stone-500">Perbarui informasi pengumuman.</p>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST">
            @method('PUT')
            @include('admin.announcements._form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
</div>
@endsection