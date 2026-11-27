<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ExemplaryPerson;
use Illuminate\View\View;

class ExemplaryPublicController extends Controller
{
    public function index(): View
    {
        $items = ExemplaryPerson::query()->orderBy('name')->paginate(12);

        return view('public.exemplary.index', compact('items'));
    }

    public function show(ExemplaryPerson $exemplary): View
    {
        $exemplary->increment('views');

        $related = ExemplaryPerson::query()
            ->where('id', '!=', $exemplary->id)
            ->when($exemplary->category, fn ($q) => $q->where('category', $exemplary->category))
            ->orderBy('name')
            ->limit(6)
            ->get();

        if ($related->isEmpty()) {
            $related = ExemplaryPerson::query()
                ->where('id', '!=', $exemplary->id)
                ->orderByDesc('views')
                ->orderBy('name')
                ->limit(6)
                ->get();
        }

        return view('public.exemplary.show', [
            'item' => $exemplary->fresh(),
            'related' => $related,
        ]);
    }
}
