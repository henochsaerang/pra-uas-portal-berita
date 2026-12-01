<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 font-sans antialiased" x-data="{ sidebarOpen: false }">

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" x-transition.opacity
         class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

    <div class="flex min-h-screen">
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 start-0 z-40 flex w-64 flex-col bg-slate-900 text-slate-300 transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
                <div class="flex size-9 items-center justify-center rounded-lg bg-gradient-to-br from-secondary to-primary text-white">
                    <x-icon name="newspaper" class="size-5" />
                </div>
                <span class="text-lg font-extrabold text-white">Portal Berita</span>
            </div>

            @php
                $menus = [
                    ['admin.dashboard', 'Dashboard', 'dashboard'],
                    ['admin.categories.index', 'Kategori', 'tag'],
                    ['admin.posts.index', 'Berita', 'newspaper'],
                ];
            @endphp

            <ul class="menu w-full flex-1 gap-1 px-3 py-6">
                <li class="menu-title text-xs tracking-wider text-slate-500 uppercase">Menu</li>
                @foreach ($menus as [$route, $label, $icon])
                    @php $active = request()->routeIs(str_replace('.index', '.*', $route)); @endphp
                    <li>
                        <a href="{{ route($route) }}"
                           class="{{ $active ? 'bg-secondary text-secondary-content shadow-lg' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <x-icon :name="$icon" class="size-5" />
                            {{ $label }}
                        </a>
                    </li>
                @endforeach

                <li class="menu-title mt-4 text-xs tracking-wider text-slate-500 uppercase">Lainnya</li>
                <li>
                    <a href="{{ route('home') }}" target="_blank" class="text-slate-300 hover:bg-white/10 hover:text-white">
                        <x-icon name="arrow-right" class="size-5" /> Lihat Website
                    </a>
                </li>
            </ul>

            <div class="border-t border-white/10 p-4 text-xs text-slate-500">
                Framework Programming<br>Pertemuan 12 &amp; 13
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="navbar sticky top-0 z-20 border-b border-base-300/60 bg-base-100/90 px-4 backdrop-blur lg:px-8">
                <div class="navbar-start gap-2">
                    <button @click="sidebarOpen = true" class="btn btn-text btn-square lg:hidden" aria-label="Menu">
                        <x-icon name="menu" class="size-6" />
                    </button>
                    <h1 class="text-lg font-bold">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="navbar-end">
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="btn btn-text gap-2 px-2">
                            <span class="avatar avatar-placeholder">
                                <span class="size-8 rounded-full bg-secondary/15 text-sm font-bold text-secondary">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            </span>
                            <span class="hidden text-sm font-semibold sm:block">{{ auth()->user()->name }}</span>
                            <x-icon name="chevron-down" class="size-4 opacity-60" />
                        </button>

                        <div x-show="open" x-cloak @click.outside="open = false" x-transition
                             class="card absolute end-0 mt-2 w-52 shadow-xl ring-1 ring-base-content/10">
                            <ul class="menu w-full">
                                <li class="menu-title text-xs">{{ auth()->user()->email }}</li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2 text-error">
                                            <x-icon name="logout" class="size-4" /> Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                         class="alert alert-success mb-6">
                        <x-icon name="check-circle" class="size-5" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error mb-6">
                        <x-icon name="warning" class="size-5" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
