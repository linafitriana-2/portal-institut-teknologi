<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Researcher extends Model
{
    protected $fillable = [
        'name',
        'nidn',
        'study_program_id',
        'position',
        'expertise',
        'email',
        'photo',
        'bio',
    ];

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return Media::url($this->photo);
    }

    public function getStudyProgramNameAttribute(): string
    {
        return $this->studyProgram?->name ?? 'Belum ditentukan';
    }

    public function getFacultyAttribute(): string
    {
        return $this->studyProgram?->faculty ?? 'Institut Teknologi Nusantara';
    }

    public function getInitialsAttribute(): string
    {
        $titles = [
            'dr.', 'dr', 'eng.', 'eng', 'prof.', 'prof', 'ir.', 'ir',
            's.t.', 'm.t.', 'm.sc.', 's.kom.', 'm.kom.', 'm.cs.', 's.tr.kom.',
            'ph.d.', 's.si.', 'm.c.s.', 's.k.', 'm.h.', 'm.m.', 's.eng.', 'm.eng.',
        ];

        $name = preg_replace('/,.*$/', '', (string) $this->name) ?? (string) $this->name;
        $tokens = preg_split('/\s+/', trim($name)) ?: [];

        $tokens = array_values(array_filter($tokens, function (string $token) use ($titles): bool {
            return $token !== ''
                && preg_match('/[A-Za-z]/', $token) === 1
                && ! in_array(strtolower($token), $titles, true);
        }));

        if ($tokens === []) {
            return 'ITN';
        }

        return strtoupper(implode('', array_map(
            fn (string $token): string => mb_substr($token, 0, 1),
            array_slice($tokens, 0, 2)
        )));
    }
}
