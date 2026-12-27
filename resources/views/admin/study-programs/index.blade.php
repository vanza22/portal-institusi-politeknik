@extends('layouts.admin')

@section('title', 'Program Studi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Program Studi</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data program studi politeknik.</p>
        </div>
        <a href="{{ route('admin.study-programs.create') }}"
            class="rounded-lg bg-red-800 px-4 py-2 text-white hover:bg-red-900">
            + Tambah Program Studi
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Nama Program Studi</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Jenjang</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Akreditasi</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($studyPrograms as $studyProgram)
                    <tr>
                        <td class="px-5 py-4 text-sm font-medium text-gray-800">
                            {{ $studyProgram->name }}
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ $studyProgram->degree_level ?? '-' }}
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ $studyProgram->accreditation ?? '-' }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-medium
                                {{ $studyProgram->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $studyProgram->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right text-sm whitespace-nowrap">
                            <a href="{{ route('admin.study-programs.show', $studyProgram) }}"
                                class="text-blue-700 hover:underline">Detail</a>
                            <a href="{{ route('admin.study-programs.edit', $studyProgram) }}"
                                class="ml-3 text-amber-700 hover:underline">Edit</a>
                            <form action="{{ route('admin.study-programs.destroy', $studyProgram) }}"
                                method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus program studi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-red-700 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">
                            Belum ada data program studi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $studyPrograms->links() }}</div>
</div>
@endsection