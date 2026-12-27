<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('id')->get();
        $facultyCount = $studyPrograms->pluck('faculty')->filter()->unique()->count();

        return view('study-programs.index', compact('studyPrograms', 'facultyCount'));
    }
}
