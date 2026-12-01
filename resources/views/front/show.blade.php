@extends('layouts.front')

@section('title', $post->title)

@section('content')
    <div class="grid gap-8 lg:grid-cols-3">

        {{-- ================= ISI BERITA ================= --}}
        <article class="lg:col-span-2">
            <div class="breadcrumbs mb-4 text-sm">
                <ol>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumbs-separator"><x-icon name="chevron-right" class="size-4" /></li>
                    <li><a href="{{ route('news.category', $post->category) }}">{{ $post->category->name }}</a></li>
                </ol>
            </div>

            <span class="badge badge-soft badge-primary">{{ $post->category->name }}</span>
            <h1 class="mt-4 text-3xl leading-tight font-extrabold md:text-4xl">{{ $post->title }}</h1>

            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-base-content/60">
                <span class="flex items-center gap-1.5"><x-icon name="user" class="size-4" /> {{ $post->user->name }}</span>
                <span class="flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /> {{ $post->published_at?->translatedFormat('l, d F Y H:i') }} WITA</span>
                <span class="flex items-center gap-1.5"><x-icon name="clock" class="size-4" /> {{ $post->reading_time }} menit baca</span>
            </div>

            @if ($post->image)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="mt-6 aspect-video w-full rounded-2xl object-cover shadow-lg">
            @endif

            @if ($post->excerpt)
                <p class="mt-6 border-s-4 border-primary ps-4 text-lg font-medium text-base-content/70 italic">{{ $post->excerpt }}</p>
            @endif

            <div class="mt-6 space-y-5 text-lg leading-relaxed text-base-content/90">
                @foreach (preg_split('/\R\s*\R/', $post->body) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if ($relatedPosts->isNotEmpty())
                <div class="divider my-10"></div>
                <div>
                    <h2 class="mb-6 flex items-center gap-2 text-xl font-extrabold">
                        <span class="h-6 w-1.5 rounded-full bg-primary"></span> Berita Terkait
                    </h2>
                    <div class="grid gap-6 sm:grid-cols-3">
                        @foreach ($relatedPosts as $related)
                            <x-news-card :post="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </article>

        {{-- ================= SIDEBAR ================= --}}
        <aside class="space-y-6">
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title text-base">Berita Terbaru</h3>
                    <ul class="space-y-3">
                        @foreach ($latestPosts as $item)
                            <li class="border-b border-base-content/10 pb-3 last:border-0 last:pb-0">
                                <a href="{{ route('news.show', $item) }}" class="text-sm font-semibold hover:text-primary">{{ $item->title }}</a>
                                <p class="mt-1 text-xs text-base-content/50">{{ $item->published_at?->translatedFormat('d M Y') }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>
    </div>
@endsection
