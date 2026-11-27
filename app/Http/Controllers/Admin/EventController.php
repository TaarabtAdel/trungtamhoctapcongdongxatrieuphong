<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\CalendarEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(CalendarEvent::query(), $request, ['title', 'location', 'kind', 'audience'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.events.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => CalendarEvent::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.events.form', ['item' => new CalendarEvent(['kind' => 'hoat-dong'])]);
    }

    public function store(Request $request)
    {
        CalendarEvent::query()->create($this->data($request));

        return redirect()->route('admin.events.index')->with('success', 'Đã thêm sự kiện.');
    }

    public function edit(CalendarEvent $event): View
    {
        return view('admin.events.form', ['item' => $event]);
    }

    public function update(Request $request, CalendarEvent $event)
    {
        $event->update($this->data($request));

        return redirect()->route('admin.events.index')->with('success', 'Đã cập nhật sự kiện.');
    }

    public function destroy(CalendarEvent $event)
    {
        $event->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return CalendarEvent::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.events.index';
    }


    private function data(Request $request): array
    {
        return $request->validate([
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'string', 'max:5'],
            'end_time' => ['nullable', 'string', 'max:5'],
            'title' => ['required', 'string', 'max:255'],
            'kind' => ['required', 'in:hoat-dong,hoi-nghi,tap-huan,su-kien'],
            'location' => ['nullable', 'string', 'max:255'],
            'audience' => ['nullable', 'string', 'max:255'],
            'host' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
