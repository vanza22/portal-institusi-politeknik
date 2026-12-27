@extends('layouts.admin')

@section('title', 'Lowongan Magang')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Lowongan Magang</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola informasi lowongan magang mahasiswa.
            </p>
        </div>

        <a href="{{ route('admin.internships.create') }}"
           class="px-5 py-2.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 text-center">
            + Tambah Lowongan
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Judul Lowongan</th>
                        <th class="px-5 py-4">Perusahaan</th>
                        <th class="px-5 py-4">Lokasi</th>
                        <th class="px-5 py-4">Kuota</th>
                        <th class="px-5 py-4">Periode</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($internships as $internship)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $internships->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $internship->title }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $internship->partner->company_name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $internship->location }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $internship->quota }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $internship->opening_date->format('d/m/Y') }}
                                -
                                {{ $internship->closing_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($internship->status === 'open')
                                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        Dibuka
                                    </span>
                                @elseif ($internship->status === 'closed')
                                    <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-700">
                                        Ditutup
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.internships.show', $internship) }}"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.internships.edit', $internship) }}"
                                       class="text-amber-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.internships.destroy', $internship) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-gray-500">
                                Belum ada data lowongan magang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100">
            {{ $internships->links() }}
        </div>
    </div>
</div>
@endsection