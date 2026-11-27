<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HeritageSite;
use Illuminate\View\View;

class HeritagePublicController extends Controller
{
    public function index(): View
    {
        $sites = HeritageSite::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12);

        return view('public.heritage.index', compact('sites'));
    }

    public function show(HeritageSite $heritageSite): View
    {
        $heritageSite->increment('views');
        $heritageSite->refresh();

        return view('public.heritage.show', ['site' => $heritageSite]);
    }
}