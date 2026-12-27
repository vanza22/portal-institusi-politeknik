@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Pengumuman</h1>
            <p class="mt-1 text-sm text-stone-500">Kelola pengumuman dan informasi resmi institusi.</p>
        </div>

        <a href="{{ route('admin.announcements.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-red-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-800">
            + Tambah Pengumuman
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($announcements->count())
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-stone-600">Judul</th>
                        <th class="px-5 py-3 text-left font-semibold text-stone-600">Kategori</th>
                        <th class="px-5 py-3 text-left font-semibold text-stone-600">Tanggal Publikasi</th>
                        <th class="px-5 py-3 text-left font-semibold text-stone-600">Status</th>
                        <th class="px-5 py-3 text-right font-semibold text-stone-600">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">
                    @foreach ($announcements as $item)
                        <tr>
                            <td class="px-5 py-4 font-medium text-stone-900">
                                {{ $item->title }}
                            </td>
                            <td class="px-5 py-4 text-stone-600">
                                {{ $item->category ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-stone-600">
                                {{ $item->published_at ? $item->published_at->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-5 py-4">
                                @if ($item->status === 'published')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Terbit</span>
                                @else
                                    <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-medium text-stone-600">Draft</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.announcements.show', $item->id) }}" class="text-blue-700 hover:underline">Detail</a>
                                <a href="{{ route('admin.announcements.edit', $item->id) }}" class="ml-3 text-amber-700 hover:underline">Edit</a>

                                <form action="{{ route('admin.announcements.destroy', $item->id) }}"
                                      method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-3 text-red-700 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>{{ $announcements->links() }}</div>
    @else
        <div class="rounded-xl border border-dashed border-stone-300 bg-white p-10 text-center">
            <h2 class="font-semibold text-stone-800">Belum ada pengumuman</h2>
            <p class="mt-2 text-sm text-stone-500">Klik tombol Tambah Pengumuman untuk membuat pengumuman pertama.</p>
        </div>
    @endif
</div>
@endsection