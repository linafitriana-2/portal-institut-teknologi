<?php

namespace App\Http\Controllers;

use App\Support\PortalData;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = PortalData::studyPrograms();
        $facultyCount = $studyPrograms->pluck('faculty')->unique()->count();

        return view('study-programs.index', compact('studyPrograms', 'facultyCount'));
    }
}
