<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\MissionSection;
use App\Models\CoreValue;
use App\Models\CtaSection;

class AboutController extends Controller
{
    public function index()
    {
        return view('about', [
            'about'      => AboutSection::first(),
            'mission'    => MissionSection::first(),
            'coreValues' => CoreValue::all(),
            'cta'        => CtaSection::first(),
        ]);
    }
}
