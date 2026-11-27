<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class PageShowController extends Controller
{
    public function show(Page $page): View
    {
        abort_unless($page->published && ! $page->is_system, 404);

        return view('public.pages.show', compact('page'));
    }
}
