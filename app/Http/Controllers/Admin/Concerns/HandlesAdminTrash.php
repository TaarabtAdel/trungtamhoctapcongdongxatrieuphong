<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

trait HandlesAdminTrash
{
    abstract protected function trashModelClass(): string;

    abstract protected function trashIndexRoute(): string;

    public function restore(int $id): RedirectResponse
    {
        /** @var Model $model */
        $model = $this->trashModelClass()::withTrashed()->findOrFail($id);
        $model->restore();

        return redirect()
            ->route($this->trashIndexRoute(), ['trashed' => 1])
            ->with('success', 'Đã khôi phục khỏi thùng rác.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        /** @var Model $model */
        $model = $this->trashModelClass()::withTrashed()->findOrFail($id);
        $model->forceDelete();

        return redirect()
            ->route($this->trashIndexRoute(), ['trashed' => 1])
            ->with('success', 'Đã xóa vĩnh viễn.');
    }

    protected function movedToTrash(): RedirectResponse
    {
        return back()->with('success', 'Đã chuyển vào thùng rác.');
    }
}
