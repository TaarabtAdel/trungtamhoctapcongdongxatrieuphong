<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Course;
use App\Models\FeedbackMessage;
use App\Models\Post;
use App\Models\Registration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingPosts = Post::query()
            ->where('status', 'cho-duyet')
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        $newRegistrations = Registration::query()
            ->where('status', 'moi')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $newFeedback = FeedbackMessage::query()
            ->where('status', 'moi')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'courses' => Course::query()->where('published', true)->count(),
                'posts' => Post::query()->where('status', 'da-dang')->count(),
                'pending_posts' => Post::query()->where('status', 'cho-duyet')->count(),
                'classes' => ClassRoom::query()->where('status', '!=', 'ket-thuc')->count(),
                'registrations' => Registration::query()->where('status', 'moi')->count(),
                'feedback' => FeedbackMessage::query()->where('status', 'moi')->count(),
            ],
            'pendingPosts' => $pendingPosts,
            'newRegistrations' => $newRegistrations,
            'newFeedback' => $newFeedback,
            'recentPosts' => Post::query()->orderByDesc('updated_at')->limit(5)->get(),
            'recentRegistrations' => Registration::query()->orderByDesc('created_at')->limit(5)->get(),
        ]);
    }
}
