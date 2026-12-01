<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-900 p-4 font-sans antialiased">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="inline-flex size-12 items-center justify-center rounded-xl bg-gradient-to-br from-secondary to-primary text-white">
                <x-icon name="newspaper" class="size-6" />
            </span>
            <h1 class="mt-3 text-2xl font-extrabold text-white">PortalBerita</h1>
            <p class="text-sm text-slate-400">Masuk untuk mengelola berita</p>
        </div>

        <div class="card shadow-2xl">
            <div class="card-body gap-4 p-6 sm:p-8">
                @if ($errors->any())
                    <div class="alert alert-error">
                        <x-icon name="warning" class="size-5" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="label-text font-semibold">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="input @error('email') is-invalid @enderror" placeholder="admin@portalberita.test">
                    </div>
                    <div>
                        <label for="password" class="label-text font-semibold">Password</label>
                        <input id="password" type="password" name="password" required
                               class="input @error('password') is-invalid @enderror" placeholder="••••••••">
                    </div>
                    <label class="flex cursor-pointer items-center gap-2 text-sm">
                        <input type="checkbox" name="remember" value="1" class="checkbox checkbox-sm">
                        Ingat saya
                    </label>
                    <button type="submit" class="btn btn-primary btn-block">
                        <x-icon name="lock" class="size-4" /> Masuk
                    </button>
                </form>

                <p class="text-center text-xs text-base-content/60">
                    Akun demo: admin@portalberita.test / password
                </p>
            </div>
        </div>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('home') }}" class="text-slate-300 hover:text-white">&larr; Kembali ke beranda</a>
        </p>
    </div>
</body>
</html>
