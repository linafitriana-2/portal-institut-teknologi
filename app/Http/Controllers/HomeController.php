<?php

namespace App\Http\Controllers;

use App\Support\PortalData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestBerita = PortalData::postsByType('berita')->take(4)->values();
        $latestPengumuman = PortalData::postsByType('pengumuman')->take(3)->values();
        $studyPrograms = PortalData::studyPrograms()->take(6)->values();
        $facilities = PortalData::facilities()->take(3)->values();
        $latestPublications = PortalData::publicationsWithResearchers()->take(2)->values();

        return view('home', compact(
            'latestBerita',
            'latestPengumuman',
            'studyPrograms',
            'facilities',
            'latestPublications',
        ));
    }
}
