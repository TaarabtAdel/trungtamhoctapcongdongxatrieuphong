<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\OfficialDocument;
use Illuminate\View\View;

class DocumentPublicController extends Controller
{
    public function index(): View
    {
        $documents = OfficialDocument::query()
            ->orderByDesc('issue_date')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('public.documents.index', compact('documents'));
    }

    public function show(OfficialDocument $document): View
    {
        $document->increment('views');
        $document->refresh();

        $related = OfficialDocument::query()
            ->where('id', '!=', $document->id)
            ->when($document->doc_type, fn ($q) => $q->where('doc_type', $document->doc_type))
            ->orderByDesc('issue_date')
            ->limit(6)
            ->get();

        return view('public.documents.show', compact('document', 'related'));
    }
}
