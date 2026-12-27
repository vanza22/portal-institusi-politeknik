@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('admin.announcements.index') }}" class="text-sm text-red-800 hover:underline">← Kembali ke Pengumuman</a>
        <h1 class="mt-3 text-2xl font-bold text-stone-900">Detail Pengumuman</h1>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-stone-900">{{ $announcement->title }}</h2>
                <p class="mt-2 text-sm text-stone-500">
                    {{ $announcement->category ?? 'Tanpa kategori' }}
                    ·
                    {{ $announcement->published_at ? $announcement->published_at->format('d F Y, H:i') : 'Belum dijadwalkan' }}
                </p>
            </div>

            @if ($announcement->status === 'published')
                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Terbit</span>
            @else
                <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-medium text-stone-600">Draft</span>
            @endif
        </div>

        <div>
            <h3 class="mb-2 font-semibold text-stone-800">Isi Pengumuman</h3>
            <div class="whitespace-pre-line text-sm leading-7 text-stone-600">{{ $announcement->content }}</div>
        </div>

        <div class="border-t border-stone-200 pt-4">
            <p class="text-xs text-stone-500">Slug: {{ $announcement->slug }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.announcements.edit', $announcement->id) }}"
               class="rounded-lg bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-700">
                Edit Pengumuman
            </a>
            <a href="{{ route('admin.announcements.index') }}"
               class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection