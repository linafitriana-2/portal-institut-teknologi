<?php

namespace Database\Seeders;

use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Support\PortalData;
use Illuminate\Database\Seeder;

class ResearcherSeeder extends Seeder
{
    public function run(): void
    {
        $programIds = StudyProgram::query()->pluck('id', 'name');

        foreach (PortalData::researchers() as $researcher) {
            Researcher::query()->updateOrCreate(
                ['nidn' => $researcher['nidn']],
                [
                    'name' => $researcher['name'],
                    'study_program_id' => $programIds[$researcher['study_program']] ?? null,
                    'position' => $researcher['position'] ?? null,
                    'expertise' => $researcher['expertise'],
                    'email' => $researcher['email'],
                    'photo' => $researcher['photo'] ?? null,
                    'bio' => $researcher['bio'] ?? null,
                ]
            );
        }
    }
}
