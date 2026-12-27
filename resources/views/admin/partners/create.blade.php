@extends('layouts.admin')

@section('title', 'Tambah Mitra')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Tambah Mitra Industri</h1>
        <p class="text-sm text-stone-500 mt-1">
            Masukkan informasi perusahaan mitra baru.
        </p>
    </div>

    <div class="bg-white border border-stone-200 rounded-xl p-6">
        <form
            action="{{ route('admin.partners.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @include('admin.partners._form', [
                'buttonText' => 'Simpan Mitra',
                'partner' => null
            ])
        </form>
    </div>
</div>
@endsection