<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'slug', 'category', 'excerpt', 'body',
        'cover_path', 'cover_alt', 'meta_title', 'meta_description',
        'focus_keyword', 'tags', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Publicados y con fecha ya cumplida (permite programar artículos). */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function isLive(): bool
    {
        return $this->is_published && $this->published_at && $this->published_at->lte(now());
    }

    public function url(): string
    {
        return route('blog.show', $this->slug);
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? asset($this->cover_path) : null;
    }

    public function categoryLabel(): string
    {
        return config('krealab.blog_categories')[$this->category] ?? $this->category;
    }

    public function seoTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function seoDescription(): string
    {
        return $this->meta_description ?: ($this->excerpt ?: Str::limit($this->plainText(), 155));
    }

    /** HTML del artículo. Markdown seguro: se elimina cualquier HTML o enlace peligroso. */
    public function bodyHtml(): string
    {
        $html = Str::markdown($this->body ?? '', [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]);

        // Enlaces externos: nueva pestaña y sin pasar autoridad a desconocidos.
        $host = parse_url(config('app.url'), PHP_URL_HOST);

        return preg_replace_callback('/<a href="(https?:\/\/[^"]+)"/i', function ($m) use ($host) {
            $linkHost = parse_url(html_entity_decode($m[1]), PHP_URL_HOST);

            return $linkHost && $host && str_ends_with($linkHost, $host)
                ? $m[0]
                : $m[0].' target="_blank" rel="noopener"';
        }, $html) ?? $html;
    }

    public function plainText(): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags(Str::markdown($this->body ?? '', ['html_input' => 'strip']))) ?? '');
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count($this->plainText()) / 220));
    }

    /** @return list<string> */
    public function tagList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->tags))));
    }

    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'articulo';
        $base = Str::limit($base, 160, '');
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
