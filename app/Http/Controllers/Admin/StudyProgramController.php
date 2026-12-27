<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\SlugGenerator;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $studyPrograms = StudyProgram::query()
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->whereLike('name', $like)
                        ->orWhereLike('degree', $like)
                        ->orWhereLike('faculty', $like)
                        ->orWhereLike('accreditation', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms', 'q'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'studyProgram' => new StudyProgram(['degree' => 'S1']),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = SlugGenerator::unique(StudyProgram::class, $data['name']);
        $data['highlights'] = Text::lines($data['highlights'] ?? null);

        StudyProgram::create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['highlights'] = Text::lines($data['highlights'] ?? null);

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
