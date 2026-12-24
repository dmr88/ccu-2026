<?php

namespace App\Http\Controllers;

use App\Enums\DealStatus;
use App\Enums\ModerationStatus;
use App\Models\DesignerProfile;
use Illuminate\View\View;

class DesignerController extends Controller
{
    public function show(DesignerProfile $designerProfile): View
    {
        $designerProfile->loadMissing(['user.city', 'pinnedProject.cover']);

        $designer = $designerProfile->user;

        $projectsQuery = $designer->projects()
            ->approved()
            ->with(['cover', 'roomType', 'style', 'city']);

        if ($designerProfile->pinned_project_id) {
            $projectsQuery->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$designerProfile->pinned_project_id]);
        }

        $projects = $projectsQuery
            ->orderByDesc('published_at')
            ->paginate(12, ['*'], 'projects_page')
            ->withQueryString();

        $reviewsQuery = $designer->receivedReviews()
            ->where('status', ModerationStatus::Approved);

        $reviewsCount = (clone $reviewsQuery)->count();
        $averageRating = $reviewsCount > 0 ? round((float) (clone $reviewsQuery)->avg('rating'), 2) : null;

        $reviews = $reviewsQuery
            ->with('customer')
            ->latest()
            ->paginate(10, ['*'], 'reviews_page')
            ->withQueryString();

        $completedDealsCount = $designer->designerDeals()
            ->where('status', DealStatus::Completed)
            ->count();

        return view('designers.show', [
            'profile' => $designerProfile,
            'designer' => $designer,
            'projects' => $projects,
            'reviews' => $reviews,
            'reviewsCount' => $reviewsCount,
            'averageRating' => $averageRating,
            'completedDealsCount' => $completedDealsCount,
        ]);
    }
}
