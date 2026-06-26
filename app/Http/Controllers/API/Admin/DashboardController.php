<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $stats = [
            'total_project' => Project::count(),
            'total_client' => Client::count(),
            'total_service' => Service::count(),
            'total_article' => Article::count(),
            'total_visitor' => 0, // integrate with google analytics or plausible later
            'contact_message' => ContactMessage::where('is_read', false)->count(),
            'subscriber' => NewsletterSubscriber::count(),
            'storage_usage' => $this->getStorageUsage(),
        ];

        $latest_projects = Project::latest()->take(5)->get();
        $latest_articles = Article::latest()->take(5)->get();
        $recent_activities = Activity::latest()->take(10)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'latest_projects' => $latest_projects,
                'latest_articles' => $latest_articles,
                'recent_activities' => $recent_activities,
            ],
        ]);
    }

    private function getStorageUsage(): string
    {
        // Simple logic for storage usage simulation
        $size = 0;

        return round($size / 1048576, 2).' MB';
    }
}
