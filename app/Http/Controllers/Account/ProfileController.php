<?php

namespace App\Http\Controllers\Account;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Account\UpdatePasswordRequest;
use App\Http\Requests\Account\UpdateProfileRequest;
use App\Models\City;
use App\Models\DesignerProfile;
use App\Services\ImageService;
use App\Services\ProfileCompletenessService;
use App\Services\SlugService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(
        Request $request,
        ProfileCompletenessService $completenessService,
        SlugService $slugService
    ): View {
        $user = $request->user();

        $completeness = null;
        $approvedProjects = collect();

        if ($user->isDesigner()) {
            if (! $user->designerProfile) {
                $user->designerProfile()->create([
                    'slug' => $slugService->unique(DesignerProfile::class, $user->name),
                ]);
                $user->load('designerProfile');
            }

            $completeness = $completenessService->evaluate($user);
            $approvedProjects = $user->projects()
                ->where('status', ProjectStatus::Approved)
                ->orderBy('title')
                ->get();
        }

        return view('account.profile', [
            'user' => $user,
            'profile' => $user->designerProfile,
            'cities' => City::query()->orderBy('name')->get(),
            'completeness' => $completeness,
            'approvedProjects' => $approvedProjects,
        ]);
    }

    public function update(
        UpdateProfileRequest $request,
        ImageService $imageService,
        SlugService $slugService
    ): RedirectResponse {
        $user = $request->user();
        $validated = $request->validated();

        $avatarPath = $user->avatar;

        if ($request->boolean('remove_avatar') && $avatarPath) {
            $imageService->delete([$avatarPath]);
            $avatarPath = null;
        }

        if ($request->hasFile('avatar')) {
            $newAvatar = $imageService->storeAvatar($request->file('avatar'), $user->id);

            if ($avatarPath) {
                $imageService->delete([$avatarPath]);
            }

            $avatarPath = $newAvatar;
        }

        $user->fill([
            'name' => $validated['name'],
            'city_id' => $validated['city_id'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'avatar' => $avatarPath,
        ])->save();

        if ($user->isDesigner()) {
            $profile = $user->designerProfile ?: $user->designerProfile()->create([
                'slug' => $slugService->unique(DesignerProfile::class, $user->name),
            ]);

            $services = collect($validated['services'] ?? [])
                ->filter(fn (mixed $service): bool => is_array($service) && filled($service['name'] ?? null))
                ->map(fn (array $service): array => [
                    'name' => trim((string) $service['name']),
                    'price_from' => isset($service['price_from']) && $service['price_from'] !== ''
                        ? (int) $service['price_from']
                        : 0,
                ])
                ->values()
                ->all();

            $profile->fill([
                'bio' => $validated['bio'] ?? null,
                'experience_years' => $validated['experience_years'] ?? null,
                'instagram' => $validated['instagram'] ?? null,
                'services' => $services,
                'pinned_project_id' => $validated['pinned_project_id'] ?? null,
            ])->save();
        }

        return back()->with('status', 'Профиль успешно обновлён.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill([
            'password' => $request->validated('password'),
        ])->save();

        return back()->with('status', 'Пароль успешно изменён.');
    }
}
