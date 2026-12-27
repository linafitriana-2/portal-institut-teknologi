<?php

namespace Database\Seeders;

use App\Models\Publication;
use App\Models\Researcher;
use App\Support\PortalData;
use Illuminate\Database\Seeder;

class PublicationSeeder extends Seeder
{
    public function run(): void
    {
        $nidnByLegacyId = PortalData::researchers()->pluck('nidn', 'id');
        $researcherIds = Researcher::query()->pluck('id', 'nidn');

        foreach (PortalData::publications() as $publication) {
            $nidn = $nidnByLegacyId[$publication['researcher_id']] ?? null;
            $researcherId = $nidn !== null ? ($researcherIds[$nidn] ?? null) : null;

            if ($researcherId === null) {
                continue;
            }

            // Jenis "Paten/Riset" pada data sumber dipetakan ke jenis "Riset".
            $type = $publication['type'] === 'Paten/Riset' ? Publication::TYPE_RISET : $publication['type'];

            Publication::query()->updateOrCreate(
                ['slug' => $publication['slug']],
                [
                    'researcher_id' => $researcherId,
                    'title' => $publication['title'],
                    'type' => $type,
                    'year' => (int) $publication['year'],
                    'venue' => $publication['venue'],
                    'publisher' => $publication['publisher'] ?? null,
                    'identifier' => $publication['identifier'] ?? null,
                    'keywords' => implode(', ', $publication['keywords'] ?? []),
                    'abstract' => implode("\n\n", $publication['abstract'] ?? []),
                    'doi_url' => $publication['doi_url'] ?? null,
                ]
            );
        }
    }
}
