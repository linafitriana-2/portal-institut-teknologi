<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Support\PortalData;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (PortalData::facilities() as $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'category' => $facility['category'] ?? null,
                    'location' => $facility['location'] ?? null,
                    'description' => $facility['description'],
                    'image' => $facility['image'] ?? null,
                    'highlights' => $facility['highlights'] ?? [],
                ]
            );
        }
    }
}
