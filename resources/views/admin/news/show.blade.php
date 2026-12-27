@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('admin.news.index') }}" class="text-sm text-red-800 hover:underline">← Kembali ke Berita</a>
        <h1 class="mt-3 text-2xl font-bold text-stone-900">Detail Berita</h1>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-stone-900">{{ $news->title }}</h2>
                <p class="mt-2 text-sm text-stone-500">
                    {{ $news->category ?? 'Tanpa kategori' }}
                    ·
                    {{ $news->published_at ? $news->published_at->format('d F Y, H:i') : 'Belum dijadwalkan' }}
                </p>
            </div>

            @if ($news->status === 'published')
                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Terbit</span>
            @else
                <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-medium text-stone-600">Draft</span>
            @endif
        </div>

        @if ($news->image)
            <img src="{{ Storage::disk('s3')->url( $news->image) }}"
                 alt="{{ $news->title }}"
                 class="max-h-96 w-full rounded-lg object-cover">
        @endif

        @if ($news->excerpt)
            <div class="rounded-lg bg-stone-50 p-4">
                <p class="text-sm font-semibold text-stone-700">Ringkasan</p>
                <p class="mt-2 text-sm text-stone-600">{{ $news->excerpt }}</p>
            </div>
        @endif

        <div>
            <h3 class="mb-2 font-semibold text-stone-800">Isi Berita</h3>
            <div class="whitespace-pre-line text-sm leading-7 text-stone-600">{{ $news->content }}</div>
        </div>

        <div class="border-t border-stone-200 pt-4">
            <p class="text-xs text-stone-500">Slug: {{ $news->slug }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.news.edit', $news->id) }}"
               class="rounded-lg bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-700">
                Edit Berita
            </a>
            <a href="{{ route('admin.news.index') }}"
               class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection