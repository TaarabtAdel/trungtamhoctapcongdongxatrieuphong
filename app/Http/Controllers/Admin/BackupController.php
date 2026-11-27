<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DatabaseBackup;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        return view('admin.backups.index', [
            'items' => DatabaseBackup::list(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        try {
            $name = DatabaseBackup::create(15);
        } catch (\Throwable $e) {
            return back()->with('error', 'Backup thất bại: '.$e->getMessage());
        }

        return back()->with('success', 'Đã tạo backup: '.$name);
    }

    public function download(string $file): BinaryFileResponse
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
        $path = DatabaseBackup::pathFor($file);
        abort_unless($path, 404);

        return response()->download($path, basename($path), [
            'Content-Type' => str_ends_with($path, '.gz') ? 'application/gzip' : 'application/sql',
        ]);
    }

    public function destroy(Request $request, string $file)
    {
        abort_unless($request->user()?->role === 'admin', 403);

        if (! DatabaseBackup::delete($file)) {
            return back()->with('error', 'Không tìm thấy file backup.');
        }

        return back()->with('success', 'Đã xóa backup.');
    }
}
