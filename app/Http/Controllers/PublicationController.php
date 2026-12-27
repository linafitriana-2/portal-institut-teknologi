<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', $request->query('search', '')));
        $year = trim((string) $request->query('tahun', $request->query('year', '')));
        $type = trim((string) $request->query('jenis', $request->query('type', '')));

        $types = Publication::TYPES;
        $years = Publication::query()
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($value): int => (int) $value)
            ->values()
            ->all();

        if (! in_array($type, $types, true)) {
            $type = '';
        }

        if ($year !== '' && ! in_array((int) $year, $years, true)) {
            $year = '';
        }

        $query = Publication::query()->with(['researcher.studyProgram']);

        if ($q !== '') {
            $like = '%'.$q.'%';

            $query->where(function (Builder $builder) use ($like): void {
                $builder
                    ->whereLike('title', $like)
                    ->orWhereLike('abstract', $like)
                    ->orWhereLike('keywords', $like)
                    ->orWhereLike('venue', $like)
                    ->orWhereLike('type', $like)
                    ->orWhereHas('researcher', function (Builder $researcher) use ($like): void {
                        $researcher
                            ->whereLike('name', $like)
                            ->orWhereLike('expertise', $like);
                    });
            });
        }

        if ($year !== '') {
            $query->where('year', (int) $year);
        }

        if ($type !== '') {
            $query->where('type', $type);
        }

        $publications = $query
            ->orderByDesc('year')
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('publications.index', [
            'publications' => $publications,
            'years' => $years,
            'types' => $types,
            'q' => $q,
            'year' => $year,
            'type' => $type,
            'hasFilters' => $q !== '' || $year !== '' || $type !== '',
            'totalAll' => Publication::query()->count(),
            'totalFiltered' => $publications->total(),
        ]);
    }

    public function show(string $slug): View
    {
        $publication = Publication::query()
            ->with(['researcher.studyProgram'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Publication::query()
            ->with(['researcher.studyProgram'])
            ->where('researcher_id', $publication->researcher_id)
            ->where('slug', '!=', $slug)
            ->orderByDesc('year')
            ->orderBy('id')
            ->take(2)
            ->get();

        return view('publications.show', compact('publication', 'related'));
    }
}
