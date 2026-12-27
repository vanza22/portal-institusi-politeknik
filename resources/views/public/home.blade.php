<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Institusi Politeknik - Informasi pendidikan vokasi, mitra industri, dan lowongan magang.">
    <title>{{ $institution->institution_name ?? 'Portal Institusi Politeknik' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-900 antialiased">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-5 py-4">

            {{-- LOGO DAN NAMA INSTITUSI --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if(!empty($institution?->logo))
                    <img src="{{ Storage::disk('s3')->url( $institution->logo) }}"
                         alt="Logo Institusi"
                         class="h-11 w-11 rounded-lg object-contain">
                @else
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-red-900 text-lg font-bold text-white">
                        P
                    </div>
                @endif

                <div>
                    <p class="text-base font-extrabold leading-tight text-red-900 sm:text-lg">
                        {{ $institution->institution_name ?? 'Portal Politeknik' }}
                    </p>
                    <p class="text-xs text-stone-500">Pendidikan Vokasi dan Industri</p>
                </div>
            </a>

            {{-- NAVIGASI DESKTOP --}}
            <nav class="hidden items-center gap-5 text-sm font-semibold text-stone-700 md:flex">
                <a href="#beranda" class="transition hover:text-red-900">Beranda</a>
                <a href="#mitra" class="transition hover:text-red-900">Mitra Industri</a>
                <a href="#magang" class="transition hover:text-red-900">Lowongan Magang</a>
                <a href="#berita" class="transition hover:text-red-900">Berita</a>
                <a href="#pengumuman" class="transition hover:text-red-900">Pengumuman</a>
                <a href="#program" class="transition hover:text-red-900">Program Studi</a>
                <a href="#fasilitas" class="transition hover:text-red-900">Fasilitas Kampus</a>

                <a href="{{ route('login') }}"
                   class="rounded-lg bg-red-900 px-4 py-2.5 text-white transition hover:bg-red-800">
                    Login
                </a>
            </nav>

            {{-- NAVIGASI MOBILE --}}
            <details class="group relative md:hidden">
                <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg border border-stone-200 text-2xl text-red-900 transition hover:bg-stone-100">
                    <span class="group-open:hidden">☰</span>
                    <span class="hidden group-open:inline">✕</span>
                </summary>

                <nav class="absolute right-0 top-14 z-50 w-64 rounded-xl border border-stone-200 bg-white p-3 shadow-xl">
                    <div class="flex flex-col gap-1 text-sm font-semibold text-stone-700">
                        <a href="#beranda" class="rounded-lg px-4 py-3 transition hover:bg-red-50 hover:text-red-900">
                            Beranda
                        </a>

                        <a href="#mitra" class="rounded-lg px-4 py-3 transition hover:bg-red-50 hover:text-red-900">
                            Mitra Industri
                        </a>

                        <a href="#magang" class="rounded-lg px-4 py-3 transition hover:bg-red-50 hover:text-red-900">
                            Lowongan Magang
                        </a>

                        <a href="#berita" class="rounded-lg px-4 py-3 transition hover:bg-red-50 hover:text-red-900">
                            Berita
                        </a>

                        <a href="#pengumuman" class="rounded-lg px-4 py-3 transition hover:bg-red-50 hover:text-red-900">
                            Pengumuman
                        </a>

                        <a href="#program" class="rounded-lg px-4 py-3 transition hover:bg-red-50 hover:text-red-900">
                            Program Studi
                        </a>

                        <a href="#fasilitas" class="rounded-lg px-4 py-3 transition hover:bg-red-50 hover:text-red-900">
                            Fasilitas Kampus
                        </a>

                        <a href="{{ route('login') }}"
                           class="mt-2 rounded-lg bg-red-900 px-4 py-3 text-center text-white transition hover:bg-red-800">
                            Login
                        </a>
                    </div>
                </nav>
            </details>

        </div>
    </header>

    <main>

        {{-- HERO --}}
        <section id="beranda" class="relative overflow-hidden bg-red-950">
            <div class="absolute inset-0">
                <img src="{{ asset('images/hero_campus_lab.jpg') }}"
                     alt="Suasana laboratorium kampus"
                     class="h-full w-full object-cover opacity-40">

                <div class="absolute inset-0 bg-gradient-to-r from-red-950 via-red-950/90 to-red-950/40"></div>
            </div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-5 py-20 md:grid-cols-2 md:py-28">
                <div class="max-w-2xl">
                    <span class="mb-5 inline-block rounded-full border border-amber-400/50 bg-amber-400/10 px-4 py-2 text-xs font-bold uppercase tracking-widest text-amber-300">
                        Pendidikan Vokasi
                    </span>

                    <h1 class="text-4xl font-extrabold leading-tight text-white md:text-5xl lg:text-6xl">
                        Membangun Talenta Vokasi Siap Kerja Bersama Industri
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-8 text-stone-200 md:text-lg">
                        {{ $institution->description ?? 'Mempersiapkan generasi terampil melalui pendidikan vokasi, pengalaman praktik, dan kolaborasi bersama dunia industri.' }}
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#magang"
                           class="rounded-lg bg-amber-500 px-6 py-3.5 font-bold text-stone-950 transition hover:bg-amber-400">
                            Lihat Lowongan Magang
                        </a>

                        <a href="#program"
                           class="rounded-lg border border-white/60 px-6 py-3.5 font-bold text-white transition hover:bg-white hover:text-red-950">
                            Jelajahi Program Studi
                        </a>
                    </div>
                </div>

                <div class="hidden md:block">
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-3 shadow-2xl backdrop-blur-sm">
                        <img src="{{ asset('images/facility_lab_ti.jpg') }}"
                             alt="Fasilitas laboratorium kampus"
                             class="h-80 w-full rounded-xl object-cover">
                    </div>
                </div>
            </div>
        </section>

        {{-- SAMBUTAN DIREKTUR --}}
        <section class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 md:grid-cols-2 md:py-20">
            <div class="overflow-hidden rounded-2xl bg-stone-200">
                <img src="{{ asset('images/director_portrait.jpg') }}"
                     alt="Sambutan direktur"
                     class="h-80 w-full object-cover">
            </div>

            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-amber-600">
                    Sambutan Direktur
                </p>

                <h2 class="mt-3 text-3xl font-extrabold text-red-950">
                    Mencetak Lulusan Terampil dan Kompeten
                </h2>

                <p class="mt-5 leading-8 text-stone-600">
                    {{ $institution->description ?? 'Kami berkomitmen menghadirkan pendidikan vokasi yang relevan dengan kebutuhan dunia kerja melalui pembelajaran praktik dan kerja sama industri.' }}
                </p>

                @if(!empty($institution?->institution_name))
                    <p class="mt-5 font-bold text-stone-900">
                        {{ $institution->institution_name }}
                    </p>
                @endif
            </div>
        </section>

        {{-- MITRA INDUSTRI --}}
        <section id="mitra" class="bg-white py-16 md:py-20">
            <div class="mx-auto max-w-7xl px-5">
                <div class="mb-10 text-center">
                    <p class="text-sm font-bold uppercase tracking-widest text-amber-600">
                        Kolaborasi Industri
                    </p>

                    <h2 class="mt-2 text-3xl font-extrabold text-red-950">
                        Mitra Industri Unggulan
                    </h2>

                    <p class="mt-3 text-stone-600">
                        Membangun hubungan dan peluang bersama dunia industri.
                    </p>
                </div>

                @if($partners->isNotEmpty())
                    <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-6">
                        @foreach($partners as $partner)
                            <div class="flex min-h-36 flex-col items-center justify-center rounded-xl border border-stone-200 bg-stone-50 p-5 text-center transition hover:-translate-y-1 hover:shadow-md">

                                @if($partner->logo)
                                    <img src="{{ Storage::disk('s3')->url( $partner->logo) }}"
                                         alt="Logo {{ $partner->company_name }}"
                                         class="mb-3 h-14 max-w-full object-contain">
                                @else
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-xl font-bold text-red-900">
                                        {{ strtoupper(substr($partner->company_name, 0, 1)) }}
                                    </div>
                                @endif

                                <h3 class="text-sm font-bold text-stone-800">
                                    {{ $partner->company_name }}
                                </h3>

                                @if($partner->industry)
                                    <p class="mt-1 text-xs text-stone-500">
                                        {{ $partner->industry }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-xl bg-stone-50 p-8 text-center text-stone-500">
                        Informasi mitra industri akan ditampilkan di sini.
                    </p>
                @endif
            </div>
        </section>

        {{-- LOWONGAN MAGANG --}}
        <section id="magang" class="bg-stone-100 py-16 md:py-20">
            <div class="mx-auto max-w-7xl px-5">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-amber-600">
                            Peluang Karier
                        </p>

                        <h2 class="mt-2 text-3xl font-extrabold text-red-950">
                            Lowongan Magang Terbaru
                        </h2>

                        <p class="mt-3 text-stone-600">
                            Temukan kesempatan belajar dan pengalaman kerja di industri.
                        </p>
                    </div>

                    <span class="rounded-full bg-red-100 px-4 py-2 text-sm font-bold text-red-900">
                        {{ $internships->count() }} Lowongan tersedia
                    </span>
                </div>

                @if($internships->isNotEmpty())
                    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($internships as $internship)
                            <article class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                    Dibuka
                                </span>

                                <h3 class="mt-5 text-xl font-bold text-red-950">
                                    {{ $internship->title }}
                                </h3>

                                <p class="mt-2 font-semibold text-stone-700">
                                    {{ $internship->partner->company_name ?? 'Mitra Industri' }}
                                </p>

                                <div class="mt-5 space-y-2 text-sm text-stone-600">
                                    <p>Lokasi: {{ $internship->location }}</p>
                                    <p>Kuota: {{ $internship->quota }} orang</p>

                                    <p>
                                        Batas pendaftaran:
                                        {{ \Illuminate\Support\Carbon::parse($internship->closing_date)->format('d M Y') }}
                                    </p>
                                </div>

                                <p class="mt-4 text-sm leading-6 text-stone-600">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($internship->description), 120) }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-xl bg-white p-8 text-center text-stone-500">
                        Belum ada lowongan magang yang sedang dibuka.
                    </p>
                @endif
            </div>
        </section>

        {{-- BERITA --}}
        <section id="berita" class="bg-white py-16 md:py-20">
            <div class="mx-auto max-w-7xl px-5">
                <div class="mb-10 text-center">
                    <p class="text-sm font-bold uppercase tracking-widest text-amber-600">
                        Informasi Kampus
                    </p>

                    <h2 class="mt-2 text-3xl font-extrabold text-red-950">
                        Berita Kampus
                    </h2>

                    <p class="mt-3 text-stone-600">
                        Kabar dan kegiatan terbaru dari lingkungan kampus.
                    </p>
                </div>

                @if($news->isNotEmpty())
                    <div class="grid gap-6 md:grid-cols-3">
                        @foreach($news as $item)
                            <article class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

                                @if($item->image)
                                    <img src="{{ Storage::disk('s3')->url( $item->image) }}"
                                         alt="{{ $item->title }}"
                                         class="h-52 w-full object-cover">
                                @else
                                    <img src="{{ asset('images/news_workshop.jpg') }}"
                                         alt="Kegiatan kampus"
                                         class="h-52 w-full object-cover">
                                @endif

                                <div class="p-6">
                                    @if($item->category)
                                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">
                                            {{ $item->category }}
                                        </span>
                                    @endif

                                    <h3 class="mt-3 text-lg font-bold leading-snug text-red-950">
                                        {{ $item->title }}
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-stone-600">
                                        {{ \Illuminate\Support\Str::limit($item->excerpt ?: strip_tags($item->content), 130) }}
                                    </p>

                                    @if($item->published_at)
                                        <p class="mt-4 text-xs text-stone-400">
                                            {{ $item->published_at->format('d M Y') }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-xl bg-stone-50 p-8 text-center text-stone-500">
                        Belum ada berita yang dipublikasikan.
                    </p>
                @endif
            </div>
        </section>

        {{-- PENGUMUMAN --}}
        <section id="pengumuman" class="scroll-mt-24 bg-red-950 py-16 text-white md:py-20">
            <div class="mx-auto max-w-7xl px-5">
                <div class="mb-10">
                    <p class="text-sm font-bold uppercase tracking-widest text-amber-400">
                        Informasi Penting
                    </p>

                    <h2 class="mt-2 text-3xl font-extrabold">
                        Pengumuman
                    </h2>
                </div>

                @if($announcements->isNotEmpty())
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach($announcements as $announcement)
                            <article class="rounded-xl border border-white/15 bg-white/10 p-6">

                                @if($announcement->category)
                                    <p class="text-xs font-bold uppercase tracking-wider text-amber-300">
                                        {{ $announcement->category }}
                                    </p>
                                @endif

                                <h3 class="mt-2 text-lg font-bold">
                                    {{ $announcement->title }}
                                </h3>

                                <p class="mt-3 text-sm leading-6 text-stone-200">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 150) }}
                                </p>

                                @if($announcement->published_at)
                                    <p class="mt-4 text-xs text-stone-400">
                                        {{ $announcement->published_at->format('d M Y') }}
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-xl border border-white/15 bg-white/10 p-8 text-center text-stone-300">
                        Belum ada pengumuman yang dipublikasikan.
                    </p>
                @endif
            </div>
        </section>

        {{-- PROGRAM STUDI --}}
        <section id="program" class="bg-stone-100 py-16 md:py-20">
            <div class="mx-auto max-w-7xl px-5">
                <div class="mb-10 text-center">
                    <p class="text-sm font-bold uppercase tracking-widest text-amber-600">
                        Pendidikan
                    </p>

                    <h2 class="mt-2 text-3xl font-extrabold text-red-950">
                        Program Studi
                    </h2>

                    <p class="mt-3 text-stone-600">
                        Pilihan program pendidikan untuk mengembangkan kompetensi.
                    </p>
                </div>

                @if($studyPrograms->isNotEmpty())
                    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($studyPrograms as $program)
                            <article class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

                                @if($program->image)
                                    <img src="{{ Storage::disk('s3')->url( $program->image) }}"
                                         alt="{{ $program->name }}"
                                         class="h-48 w-full object-cover">
                                @else
                                    <img src="{{ asset('images/facility_lab_ti.jpg') }}"
                                         alt="Program studi"
                                         class="h-48 w-full object-cover">
                                @endif

                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-red-950">
                                        {{ $program->name }}
                                    </h3>

                                    @if($program->degree_level)
                                        <p class="mt-2 text-sm font-semibold text-amber-600">
                                            {{ $program->degree_level }}
                                        </p>
                                    @endif

                                    <p class="mt-3 text-sm leading-6 text-stone-600">
                                        {{ \Illuminate\Support\Str::limit($program->description ?: 'Informasi program studi akan segera diperbarui.', 130) }}
                                    </p>

                                    @if($program->accreditation)
                                        <p class="mt-4 text-xs text-stone-500">
                                            Akreditasi: {{ $program->accreditation }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-xl bg-white p-8 text-center text-stone-500">
                        Informasi program studi akan ditampilkan di sini.
                    </p>
                @endif
            </div>
        </section>

        {{-- FASILITAS KAMPUS --}}
        <section id="fasilitas" class="scroll-mt-24 bg-white py-16 md:py-20">
            <div class="mx-auto max-w-7xl px-5">
                <div class="mb-10 text-center">
                    <p class="text-sm font-bold uppercase tracking-widest text-amber-600">
                        Sarana Pembelajaran
                    </p>

                    <h2 class="mt-2 text-3xl font-extrabold text-red-950">
                        Fasilitas Kampus
                    </h2>
                </div>

                @if($facilities->isNotEmpty())
                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach($facilities as $facility)
                            <article class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

                                @if($facility->image)
                                    <img src="{{ Storage::disk('s3')->url( $facility->image) }}"
                                         alt="{{ $facility->name }}"
                                         class="h-64 w-full object-cover">
                                @else
                                    <img src="{{ asset('images/facility_workshop.jpg') }}"
                                         alt="Fasilitas kampus"
                                         class="h-64 w-full object-cover">
                                @endif

                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-red-950">
                                        {{ $facility->name }}
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-stone-600">
                                        {{ \Illuminate\Support\Str::limit($facility->description ?: 'Fasilitas pendukung kegiatan pembelajaran.', 150) }}
                                    </p>

                                    @if($facility->location)
                                        <p class="mt-3 text-sm text-stone-500">
                                            Lokasi: {{ $facility->location }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="rounded-xl bg-stone-50 p-8 text-center text-stone-500">
                        Informasi fasilitas kampus akan ditampilkan di sini.
                    </p>
                @endif
            </div>
        </section>

    </main>

    {{-- FOOTER --}}
    <footer class="bg-stone-950 text-stone-300">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-3">

            <div>
                <h2 class="text-xl font-extrabold text-white">
                    {{ $institution->institution_name ?? 'Portal Politeknik' }}
                </h2>

                <p class="mt-4 text-sm leading-7 text-stone-400">
                    {{ $institution->description ?? 'Portal informasi pendidikan vokasi, mitra industri, dan peluang magang.' }}
                </p>
            </div>

            <div>
                <h3 class="font-bold text-white">Navigasi</h3>

                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="#beranda" class="hover:text-amber-400">Beranda</a></li>
                    <li><a href="#mitra" class="hover:text-amber-400">Mitra Industri</a></li>
                    <li><a href="#magang" class="hover:text-amber-400">Lowongan Magang</a></li>
                    <li><a href="#berita" class="hover:text-amber-400">Berita Kampus</a></li>
                    <li><a href="#pengumuman" class="hover:text-amber-400">Pengumuman</a></li>
                    <li><a href="#program" class="hover:text-amber-400">Program Studi</a></li>
                    <li><a href="#fasilitas" class="hover:text-amber-400">Fasilitas Kampus</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-white">Kontak Institusi</h3>

                <ul class="mt-4 space-y-3 text-sm text-stone-400">
                    @if(!empty($institution?->address))
                        <li>{{ $institution->address }}</li>
                    @endif

                    @if(!empty($institution?->phone))
                        <li>{{ $institution->phone }}</li>
                    @endif

                    @if(!empty($institution?->email))
                        <li>{{ $institution->email }}</li>
                    @endif

                    @if(!empty($institution?->website))
                        <li>
                            <a href="{{ $institution->website }}"
                               target="_blank"
                               rel="noopener"
                               class="hover:text-amber-400">
                                {{ $institution->website }}
                            </a>
                        </li>
                    @endif

                    @if(empty($institution?->address) && empty($institution?->phone) && empty($institution?->email))
                        <li>Informasi kontak belum tersedia.</li>
                    @endif
                </ul>
            </div>

        </div>

        <div class="border-t border-white/10 px-5 py-5 text-center text-xs text-stone-500">
            &copy; {{ date('Y') }}
            {{ $institution->institution_name ?? 'Portal Institusi Politeknik' }}.
            Hak cipta dilindungi.
        </div>
    </footer>

</body>
</html>