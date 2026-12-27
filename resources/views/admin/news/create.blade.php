@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('admin.news.index') }}" class="text-sm text-red-800 hover:underline">← Kembali ke Berita</a>
        <h1 class="mt-3 text-2xl font-bold text-stone-900">Tambah Berita</h1>
        <p class="mt-1 text-sm text-stone-500">Masukkan informasi berita institusi.</p>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.news._form', ['submitLabel' => 'Simpan Berita'])
        </form>
    </div>
</div>
@endsection