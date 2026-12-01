<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Berita Terkini Hari Ini') - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 font-sans antialiased">

    {{-- ================= TOP BAR ================= --}}
    <div class="bg-slate-900 text-xs text-slate-300">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2">
            <span class="flex items-center gap-1.5">
                <x-icon name="calendar" class="size-4" /> {{ now()->translatedFormat('l, d F Y') }}
            </span>
            <a href="{{ route('login') }}" class="flex items-center gap-1.5 hover:text-white">
                <x-icon name="user" class="size-4" /> Admin
            </a>
        </div>
    </div>

    {{-- ================= HEADER + NAVIGASI ================= --}}
    <header x-data="{ menuOpen: false }" class="sticky top-0 z-30 bg-base-100 shadow-sm">
        <div class="navbar mx-auto max-w-7xl px-4 py-3">
            <div class="navbar-start gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br from-secondary to-primary text-white">
                        <x-icon name="newspaper" class="size-5" />
                    </span>
                    <span class="text-xl font-extrabold tracking-tight">Portal<span class="text-primary">Berita</span></span>
                </a>
            </div>
            <div class="navbar-end gap-2">
                <a href="{{ route('login') }}" class="btn btn-primary btn-soft btn-sm hidden md:inline-flex">
                    <x-icon name="user" class="size-4" /> Masuk Admin
                </a>
                <button @click="menuOpen = !menuOpen" class="btn btn-text btn-square md:hidden" aria-label="Menu">
                    <x-icon name="menu" class="size-6" x-show="!menuOpen" />
                    <x-icon name="x-mark" class="size-6" x-show="menuOpen" x-cloak />
                </button>
            </div>
        </div>

        {{-- Menu kategori --}}
        <nav class="bg-primary">
            <div :class="menuOpen ? 'block' : 'hidden'" class="mx-auto max-w-7xl px-4 md:block">
                <ul class="flex flex-col py-2 text-sm font-semibold text-primary-content md:flex-row md:items-center md:gap-1 md:py-0">
                    <li>
                        <a href="{{ route('home') }}"
                           class="flex items-center gap-1.5 px-3 py-3 hover:bg-black/15 {{ request()->routeIs('home') ? 'bg-black/20' : '' }}">
                            <x-icon name="home" class="size-4" /> Beranda
                        </a>
                    </li>
                    @foreach ($navCategories as $navCategory)
                        <li>
                            <a href="{{ route('news.category', $navCategory) }}"
                               class="block px-3 py-3 hover:bg-black/15 {{ request()->is('kategori/' . $navCategory->slug) ? 'bg-black/20' : '' }}">
                                {{ $navCategory->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8">
        @yield('content')
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="mt-12 bg-slate-900 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-3">
            <div>
                <p class="flex items-center gap-2 text-lg font-extrabold text-white">
                    <x-icon name="newspaper" class="size-5" /> PortalBerita
                </p>
                <p class="mt-3 text-sm">Portal berita sederhana yang dibangun dengan Laravel, Tailwind CSS, FlyonUI, dan Alpine.js.</p>
            </div>
            <div>
                <p class="mb-3 text-sm font-bold text-white uppercase">Kategori</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($navCategories as $navCategory)
                        <li><a href="{{ route('news.category', $navCategory) }}" class="hover:text-white">{{ $navCategory->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="mb-3 text-sm font-bold text-white uppercase">Tentang</p>
                <p class="text-sm">Program Studi Ilmu Komputer<br>Mata Kuliah Framework Programming</p>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs">&copy; {{ date('Y') }} PortalBerita. Dibuat dengan Laravel.</div>
    </footer>

</body>
</html>
