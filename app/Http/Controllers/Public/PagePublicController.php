<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\StaffMember;
use Illuminate\View\View;

class PagePublicController extends Controller
{
    public function about(): View
    {
        return view('public.pages.about', ['setting' => SiteSetting::current()]);
    }

    public function staff(): View
    {
        $groups = StaffMember::query()->orderBy('sort_order')->get()->groupBy('group_key');

        return view('public.pages.staff', compact('groups'));
    }

    public function contact(): View
    {
        return view('public.pages.contact', ['setting' => SiteSetting::current()]);
    }

    public function plan(): View
    {
        return view('public.pages.plan', ['setting' => SiteSetting::current()]);
    }

    public function lifelong(): View
    {
        $setting = SiteSetting::current();

        return view('public.pages.lifelong', [
            'setting' => $setting,
            'models' => \App\Support\LifelongLearning::models($setting),
            'intro' => \App\Support\LifelongLearning::intro($setting),
            'roleBlurb' => \App\Support\LifelongLearning::roleBlurb($setting),
            'exemplary' => \App\Models\ExemplaryPerson::query()->orderByDesc('id')->limit(3)->get(),
        ]);
    }

    public function links(): View
    {
        return view('public.pages.links', ['setting' => SiteSetting::current()]);
    }
}