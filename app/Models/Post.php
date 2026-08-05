<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'meta_title',
        'meta_description',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }

            if ($post->status === 'published' && empty($post->published_at)) {
                $post->published_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function getSeoDescriptionAttribute(): string
    {
        $source = $this->meta_description ?: ($this->excerpt ?: $this->content);

        return Str::limit(strip_tags($source), 155);
    }

    /**
     * Konten artikel yang sudah dibersihkan dari link nama file gambar
     * yang otomatis muncul dari editor (misal "WhatsApp Image....jpeg 256 KB").
     * Link yang sengaja dibuat untuk navigasi tetap aman.
     */
    public function getCleanContentAttribute(): string
    {
        $content = $this->content;

        // Hapus tag <a> yang href-nya mengarah ke file gambar di folder blog-content,
        // TAPI hanya kalau isinya teks (bukan membungkus gambar <img>).
        $content = preg_replace(
            '/<a\b[^>]*href="[^"]*blog-content[^"]*"[^>]*>(?!\s*<img)(.*?)<\/a>/is',
            '',
            $content
        );

        return $content;
    }
}