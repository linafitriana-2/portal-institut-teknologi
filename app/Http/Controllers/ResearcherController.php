<?php

namespace App\Http\Controllers;

use App\Support\PortalData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResearcherController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $allResearchers = PortalData::researchersWithPublicationCounts();

        $filtered = $q === ''
            ? $allResearchers
            : $allResearchers->filter(function (array $researcher) use ($q): bool {
                $haystack = Str::lower(implode(' ', [
                    $researcher['name'],
                    $researcher['nidn'],
                    $researcher['expertise'],
                    $researcher['study_program'],
                    $researcher['faculty'],
                    $researcher['position'],
                ]));

                return Str::contains($haystack, Str::lower($q));
            })->values();

        $researchers = PortalData::paginate($filtered, 6, $request);

        return view('researchers.index', [
            'researchers' => $researchers,
            'q' => $q,
            'totalFiltered' => $filtered->count(),
            'totalAll' => $allResearchers->count(),
        ]);
    }

    public function show(int $id): View
    {
        $researcher = PortalData::findResearcher($id);

        abort_if($researcher === null, 404);

        $publications = PortalData::publicationsByResearcher($id);
        $researcher['publication_count'] = $publications->count();

        return view('researchers.show', compact('researcher', 'publications'));
    }
}
