<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SurveyController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(SurveyResponse::query(), $request, ['age_group', 'mode', 'suggestion'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.surveys.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => SurveyResponse::onlyTrashed()->count(),
        ]);
    }


    public function destroy(SurveyResponse $survey)
    {
        $survey->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return SurveyResponse::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.surveys.index';
    }

}
