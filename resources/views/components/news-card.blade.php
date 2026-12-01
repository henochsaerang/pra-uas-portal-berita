{{-- Kartu berita (komponen "card" FlyonUI). Pakai: <x-news-card :post="$post" /> --}}
@props(['post'])

<article class="card group overflow-hidden border border-base-300/60 transition hover:-translate-y-1 hover:shadow-xl">
    <figure class="relative aspect-video bg-base-300/30">
        <a href="{{ route('news.show', $post) }}" class="block h-full w-full">
            @if ($post->image)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}"
                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            @else
                <div class="flex h-full items-center justify-center bg-gradient-to-br from-primary/10 to-secondary/10 text-base-content/30">
                    <x-icon name="photo" class="size-12" />
                </div>
            @endif
        </a>
        <span class="badge badge-primary absolute start-3 top-3 shadow">{{ $post->category->name }}</span>
        @if ($post->is_featured)
            <span class="badge badge-accent absolute end-3 top-3 shadow">Slider</span>
        @endif
    </figure>
    <div class="card-body gap-2 p-5">
        <h3 class="card-title line-clamp-2 text-base leading-snug group-hover:text-primary">
            <a href="{{ route('news.show', $post) }}">{{ $post->title }}</a>
        </h3>
        <p class="line-clamp-2 text-sm text-base-content/70">{{ $post->excerpt }}</p>
        <div class="mt-2 flex items-center gap-3 text-xs text-base-content/60">
            <span class="flex items-center gap-1"><x-icon name="calendar" class="size-4" /> {{ $post->published_at?->translatedFormat('d M Y') }}</span>
            <span class="flex items-center gap-1"><x-icon name="clock" class="size-4" /> {{ $post->reading_time }} menit</span>
        </div>
    </div>
</article>
