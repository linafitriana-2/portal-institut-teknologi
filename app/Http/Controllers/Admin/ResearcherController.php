<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResearcherRequest;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResearcherController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $researchers = Researcher::query()
            ->with('studyProgram')
            ->withCount('publications')
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->whereLike('name', $like)
                        ->orWhereLike('nidn', $like)
                        ->orWhereLike('expertise', $like)
                        ->orWhereLike('email', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.researchers.index', compact('researchers', 'q'));
    }

    public function create(): View
    {
        return view('admin.researchers.form', [
            'researcher' => new Researcher,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function store(ResearcherRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = Media::store($request->file('photo'), 'researchers');
        } else {
            unset($data['photo']);
        }

        Researcher::create($data);

        return redirect()
            ->route('admin.researchers.index')
            ->with('status', 'Peneliti berhasil ditambahkan.');
    }

    public function edit(Researcher $researcher): View
    {
        return view('admin.researchers.form', [
            'researcher' => $researcher,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function update(ResearcherRequest $request, Researcher $researcher): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            Media::delete($researcher->photo);
            $data['photo'] = Media::store($request->file('photo'), 'researchers');
        } else {
            unset($data['photo']);
        }

        $researcher->update($data);

        return redirect()
            ->route('admin.researchers.index')
            ->with('status', 'Data peneliti berhasil diperbarui.');
    }

    public function destroy(Researcher $researcher): RedirectResponse
    {
        Media::delete($researcher->photo);
        $researcher->delete();

        return redirect()
            ->route('admin.researchers.index')
            ->with('status', 'Peneliti beserta publikasinya berhasil dihapus.');
    }
}
