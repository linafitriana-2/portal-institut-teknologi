<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'berita' => Post::berita()->count(),
            'pengumuman' => Post::pengumuman()->count(),
            'study_programs' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->count(),
            'researchers' => Researcher::query()->count(),
            'publications' => Publication::query()->count(),
            'users' => User::query()->count(),
        ];

        $latestPosts = Post::query()
            ->with('user')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $latestPublications = Publication::query()
            ->with('researcher')
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestPosts', 'latestPublications'));
    }
}
