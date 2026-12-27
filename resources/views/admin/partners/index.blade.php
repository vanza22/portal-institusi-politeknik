@extends('layouts.admin')

@section('title', 'Mitra Industri')

@section('content')
<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Mitra Industri</h1>
        <p class="text-stone-500 text-sm mt-1">Kelola perusahaan mitra politeknik.</p>
    </div>

    <a href="{{ route('admin.partners.create') }}"
       class="bg-red-900 hover:bg-red-950 text-white px-5 py-3 rounded-lg text-sm font-semibold">
        + Tambah Mitra
    </a>
</div>

<div class="bg-white border border-stone-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-stone-600">
                <tr>
                    <th class="p-4">Perusahaan</th>
                    <th class="p-4">Industri</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($partners as $partner)
                    <tr>
                        <td class="p-4">
                            <div class="font-semibold">{{ $partner->company_name }}</div>
                            <div class="text-xs text-stone-500">{{ $partner->website }}</div>
                        </td>
                        <td class="p-4">{{ $partner->industry ?? '-' }}</td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ $partner->partnership_status === 'active'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-stone-100 text-stone-600' }}">
                                {{ $partner->partnership_status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('admin.partners.show', $partner) }}"
                                   class="text-blue-700 hover:underline">Detail</a>

                                <a href="{{ route('admin.partners.edit', $partner) }}"
                                   class="text-amber-700 hover:underline">Edit</a>

                                <form action="{{ route('admin.partners.destroy', $partner) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus mitra ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-700 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-stone-500">
                            Belum ada data mitra industri.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-stone-100">
        {{ $partners->links() }}
    </div>
</div>
@endsection