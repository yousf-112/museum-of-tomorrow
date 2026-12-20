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

        $relatedCategories = match ($exhibit->category) {
            'الحوسبة' => ['الإنترنت والويب', 'الاتصالات'],
            'الاتصالات' => ['الحوسبة', 'الإنترنت والويب'],
            'الروبوتات' => ['الحوسبة', 'التقنيات الغامرة'],
            'التقنيات الغامرة' => ['الروبوتات', 'الحوسبة'],
            'المدن المستقبلية' => ['الروبوتات', 'التقنيات الغامرة'],
            'الإنترنت والويب' => ['الحوسبة', 'الاتصالات'],
            default => [],
        };

        $relatedExhibits = Exhibit::query()
            ->where('id', '!=', $exhibit->id)
            ->get()
            ->sortBy(function (Exhibit $candidate) use ($relatedCategories): int {
                $rank = array_search($candidate->category, $relatedCategories, true);

                return $rank === false ? count($relatedCategories) + $candidate->id : $rank;
            })
            ->take(3)
            ->values();

        return view('exhibits.show', compact('exhibit', 'relatedExhibits'));
    }
}
