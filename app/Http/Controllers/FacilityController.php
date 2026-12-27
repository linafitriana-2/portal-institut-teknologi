<?php

namespace App\Http\Controllers;

use App\Support\PortalData;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = PortalData::facilities();

        return view('facilities.index', compact('facilities'));
    }
}
