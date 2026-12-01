<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    // user_id SENGAJA tidak dicantumkan: diisi otomatis lewat relasi user
    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'body', 'image',
        'is_featured', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /** Setiap berita MILIK SATU kategori. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Setiap berita DITULIS OLEH SATU user (admin). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Scope: hanya berita yang sudah terbit. Post::published()->get() */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** Accessor: alamat gambar lengkap. $post->image_url */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /** Perkiraan waktu baca (200 kata / menit). */
    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 200));
    }
}
