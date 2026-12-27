@extends('layouts.admin')

@section('title', 'Fasilitas Kampus')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Fasilitas Kampus</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola informasi dan foto fasilitas kampus.
            </p>
        </div>

        <a href="{{ route('admin.facilities.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-red-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-900">
            + Tambah Fasilitas
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">No.</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Foto</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Nama Fasilitas</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Lokasi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($facilities as $facility)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                {{ $facilities->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($facility->image)
                                    <img src="{{ Storage::disk('s3')->url( $facility->image) }}"
                                        alt="{{ $facility->name }}"
                                        class="h-14 w-20 rounded-lg object-cover">
                                @else
                                    <div class="flex h-14 w-20 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">
                                        No Image
                                    </div>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-gray-800">
                                {{ $facility->name }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $facility->location ?: '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($facility->status === 'active')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.facilities.show', $facility) }}"
                                        class="font-medium text-blue-600 hover:text-blue-800">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.facilities.edit', $facility) }}"
                                        class="font-medium text-amber-600 hover:text-amber-800">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.facilities.destroy', $facility) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="font-medium text-red-600 hover:text-red-800">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-medium text-gray-700">Belum ada data fasilitas.</p>
                                <p class="mt-1 text-sm text-gray-500">
                                    Klik tombol Tambah Fasilitas untuk memasukkan data pertama.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facilities->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $facilities->links() }}
            </div>
        @endif
    </div>
</div>
@endsection