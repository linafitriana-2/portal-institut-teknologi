<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Support\PortalData;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalData::studyPrograms() as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                [
                    'name' => $program['name'],
                    'degree' => $program['degree'],
                    'accreditation' => $program['accreditation'],
                    'faculty' => $program['faculty'] ?? null,
                    'duration' => $program['duration'] ?? null,
                    'credits' => $program['credits'] ?? null,
                    'description' => $program['description'],
                    'highlights' => $program['highlights'] ?? [],
                ]
            );
        }
    }
}
