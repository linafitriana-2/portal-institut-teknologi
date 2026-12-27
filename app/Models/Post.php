<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Post extends Model
{
    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    public const TYPES = [self::TYPE_BERITA, self::TYPE_PENGUMUMAN];

    protected $fillable = [
        'title',
        'slug',
        'type',
        'category',
        'excerpt',
        'content',
        'thumbnail',
        'published_at',
        'user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeBerita(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_BERITA);
    }

    public function scopePengumuman(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PENGUMUMAN);
    }

    /**
     * @return list<string>
     */
    public function getContentParagraphsAttribute(): array
    {
        $text = trim((string) $this->content);

        if ($text === '') {
            return [];
        }

        $paragraphs = preg_split('/\R{2,}/', $text) ?: [];

        return array_values(array_filter(array_map('trim', $paragraphs), fn (string $p): bool => $p !== ''));
    }

    public function getExcerptTextAttribute(): string
    {
        if (is_string($this->excerpt) && trim($this->excerpt) !== '') {
            return $this->excerpt;
        }

        return Str::limit(strip_tags((string) $this->content), 160);
    }

    public function getAuthorAttribute(): string
    {
        return $this->user?->name ?? 'Humas ITN';
    }

    public function getPublishedDateAttribute(): string
    {
        return $this->formatDate('j F Y');
    }

    public function getPublishedDateShortAttribute(): string
    {
        return $this->formatDate('j M Y');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return Media::url($this->thumbnail);
    }

    protected function formatDate(string $format): string
    {
        $date = $this->published_at instanceof Carbon
            ? $this->published_at->copy()
            : Carbon::parse($this->published_at ?? $this->created_at);

        return $date->locale('id')->translatedFormat($format);
    }
}
