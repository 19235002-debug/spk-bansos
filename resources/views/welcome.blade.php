<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ setting('app_name', 'SPK Bansos RT') }} - {{ setting('institution_name', 'Pengurus RT') }}</title>
    @if(setting('favicon') && file_exists(public_path(setting('favicon'))))
        <link rel="icon" href="{{ asset(setting('favicon')) }}" type="image/x-icon">
    @endif

    <!-- Fonts: Inter / Figtree -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased bg-slate-50 text-slate-800 selection:bg-indigo-600 selection:text-white min-h-screen flex flex-col justify-between overflow-x-hidden"
    x-data="{ mobileMenu: false }">

    <!-- Navigation Header -->
    <header
        class="sticky top-0 z-50 bg-white border-b border-slate-200/90 shadow-xs transition duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3.5 group">
                @if(setting('app_logo') && file_exists(public_path(setting('app_logo'))))
                    <img src="{{ asset(setting('app_logo')) }}" alt="Logo" class="h-11 w-auto object-contain">
                @else
                    <div
                        class="w-11 h-11 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-black text-xl shadow-md shadow-indigo-500/25 group-hover:scale-105 transition">
                        {{ strtoupper(substr(setting('app_name', 'SPK'), 0, 1)) }}
                    </div>
                @endif
                <div>
                    <span
                        class="font-black text-base sm:text-lg text-slate-900 tracking-tight leading-tight block group-hover:text-indigo-600 transition">
                        {{ setting('app_name', 'SPK BANSOS RT') }}
                    </span>
                    <span class="text-xs text-indigo-600 font-semibold block capitalize">
                        {{ \Illuminate\Support\Str::title(setting('institution_name', 'Pengurus RT 011/04 Kelurahan Jelambar')) }}
                    </span>
                </div>
            </a>

            <!-- Desktop Nav Links (Simpel, Ringkas, & Lega) -->
            <nav class="hidden lg:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#alur" class="hover:text-indigo-600 transition py-1">Alur</a>
                <a href="#kriteria" class="hover:text-indigo-600 transition py-1">Kriteria</a>
                <a href="#syarat" class="hover:text-indigo-600 transition py-1">Syarat</a>
                <a href="#jadwal" class="hover:text-indigo-600 transition py-1">Jadwal</a>
                <a href="#faq" class="hover:text-indigo-600 transition py-1">FAQ</a>
            </nav>

            <!-- Action Buttons -->
            <div class="hidden sm:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl transition shadow-md shadow-indigo-600/25 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-4 py-2.5 text-slate-700 hover:text-indigo-600 font-bold text-sm rounded-xl transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl transition shadow-md shadow-indigo-600/25 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Daftar Warga
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Toggle -->
            <div class="flex items-center lg:hidden">
                <button @click="mobileMenu = !mobileMenu" type="button"
                    class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none"
                    aria-label="Toggle menu">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div x-show="mobileMenu" x-transition.origin.top
            class="lg:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-6 space-y-2 shadow-lg">
            <a @click="mobileMenu = false" href="#alur"
                class="block px-3 py-2 rounded-lg text-slate-700 font-semibold hover:bg-indigo-50 hover:text-indigo-600 transition">Alur
                Pendaftaran</a>
            <a @click="mobileMenu = false" href="#kriteria"
                class="block px-3 py-2 rounded-lg text-slate-700 font-semibold hover:bg-indigo-50 hover:text-indigo-600 transition">Kriteria
                Penilaian</a>
            <a @click="mobileMenu = false" href="#syarat"
                class="block px-3 py-2 rounded-lg text-slate-700 font-semibold hover:bg-indigo-50 hover:text-indigo-600 transition">Syarat
                & Dokumen</a>
            <a @click="mobileMenu = false" href="#jadwal"
                class="block px-3 py-2 rounded-lg text-slate-700 font-semibold hover:bg-indigo-50 hover:text-indigo-600 transition">Jadwal</a>
            <a @click="mobileMenu = false" href="#faq"
                class="block px-3 py-2 rounded-lg text-slate-700 font-semibold hover:bg-indigo-50 hover:text-indigo-600 transition">FAQ</a>

            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="w-full text-center py-2.5 bg-indigo-600 text-white font-bold text-sm rounded-xl">Buka
                        Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="w-full text-center py-2.5 bg-slate-100 text-slate-800 font-bold text-sm rounded-xl">Masuk
                        Akun</a>
                    <a href="{{ route('register') }}"
                        class="w-full text-center py-2.5 bg-indigo-600 text-white font-bold text-sm rounded-xl shadow-md">Daftar
                        Warga</a>
                @endauth
            </div>
        </div>
    </header>

    @include('landing.hero')
    @include('landing.alur')
    @include('landing.kriteria')
    @include('landing.cara-kerja')
    @include('landing.syarat')
    @include('landing.jadwal')
    @include('landing.faq')
    @include('landing.cta')
    @include('landing.footer')

</body>

</html>