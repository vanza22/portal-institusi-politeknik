<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class StudyProgramController extends Controller
{
    public function index()
    {
        $studyPrograms = StudyProgram::latest()->paginate(10);

        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function create()
    {
        return view('admin.study-programs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree_level' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $validated['slug'] = $this->generateSlug($validated['name']);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('study-programs', 's3');

            if (!$imagePath) {
                throw new RuntimeException('Gagal mengunggah gambar program studi ke Supabase Storage.');
            }

            $validated['image'] = $imagePath;
        }

        StudyProgram::create($validated);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function show(StudyProgram $studyProgram)
    {
        return view('admin.study-programs.show', compact('studyProgram'));
    }

    public function edit(StudyProgram $studyProgram)
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(Request $request, StudyProgram $studyProgram)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree_level' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $validated['slug'] = $this->generateSlug(
            $validated['name'],
            $studyProgram->id
        );

        $oldImage = $studyProgram->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('study-programs', 's3');

            if (!$imagePath) {
                throw new RuntimeException('Gagal mengunggah gambar program studi ke Supabase Storage.');
            }

            $validated['image'] = $imagePath;
        }

        $studyProgram->update($validated);

        if (
            $request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $studyProgram->image
        ) {
            Storage::disk('s3')->delete($oldImage);
        }

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $oldImage = $studyProgram->image;

        $studyProgram->delete();

        if ($oldImage) {
            Storage::disk('s3')->delete($oldImage);
        }

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            StudyProgram::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}