<?php

namespace App\Http\Controllers;

use App\Models\Exhibit;
use Illuminate\View\View;

class ExhibitController extends Controller
{
    public function index(): View
    {
        $exhibits = Exhibit::all();

        return view('exhibits.index', compact('exhibits'));
    }

    public function show(int $id): View
    {
        $exhibit = Exhibit::findOrFail($id);

        return view('exhibits.show', compact('exhibit'));
    }
}
