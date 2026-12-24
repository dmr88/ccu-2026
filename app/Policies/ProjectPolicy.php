<?php

namespace App\Policies;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Опубликованные кейсы видны всем, остальные — только автору и администратору.
     */
    public function view(?User $user, Project $project): bool
    {
        if ($project->status === ProjectStatus::Approved) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->isAdmin() || $user->id === $project->designer_id;
    }

    /**
     * Создавать кейсы могут дизайнеры с подтверждённым email (AUTH-02).
     */
    public function create(User $user): bool
    {
        return $user->isDesigner() && $user->hasVerifiedEmail();
    }

    public function update(User $user, Project $project): bool
    {
        return $user->isAdmin() || $user->id === $project->designer_id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin() || $user->id === $project->designer_id;
    }

    public function submit(User $user, Project $project): bool
    {
        if ($user->id !== $project->designer_id || ! $user->hasVerifiedEmail()) {
            return false;
        }

        return in_array($project->status, [ProjectStatus::Draft, ProjectStatus::Rejected], true);
    }
}
