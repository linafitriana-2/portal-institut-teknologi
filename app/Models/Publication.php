<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    public const TYPE_JURNAL = 'Jurnal';

    public const TYPE_PROSIDING = 'Prosiding';

    public const TYPE_BUKU = 'Buku';

    public const TYPE_RISET = 'Riset';

    public const TYPES = [self::TYPE_JURNAL, self::TYPE_PROSIDING, self::TYPE_BUKU, self::TYPE_RISET];

    protected $fillable = [
        'researcher_id',
        'title',
        'slug',
        'type',
        'year',
        'venue',
        'publisher',
        'identifier',
        'keywords',
        'abstract',
        'doi_url',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function researcher(): BelongsTo
    {
        return $this->belongsTo(Researcher::class);
    }

    /**
     * @return list<string>
     */
    public function getAbstractParagraphsAttribute(): array
    {
        $text = trim((string) $this->abstract);

        if ($text === '') {
            return [];
        }

        $paragraphs = preg_split('/\R{2,}/', $text) ?: [];

        return array_values(array_filter(array_map('trim', $paragraphs), fn (string $p): bool => $p !== ''));
    }

    /**
     * @return list<string>
     */
    public function getKeywordListAttribute(): array
    {
        $raw = (string) $this->keywords;

        if (trim($raw) === '') {
            return [];
        }

        $items = preg_split('/\s*[,;\n]\s*/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $items), fn (string $item): bool => $item !== ''));
    }
}
