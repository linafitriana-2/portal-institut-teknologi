<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Post;
use App\Models\Publication;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestBerita = Post::berita()
            ->latest('published_at')
            ->latest('id')
            ->take(4)
            ->get();

        $latestPengumuman = Post::pengumuman()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $studyPrograms = StudyProgram::query()->orderBy('id')->take(6)->get();

        $facilities = Facility::query()->orderBy('id')->take(3)->get();

        $latestPublications = Publication::query()
            ->with(['researcher.studyProgram'])
            ->orderByDesc('year')
            ->orderBy('id')
            ->take(2)
            ->get();

        return view('home', compact(
            'latestBerita',
            'latestPengumuman',
            'studyPrograms',
            'facilities',
            'latestPublications',
        ));
    }
}
