<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\OfficialDocument;
use App\Support\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(OfficialDocument::query(), $request, ['code', 'title', 'doc_type', 'issuer'])
            ->orderByDesc('issue_date')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.documents.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => OfficialDocument::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.documents.form', ['item' => new OfficialDocument]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['file_path'] = MediaUpload::store(
            $request,
            'file',
            'van-ban',
            null,
            trim(($data['code'] ?? '').' '.($data['title'] ?? ''))
        );
        if ($request->hasFile('file')) {
            $data['file_size'] = round($request->file('file')->getSize() / 1024).' KB';
        }
        OfficialDocument::query()->create($data);

        return redirect()->route('admin.documents.index')->with('success', 'Đã thêm văn bản.');
    }

    public function edit(OfficialDocument $document): View
    {
        return view('admin.documents.form', ['item' => $document]);
    }

    public function update(Request $request, OfficialDocument $document)
    {
        $data = $this->data($request);
        $data['file_path'] = MediaUpload::store(
            $request,
            'file',
            'van-ban',
            $document->file_path,
            trim(($data['code'] ?? '').' '.($data['title'] ?? ''))
        );
        if ($request->hasFile('file')) {
            $data['file_size'] = round($request->file('file')->getSize() / 1024).' KB';
        }
        $document->update($data);

        return redirect()->route('admin.documents.index')->with('success', 'Đã cập nhật văn bản.');
    }

    public function destroy(OfficialDocument $document)
    {
        $document->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return OfficialDocument::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.documents.index';
    }


    private function data(Request $request): array
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:255'],
            'doc_type' => ['nullable', 'string', 'max:80'],
            'level' => ['nullable', 'string', 'max:80'],
            'issuer' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url', 'max:1000'],
            'issue_date' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'max:20480'],
        ]);
        unset($data['file']);
        $data['summary'] = \App\Support\HtmlSanitizer::clean($data['summary'] ?? '');

        return $data;
    }
}
