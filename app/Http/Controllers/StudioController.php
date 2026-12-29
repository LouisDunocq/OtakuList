<?php

namespace App\Http\Controllers;

use App\Models\Studio;

class StudioController extends Controller
{
    public function index()
    {
        return view('studios.index', ['studios' => Studio::withCount('oeuvres')->get()]);
    }

    public function show(Studio $studio)
    {
        $studio->load('oeuvres.studio');

        return view('studios.show', compact('studio'));
    }
}
