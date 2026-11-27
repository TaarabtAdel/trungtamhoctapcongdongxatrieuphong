<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\StudyPlan;
use Illuminate\View\View;

class PlanPublicController extends Controller
{
    public function index(): View
    {
        $plans = StudyPlan::query()
            ->published()
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->orderByDesc('issue_date')
            ->paginate(12);

        return view('public.plans.index', [
            'setting' => SiteSetting::current(),
            'plans' => $plans,
        ]);
    }

    public function show(StudyPlan $plan): View
    {
        abort_unless($plan->published, 404);

        $related = StudyPlan::query()
            ->published()
            ->where('id', '!=', $plan->id)
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->limit(5)
            ->get();

        return view('public.plans.show', [
            'setting' => SiteSetting::current(),
            'plan' => $plan,
            'related' => $related,
        ]);
    }
}
