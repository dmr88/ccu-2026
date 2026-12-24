<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectView;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function show(Request $request, Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load(['images', 'tags', 'roomType', 'style', 'city', 'designer.designerProfile', 'designer.city']);

        if ($project->status === ProjectStatus::Approved) {
            $this->recordUniqueView($request, $project);
        }

        $similarProjects = Project::query()
            ->approved()
            ->whereKeyNot($project->id)
            ->where(function ($query) use ($project): void {
                if ($project->style_id) {
                    $query->orWhere('style_id', $project->style_id);
                }

                if ($project->room_type_id) {
                    $query->orWhere('room_type_id', $project->room_type_id);
                }
            })
            ->with(['cover', 'designer', 'style', 'roomType'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('projects.show', [
            'project' => $project,
            'similarProjects' => $similarProjects,
        ]);
    }

    /**
     * PROJECT-05: просмотр засчитывается не чаще раза в сутки на пользователя или IP.
     */
    private function recordUniqueView(Request $request, Project $project): void
    {
        $user = $request->user();
        $today = now()->toDateString();

        // Для авторизованного пользователя ключ строится по user_id, для гостя — по IP.
        $identifier = $user ? "user:{$user->id}" : 'ip:'.($request->ip() ?? 'unknown');
        $ipHash = hash('sha256', $identifier);

        try {
            ProjectView::query()->create([
                'project_id' => $project->id,
                'user_id' => $user?->id,
                'ip_hash' => $ipHash,
                'viewed_on' => $today,
            ]);

            $project->increment('views_count');
        } catch (QueryException) {
            // Запись за сегодня уже существует (сработал уникальный индекс).
        }
    }
}
