@extends('layouts.admin')

@section('title', 'Edit Mitra')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Edit Mitra Industri</h1>
        <p class="text-sm text-stone-500 mt-1">
            Perbarui informasi {{ $partner->company_name }}.
        </p>
    </div>

    <div class="bg-white border border-stone-200 rounded-xl p-6">
        <form
            action="{{ route('admin.partners.update', $partner) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @method('PUT')

            @include('admin.partners._form', [
                'buttonText' => 'Simpan Perubahan',
                'partner' => $partner
            ])
        </form>
    </div>
</div>
@endsection