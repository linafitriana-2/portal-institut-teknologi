<?php

namespace App\Http\Controllers;

use App\Models\Researcher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearcherController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $query = Researcher::query()
            ->with('studyProgram')
            ->withCount('publications');

        if ($q !== '') {
            $like = '%'.$q.'%';

            $query->where(function (Builder $builder) use ($like): void {
                $builder
                    ->whereLike('name', $like)
                    ->orWhereLike('nidn', $like)
                    ->orWhereLike('expertise', $like)
                    ->orWhereLike('email', $like)
                    ->orWhereLike('position', $like)
                    ->orWhereHas('studyProgram', function (Builder $program) use ($like): void {
                        $program->whereLike('name', $like)->orWhereLike('faculty', $like);
                    });
            });
        }

        $researchers = $query
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        return view('researchers.index', [
            'researchers' => $researchers,
            'q' => $q,
            'totalFiltered' => $researchers->total(),
            'totalAll' => Researcher::query()->count(),
        ]);
    }

    public function show(int $id): View
    {
        $researcher = Researcher::query()
            ->with('studyProgram')
            ->withCount('publications')
            ->findOrFail($id);

        $publications = $researcher->publications()
            ->with(['researcher.studyProgram'])
            ->orderByDesc('year')
            ->orderBy('id')
            ->get();

        return view('researchers.show', compact('researcher', 'publications'));
    }
}
