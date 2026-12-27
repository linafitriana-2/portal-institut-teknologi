<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    public const DEGREES = ['S1', 'S2', 'D4'];

    protected $fillable = [
        'name',
        'slug',
        'degree',
        'accreditation',
        'faculty',
        'duration',
        'credits',
        'description',
        'highlights',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credits' => 'integer',
            'highlights' => 'array',
        ];
    }

    public function researchers(): HasMany
    {
        return $this->hasMany(Researcher::class);
    }
}
