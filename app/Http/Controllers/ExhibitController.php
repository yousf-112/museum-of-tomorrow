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

        $relatedExhibits = Exhibit::query()
            ->where('id', '!=', $exhibit->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$exhibit->category])
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('exhibits.show', compact('exhibit', 'relatedExhibits'));
    }
}
