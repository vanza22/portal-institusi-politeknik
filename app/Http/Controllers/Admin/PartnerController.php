<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::latest()->paginate(10);

        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'industry' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'partnership_status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $validated['slug'] = Str::slug($validated['company_name']);

        $originalSlug = $validated['slug'];
        $counter = 1;

        while (Partner::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        if ($request->hasFile('logo')) {
            Log::info('S3 Runtime Diagnostic - Partner Store', [
                'key_present' => !empty(config('filesystems.disks.s3.key')),
                'secret_present' => !empty(config('filesystems.disks.s3.secret')),
                'region_present' => !empty(config('filesystems.disks.s3.region')),
                'bucket_present' => !empty(config('filesystems.disks.s3.bucket')),
                'endpoint_present' => !empty(config('filesystems.disks.s3.endpoint')),
            ]);

            $logoPath = $request->file('logo')->store('partners', 's3');

            if (!$logoPath) {
                throw new RuntimeException('Gagal mengunggah logo mitra ke Supabase Storage.');
            }

            $validated['logo'] = $logoPath;
        }

        Partner::create($validated);

        return redirect()
            ->route('admin.partners.index')
            ->with('success', 'Mitra industri berhasil ditambahkan.');
    }

    public function show(Partner $partner)
    {
        return view('admin.partners.show', compact('partner'));
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'industry' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'partnership_status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $validated['slug'] = Str::slug($validated['company_name']);

        $originalSlug = $validated['slug'];
        $counter = 1;

        while (
            Partner::where('slug', $validated['slug'])
                ->where('id', '!=', $partner->id)
                ->exists()
        ) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        $oldLogo = $partner->logo;

        if ($request->hasFile('logo')) {
            Log::info('S3 Runtime Diagnostic - Partner Update', [
                'key_present' => !empty(config('filesystems.disks.s3.key')),
                'secret_present' => !empty(config('filesystems.disks.s3.secret')),
                'region_present' => !empty(config('filesystems.disks.s3.region')),
                'bucket_present' => !empty(config('filesystems.disks.s3.bucket')),
                'endpoint_present' => !empty(config('filesystems.disks.s3.endpoint')),
            ]);

            $logoPath = $request->file('logo')->store('partners', 's3');

            if (!$logoPath) {
                throw new RuntimeException('Gagal mengunggah logo mitra ke Supabase Storage.');
            }

            $validated['logo'] = $logoPath;
        }

        $partner->update($validated);

        if (
            $request->hasFile('logo') &&
            $oldLogo &&
            $oldLogo !== $partner->logo
        ) {
            Storage::disk('s3')->delete($oldLogo);
        }

        return redirect()
            ->route('admin.partners.index')
            ->with('success', 'Mitra industri berhasil diperbarui.');
    }

    public function destroy(Partner $partner)
    {
        if ($partner->internships()->exists()) {
            return back()->with(
                'error',
                'Mitra tidak dapat dihapus karena masih memiliki lowongan magang.'
            );
        }

        $oldLogo = $partner->logo;

        $partner->delete();

        if ($oldLogo) {
            Storage::disk('s3')->delete($oldLogo);
        }

        return redirect()
            ->route('admin.partners.index')
            ->with('success', 'Mitra industri berhasil dihapus.');
    }
}