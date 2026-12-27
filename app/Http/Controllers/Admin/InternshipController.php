<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InternshipController extends Controller
{
    /**
     * Menampilkan daftar lowongan magang.
     */
    public function index()
    {
        $internships = Internship::with('partner')
            ->latest()
            ->paginate(10);

        return view('admin.internships.index', compact('internships'));
    }

    /**
     * Menampilkan formulir tambah lowongan.
     */
    public function create()
    {
        $partners = Partner::where('partnership_status', 'active')
            ->orderBy('company_name')
            ->get();

        return view('admin.internships.create', compact('partners'));
    }

    /**
     * Menyimpan lowongan magang baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'partner_id' => ['required', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'qualifications' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
            'opening_date' => ['required', 'date'],
            'closing_date' => ['required', 'date', 'after_or_equal:opening_date'],
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['title']);

        Internship::create($validated);

        return redirect()
            ->route('admin.internships.index')
            ->with('success', 'Lowongan magang berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail lowongan.
     */
    public function show(string $id)
    {
        $internship = Internship::with('partner')->findOrFail($id);

        return view('admin.internships.show', compact('internship'));
    }

    /**
     * Menampilkan formulir edit lowongan.
     */
    public function edit(string $id)
    {
        $internship = Internship::findOrFail($id);

        $partners = Partner::where('partnership_status', 'active')
            ->orderBy('company_name')
            ->get();

        // Tetap tampilkan mitra yang sedang digunakan,
        // meskipun status kemitraannya sudah tidak aktif.
        if (!$partners->contains('id', $internship->partner_id)) {
            $currentPartner = Partner::find($internship->partner_id);

            if ($currentPartner) {
                $partners->push($currentPartner);
            }
        }

        return view('admin.internships.edit', compact(
            'internship',
            'partners'
        ));
    }

    /**
     * Memperbarui data lowongan.
     */
    public function update(Request $request, string $id)
    {
        $internship = Internship::findOrFail($id);

        $validated = $request->validate([
            'partner_id' => ['required', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'qualifications' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
            'opening_date' => ['required', 'date'],
            'closing_date' => ['required', 'date', 'after_or_equal:opening_date'],
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        $validated['slug'] = $this->generateUniqueSlug(
            $validated['title'],
            $internship->id
        );

        $internship->update($validated);

        return redirect()
            ->route('admin.internships.index')
            ->with('success', 'Lowongan magang berhasil diperbarui.');
    }

    /**
     * Menghapus lowongan.
     */
    public function destroy(string $id)
    {
        $internship = Internship::findOrFail($id);

        $internship->delete();

        return redirect()
            ->route('admin.internships.index')
            ->with('success', 'Lowongan magang berhasil dihapus.');
    }

    /**
     * Membuat slug unik berdasarkan judul lowongan.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Internship::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}