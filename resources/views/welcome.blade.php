@extends('layouts.app')

@section('title', 'Portal Edukasi Pahlawan Nasional Sulawesi Selatan')

@section('content')
<section class="home-stage">
    <div class="archival-grid" aria-hidden="true"></div>

    <div class="px-5 text-center max-w-3xl mx-auto mb-4 relative z-[2]">
        <div class="flex items-center justify-center gap-3 text-[#7b786d] mb-2">
            <span class="mono text-[0.65rem] tracking-[0.2em] uppercase">+ ARSIP SEJARAH · DINAS SOSIAL SULSEL +</span>
        </div>
        <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-medium italic text-[#33291a] leading-[1.08] tracking-tight">
            Jejak Pahlawan Nasional &amp; Pejuang Sulawesi Selatan
        </h1>
        <p class="text-sm sm:text-base text-[#5a574c] mt-2 max-w-xl mx-auto">
            Jelajahi kronologi perjuangan dari masa kerajaan hingga era kemerdekaan melalui arsip interaktif, linimasa sejarah, dan peta ziarah.
        </p>
    </div>

    <div class="sbar">
        <input
            id="q"
            type="search"
            placeholder="Cari nama tokoh atau daerah asal (mis. Gowa, Bone, Luwu, M. Jusuf)…"
            aria-label="Cari nama pahlawan"
            autocomplete="off"
        >
        <span id="sn" class="sans text-[#7b786d] shrink-0"></span>
    </div>

    <div class="strip-filters" role="group" aria-label="Filter kategori pahlawan">
        <button type="button" class="strip-filter-pill sans active" data-filter="all">Semua ({{ $heroes->count() }})</button>
        <button type="button" class="strip-filter-pill sans" data-filter="nasional">Pahlawan Nasional</button>
        <button type="button" class="strip-filter-pill sans" data-filter="daerah">Tokoh Daerah</button>
        <button type="button" class="strip-filter-pill sans" data-filter="calon">Kajian TP2GD</button>
    </div>

    <div class="strip-shell">
        <button type="button" id="strip-prev" class="strip-nav-btn prev" aria-label="Geser ke tokoh sebelumnya">
            ←
        </button>

        <div class="strip" id="strip" aria-label="Galeri Linimasa Pahlawan Sulawesi Selatan">
            @foreach ($heroes as $index => $hero)
                <a
                    class="it"
                    href="{{ route('heroes.show', $hero->slug) }}"
                    data-s="{{ strtolower($hero->nama . ' ' . $hero->gelar_singkat . ' ' . $hero->asal_daerah . ' ' . $hero->kategori) }}"
                    data-category="{{ $hero->kategori }}"
                    data-category-label="{{ $hero->kategori_label }}"
                    data-name="{{ $hero->nama }}"
                    data-region="{{ $hero->asal_daerah }}"
                    data-year="{{ $hero->tahun_penanda }}"
                    style="--k: {{ $hero->ukuran_strip }}; --i: {{ $index }};"
                >
                    <div class="it-frame">
                        <span class="it-year-badge mono">{{ $hero->tahun_penanda }}</span>
                        <img
                            src="{{ $hero->foto_url }}"
                            alt="Potret {{ $hero->nama }}"
                            loading="lazy"
                        >
                    </div>
                    <span class="it-name sans">{{ $hero->nama }}</span>
                    <span class="it-meta">{{ $hero->asal_daerah }}</span>
                </a>
            @endforeach
        </div>

        <button type="button" id="strip-next" class="strip-nav-btn next" aria-label="Geser ke tokoh berikutnya">
            →
        </button>
    </div>

    @php
        $firstHero = $heroes->first();
    @endphp
    @if ($firstHero)
        <div class="spotlight-hud" aria-live="polite">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span id="active-hero-year" class="mono text-xs px-2 py-0.5 bg-[#33291a] text-[#fbfaf5]">{{ $firstHero->tahun_penanda }}</span>
                    <span id="active-hero-meta" class="sans text-[#7b786d] truncate">{{ $firstHero->asal_daerah }} · {{ $firstHero->kategori_label }}</span>
                </div>
                <p id="active-hero-name" class="text-xl sm:text-2xl font-semibold text-[#33291a] truncate mt-0.5 mb-0">
                    {{ $firstHero->nama }}
                </p>
            </div>
            <a id="active-hero-link" href="{{ route('heroes.show', $firstHero->slug) }}" class="editorial-btn-solid sans shrink-0 active:scale-[0.97]">
                Buka Biografi →
            </a>
        </div>
    @endif

    <div class="range" aria-hidden="true">
        <span class="mono text-sm sm:text-base">{{ $minYear }}</span>
        <i class="rl"><b id="mk"></b></i>
        <span id="range-current-year" class="serif-title font-semibold text-[#33291a]">{{ $firstHero?->tahun_penanda ?? $minYear }}</span>
        <i class="rl opacity-40"></i>
        <span class="mono text-sm sm:text-base">{{ $maxYear }}</span>
    </div>

    <p class="sans hint">Geser atau seret potret untuk menjelajah · gulir ke bawah untuk linimasa sejarah</p>
</section>

{{-- Vertical Scroll-Driven History Timeline (GSAP ScrollTrigger) --}}
@php
    $step = max(1, (int) floor($heroes->count() / 6));
    $timelineHeroes = $heroes->values()->filter(fn ($h, $i) => $i % $step === 0)->take(6);
@endphp
@if ($timelineHeroes->isNotEmpty())
    <section class="timeline-section border-t border-[#d6d3c5]" id="linimasa">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="mono text-[0.68rem] tracking-[0.22em] text-[#7b786d] uppercase">+ KRONOLOGI ARSIP · {{ $minYear }} — {{ $maxYear }} +</p>
            <h2 class="text-3xl sm:text-5xl font-medium italic text-[#33291a] mt-2">
                Linimasa Perjuangan Sulawesi Selatan
            </h2>
            <p class="text-base text-[#5a574c] mt-2">
                Setiap era membawa kisah keteguhan dari Gowa, Bone, Luwu, Toraja, hingga medan diplomasi dan kemerdekaan nasional.
            </p>
        </div>

        <div class="timeline-track">
            <div class="timeline-axis" aria-hidden="true"></div>

            @foreach ($timelineHeroes as $idx => $tHero)
                @php
                    $isEven = $idx % 2 === 0;
                @endphp
                <article class="timeline-item">
                    <span class="timeline-node" aria-hidden="true"></span>

                    <div class="{{ $isEven ? 'md:order-1' : 'md:order-2' }} relative">
                        <div class="timeline-year {{ $isEven ? 'md:text-right' : 'md:text-left' }} mb-[-18px] sm:mb-[-26px] relative z-[1]">
                            {{ $tHero->tahun_penanda }}
                        </div>
                        <a href="{{ route('heroes.show', $tHero->slug) }}" class="block max-w-xs {{ $isEven ? 'md:ml-auto' : 'md:mr-auto' }} relative z-[2] group">
                            <div class="timeline-photo-frame transition group-hover:border-[#33291a]">
                                <img
                                    src="{{ $tHero->foto_url }}"
                                    alt="Arsip {{ $tHero->nama }}"
                                    class="w-full aspect-[3/4] object-cover object-top"
                                    style="filter: sepia(14%) contrast(1.04);"
                                    loading="lazy"
                                >
                                <div class="mt-2.5 flex items-center justify-between gap-2">
                                    <span class="mono text-[0.62rem] text-[#7b786d] uppercase">{{ $tHero->asal_daerah }}</span>
                                    <span class="sans text-[0.55rem] text-[#33291a]">Arsip #{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="timeline-copy {{ $isEven ? 'md:order-2 md:text-left' : 'md:order-1 md:text-right' }}">
                        <div class="inline-flex items-center gap-2 mb-2">
                            <span class="sans px-2.5 py-0.5 border border-[#d6d3c5] bg-[#fbfaf5] text-[#33291a] text-[0.58rem]">
                                {{ $tHero->kategori_label }}
                            </span>
                            <span class="mono text-xs text-[#7b786d]">{{ $tHero->tahun_penanda }}</span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-semibold text-[#33291a] leading-tight">
                            {{ $tHero->nama }}
                        </h3>
                        <p class="text-sm italic text-[#7b786d] mt-1">{{ $tHero->gelar_singkat }}</p>
                        <p class="text-base text-[#3b3830] mt-3 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($tHero->ringkasan, 180) }}
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('heroes.show', $tHero->slug) }}" class="editorial-btn sans active:scale-[0.98]">
                                Telusuri Biografi →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('heroes.index') }}" class="editorial-btn-solid sans active:scale-[0.98]">
                Lihat Seluruh {{ $heroes->count() }} Tokoh di Direktori →
            </a>
        </div>
    </section>
@endif

{{-- Asymmetric 1+2 Bento Hub --}}
<section class="max-w-5xl mx-auto w-full px-5 mt-14 pb-8">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 border-t border-[#d6d3c5] pt-10">
        <div class="md:col-span-5 border border-[#33291a]/25 bg-[#fbfaf5] p-6 sm:p-7 flex flex-col justify-between rv">
            <div>
                <p class="mono text-[0.65rem] tracking-[0.16em] text-[#8b3a2b] uppercase">00 · Evaluasi Pengetahuan</p>
                <h2 class="text-2xl sm:text-3xl italic font-medium text-[#33291a] mt-2 leading-snug">
                    Kuis Umum Sejarah Pahlawan Sulawesi Selatan
                </h2>
                <p class="text-base text-[#5a574c] mt-3">
                    Uji pemahaman Anda sebelum atau sesudah menjelajah arsip, dan raih sertifikat digital PDF resmi.
                </p>
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                @if ($overallQuiz)
                    <a href="{{ route('quiz.show', $overallQuiz->slug) }}" class="editorial-btn-solid sans active:scale-[0.98]">
                        Mulai Kuis Umum
                    </a>
                @endif
                <a href="{{ route('quiz.index') }}" class="editorial-btn sans active:scale-[0.98]">
                    Semua Paket Kuis
                </a>
            </div>
        </div>

        <div class="md:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('heroes.index') }}" class="border border-[#d6d3c5] bg-[#fbfaf5] p-5 hover:border-[#33291a] active:scale-[0.99] transition block rv">
                <span class="mono text-[0.65rem] text-[#7b786d]">01 · ARSIP LENGKAP</span>
                <h3 class="text-xl font-semibold text-[#33291a] mt-1.5">Direktori Pahlawan &amp; Daerah</h3>
                <p class="text-sm text-[#5a574c] mt-1.5">Jelajahi 14 Pahlawan Nasional termasuk M. Jusuf (2026), tokoh daerah, dan galeri arsip.</p>
            </a>

            <a href="{{ route('map.index') }}" class="border border-[#d6d3c5] bg-[#fbfaf5] p-5 hover:border-[#33291a] active:scale-[0.99] transition block rv">
                <span class="mono text-[0.65rem] text-[#7b786d]">02 · GEOSPASIAL ZIARAH</span>
                <h3 class="text-xl font-semibold text-[#33291a] mt-1.5">Peta Makam &amp; Situs Sejarah</h3>
                <p class="text-sm text-[#5a574c] mt-1.5">Peta interaktif TMP Panaikang, Katangka, Toraja, Luwu, Takalar hingga Bulukumba.</p>
            </a>

            <a href="{{ route('tp2gd.index') }}" class="border border-[#d6d3c5] bg-[#fbfaf5] p-5 hover:border-[#33291a] active:scale-[0.99] transition block rv">
                <span class="mono text-[0.65rem] text-[#7b786d]">03 · LAYANAN USULAN GELAR</span>
                <h3 class="text-xl font-semibold text-[#33291a] mt-1.5">Portal Informasi TP2GD</h3>
                <p class="text-sm text-[#5a574c] mt-1.5">Alur pengusulan Pahlawan Nasional dari daerah serta unduhan panduan &amp; templat PDF.</p>
            </a>

            <a href="{{ route('contributions.create') }}" class="border border-[#d6d3c5] bg-[#fbfaf5] p-5 hover:border-[#33291a] active:scale-[0.99] transition block rv">
                <span class="mono text-[0.65rem] text-[#7b786d]">04 · PARTISIPASI PUBLIK</span>
                <h3 class="text-xl font-semibold text-[#33291a] mt-1.5">Kirim Arsip &amp; Glosarium</h3>
                <p class="text-sm text-[#5a574c] mt-1.5">Sumbangkan foto atau catatan keluarga untuk verifikasi Dinsos dan pelajari istilah lokal.</p>
            </a>
        </div>
    </div>
</section>
@endsection
