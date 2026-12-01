<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Edukasi Pahlawan Nasional Sulawesi Selatan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php
    $accentColor = trim($__env->yieldContent('accent_color'));
@endphp
<body
    x-data="{ mobileNav: false }"
    @if ($accentColor !== '')
        style="--ac: {{ $accentColor }}; --c: {{ $accentColor }}; background: color-mix(in srgb, {{ $accentColor }} 9%, #f6f3ea);"
    @endif
>
    <div id="scroll-progress" class="scroll-progress" aria-hidden="true"></div>
    <header>
        <nav class="site-nav" aria-label="Navigasi Utama">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    class="lg:hidden border border-current/40 px-2.5 py-1 text-xs sans"
                    @click="mobileNav = !mobileNav"
                    aria-label="Buka Menu"
                >
                    Menu
                </button>
                <div class="hidden lg:flex site-nav-links">
                    <a class="sans {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    <a class="sans {{ request()->routeIs('heroes.*') ? 'active' : '' }}" href="{{ route('heroes.index') }}">Direktori</a>
                    <a class="sans {{ request()->routeIs('map.*') ? 'active' : '' }}" href="{{ route('map.index') }}">Peta Situs</a>
                    <a class="sans {{ request()->routeIs('quiz.*') ? 'active' : '' }}" href="{{ route('quiz.index') }}">Kuis</a>
                </div>
            </div>

            <a class="site-logo" href="{{ route('home') }}">Pahlawan Sulsel</a>

            <div class="rw">
                <div class="hidden lg:flex site-nav-links">
                    <a class="sans {{ request()->routeIs('tp2gd.*') ? 'active' : '' }}" href="{{ route('tp2gd.index') }}">TP2GD</a>
                    <a class="sans {{ request()->routeIs('contributions.*') ? 'active' : '' }}" href="{{ route('contributions.create') }}">Kontribusi</a>
                    <a class="sans {{ request()->routeIs('glossary.*') ? 'active' : '' }}" href="{{ route('glossary.index') }}">Glosarium</a>
                    <a class="sans {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a>
                </div>
                <button id="mu" type="button" title="Musik ambien & efek suara" aria-label="Musik dan suara interaktif">♪</button>
            </div>
        </nav>

        <div
            x-show="mobileNav"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.outside="mobileNav = false"
            data-lenis-prevent
            class="lg:hidden fixed top-[60px] left-0 right-0 z-30 bg-[#f6f3ea]/95 backdrop-blur-md border-b border-[#d6d3c5] px-5 py-5 shadow-lg max-h-[calc(100svh-60px)] overflow-y-auto"
            style="display: none;"
        >
            <div class="grid grid-cols-2 gap-2.5">
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('home') }}">Beranda</a>
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('heroes.index') }}">Direktori Pahlawan</a>
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('map.index') }}">Peta Makam & Situs</a>
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('quiz.index') }}">Kuis Interaktif</a>
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('tp2gd.index') }}">Portal TP2GD</a>
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('contributions.create') }}">Kontribusi Arsip</a>
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('glossary.index') }}">Glosarium Daerah</a>
                <a class="sans py-2.5 px-3 border border-[#d6d3c5]/80 bg-[#fbfaf5] active:scale-[0.98] transition" href="{{ route('about') }}">Tentang Portal</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
