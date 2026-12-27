<?php

namespace App\Http\Controllers;

use App\Support\PortalData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', $request->query('search', '')));
        $year = trim((string) $request->query('tahun', $request->query('year', '')));
        $type = trim((string) $request->query('jenis', $request->query('type', '')));

        $types = PortalData::publicationTypes();
        $years = PortalData::publicationYears();

        if (! in_array($type, $types, true)) {
            $type = '';
        }

        if ($year !== '' && ! in_array((int) $year, $years, true)) {
            $year = '';
        }

        $allPublications = PortalData::publicationsWithResearchers();

        $filtered = $allPublications->filter(function (array $publication) use ($q, $year, $type): bool {
            if ($year !== '' && (string) $publication['year'] !== $year) {
                return false;
            }

            if ($type !== '' && $publication['type'] !== $type) {
                return false;
            }

            if ($q !== '') {
                $researcher = $publication['researcher'] ?? null;

                $haystack = Str::lower(implode(' ', array_filter([
                    $publication['title'],
                    $publication['venue'],
                    $publication['publisher'] ?? '',
                    $publication['identifier'] ?? '',
                    $publication['type'],
                    (string) $publication['year'],
                    implode(' ', $publication['keywords'] ?? []),
                    implode(' ', $publication['abstract'] ?? []),
                    $researcher['name'] ?? '',
                    $researcher['expertise'] ?? '',
                    $researcher['study_program'] ?? '',
                ])));

                if (! Str::contains($haystack, Str::lower($q))) {
                    return false;
                }
            }

            return true;
        })->values();

        $publications = PortalData::paginate($filtered, 5, $request);

        return view('publications.index', [
            'publications' => $publications,
            'years' => $years,
            'types' => $types,
            'q' => $q,
            'year' => $year,
            'type' => $type,
            'hasFilters' => $q !== '' || $year !== '' || $type !== '',
            'totalAll' => $allPublications->count(),
            'totalFiltered' => $filtered->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $publication = PortalData::findPublication($slug);

        abort_if($publication === null, 404);

        $related = $publication['researcher']
            ? PortalData::publicationsByResearcher((int) $publication['researcher_id'])
                ->where('slug', '!=', $slug)
                ->take(2)
                ->values()
            : collect();

        return view('publications.show', compact('publication', 'related'));
    }
}
