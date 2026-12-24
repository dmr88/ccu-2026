<?php

namespace App\Http\Controllers\Account;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Services\ProfileCompletenessService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ProfileCompletenessService $completenessService): View
    {
        $user = $request->user();

        $projectStats = null;
        $completeness = null;

        if ($user->isDesigner()) {
            $user->loadMissing('designerProfile');
            $completeness = $completenessService->evaluate($user);

            $projectStats = [
                'total' => $user->projects()->count(),
                'approved' => $user->projects()->where('status', ProjectStatus::Approved)->count(),
                'pending' => $user->projects()->where('status', ProjectStatus::Pending)->count(),
                'draft' => $user->projects()->where('status', ProjectStatus::Draft)->count(),
                'rejected' => $user->projects()->where('status', ProjectStatus::Rejected)->count(),
            ];
        }

        return view('account.dashboard', [
            'user' => $user,
            'completeness' => $completeness,
            'projectStats' => $projectStats,
        ]);
    }
}
