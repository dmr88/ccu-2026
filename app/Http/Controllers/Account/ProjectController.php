<?php

namespace App\Http\Controllers\Account;

use App\Enums\ProjectImageKind;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Account\StoreProjectRequest;
use App\Http\Requests\Account\UpdateProjectRequest;
use App\Http\Requests\Account\UploadProjectImagesRequest;
use App\Models\City;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\RoomType;
use App\Models\Style;
use App\Models\Tag;
use App\Services\ImageService;
use App\Services\SlugService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public const MIN_IMAGES_TO_SUBMIT = 3;

    public const MAX_IMAGES_PER_PROJECT = 30;

    public function index(Request $request): View
    {
        $projects = $request->user()
            ->projects()
            ->with(['cover', 'roomType', 'style', 'city'])
            ->latest()
            ->paginate(12);

        return view('account.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            return redirect()
                ->route('verification.notice')
                ->withErrors(['email' => 'Подтвердите email, чтобы создавать и публиковать кейсы.']);
        }

        Gate::authorize('create', Project::class);

        return view('account.projects.create', $this->formData(new Project));
    }

    public function store(
        StoreProjectRequest $request,
        SlugService $slugService,
        ImageService $imageService
    ): RedirectResponse {
        Gate::authorize('create', Project::class);

        $validated = $request->validated();

        $project = new Project([
            'title' => $validated['title'],
            'slug' => $slugService->unique(Project::class, $validated['title']),
            'description' => $validated['description'] ?? null,
            'room_type_id' => $validated['room_type_id'] ?? null,
            'style_id' => $validated['style_id'] ?? null,
            'city_id' => $validated['city_id'] ?? null,
            'area_m2' => $validated['area_m2'] ?? null,
            'duration_weeks' => $validated['duration_weeks'] ?? null,
            'budget_min' => $validated['budget_min'] ?? null,
            'budget_max' => $validated['budget_max'] ?? null,
        ]);

        $project->designer()->associate($request->user());
        $project->forceFill(['status' => ProjectStatus::Draft])->save();

        $project->tags()->sync($validated['tags'] ?? []);

        if ($request->hasFile('images')) {
            $this->attachUploadedImages($project, $request->file('images'), $imageService);
        }

        if ($request->boolean('submit_for_moderation')) {
            return $this->attemptSubmit($project);
        }

        return redirect()
            ->route('account.projects.edit', $project)
            ->with('status', 'Черновик кейса сохранён. Добавьте минимум 3 изображения и отправьте на модерацию.');
    }

    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        $project->load(['images', 'tags']);

        return view('account.projects.edit', $this->formData($project));
    }

    public function update(
        UpdateProjectRequest $request,
        Project $project,
        ImageService $imageService
    ): RedirectResponse {
        Gate::authorize('update', $project);

        $validated = $request->validated();
        $wasApproved = $project->status === ProjectStatus::Approved;

        $project->fill([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'room_type_id' => $validated['room_type_id'] ?? null,
            'style_id' => $validated['style_id'] ?? null,
            'city_id' => $validated['city_id'] ?? null,
            'area_m2' => $validated['area_m2'] ?? null,
            'duration_weeks' => $validated['duration_weeks'] ?? null,
            'budget_min' => $validated['budget_min'] ?? null,
            'budget_max' => $validated['budget_max'] ?? null,
        ]);

        // PROJECT-06: редактирование опубликованного кейса возвращает его на модерацию
        if ($wasApproved) {
            $project->forceFill([
                'status' => ProjectStatus::Pending,
                'published_at' => null,
                'reject_reason' => null,
            ]);
        }

        $project->save();
        $project->tags()->sync($validated['tags'] ?? []);

        if ($request->hasFile('images')) {
            $remainingSlots = max(0, self::MAX_IMAGES_PER_PROJECT - $project->images()->count());
            $files = array_slice($request->file('images'), 0, $remainingSlots);

            if ($files !== []) {
                $this->attachUploadedImages($project, $files, $imageService);
            }
        }

        if ($request->boolean('submit_for_moderation') && ! $wasApproved) {
            return $this->attemptSubmit($project);
        }

        $message = $wasApproved
            ? 'Изменения сохранены. Кейс отправлен на повторную модерацию.'
            : 'Изменения кейса сохранены.';

        return redirect()
            ->route('account.projects.edit', $project)
            ->with('status', $message);
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()
            ->route('account.projects.index')
            ->with('status', 'Кейс удалён.');
    }

    public function submit(Project $project): RedirectResponse
    {
        Gate::authorize('submit', $project);

        return $this->attemptSubmit($project);
    }

    public function uploadImages(
        UploadProjectImagesRequest $request,
        Project $project,
        ImageService $imageService
    ): RedirectResponse {
        Gate::authorize('update', $project);

        $existingCount = $project->images()->count();
        $files = $request->file('images');

        if ($existingCount + count($files) > self::MAX_IMAGES_PER_PROJECT) {
            return back()->withErrors([
                'images' => 'В одном кейсе может быть не более '.self::MAX_IMAGES_PER_PROJECT.' изображений.',
            ]);
        }

        $this->attachUploadedImages($project, $files, $imageService);

        if ($project->status === ProjectStatus::Approved) {
            $project->forceFill([
                'status' => ProjectStatus::Pending,
                'published_at' => null,
            ])->save();
        }

        return back()->with('status', 'Изображения загружены.');
    }

    public function deleteImage(Project $project, ProjectImage $image, ImageService $imageService): RedirectResponse
    {
        Gate::authorize('update', $project);

        abort_unless($image->project_id === $project->id, 404);

        $wasCover = $image->is_cover;
        $paths = [$image->path, $image->thumb_path];

        $image->delete();
        $imageService->delete($paths);

        if ($wasCover) {
            $nextCover = $project->images()->orderBy('sort')->first();
            $nextCover?->update(['is_cover' => true]);
        }

        return back()->with('status', 'Изображение удалено.');
    }

    public function setCover(Project $project, ProjectImage $image): RedirectResponse
    {
        Gate::authorize('update', $project);

        abort_unless($image->project_id === $project->id, 404);

        $project->images()->update(['is_cover' => false]);
        $image->update(['is_cover' => true]);

        return back()->with('status', 'Обложка кейса обновлена.');
    }

    public function updateImageKind(Request $request, Project $project, ProjectImage $image): RedirectResponse
    {
        Gate::authorize('update', $project);

        abort_unless($image->project_id === $project->id, 404);

        $validated = $request->validate([
            'kind' => ['required', 'string', Rule::enum(ProjectImageKind::class)],
        ]);

        $image->update([
            'kind' => ProjectImageKind::from($validated['kind']),
        ]);

        return back()->with('status', 'Пометка изображения обновлена.');
    }

    public function reorderImages(Request $request, Project $project): JsonResponse|RedirectResponse
    {
        Gate::authorize('update', $project);

        $validated = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['integer'],
        ]);

        $validIds = $project->images()->pluck('id')->all();
        $position = 0;

        foreach ($validated['order'] as $id) {
            if (in_array((int) $id, $validIds, true)) {
                ProjectImage::query()
                    ->where('id', (int) $id)
                    ->where('project_id', $project->id)
                    ->update(['sort' => $position]);
                $position++;
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Порядок изображений сохранён.');
    }

    private function attemptSubmit(Project $project): RedirectResponse
    {
        $imagesCount = $project->images()->count();

        if ($imagesCount < self::MIN_IMAGES_TO_SUBMIT) {
            return redirect()
                ->route('account.projects.edit', $project)
                ->withErrors([
                    'images' => 'Для отправки на модерацию загрузите минимум '.self::MIN_IMAGES_TO_SUBMIT.' изображения (сейчас '.$imagesCount.').',
                ]);
        }

        if (! $project->images()->where('is_cover', true)->exists()) {
            $project->images()->orderBy('sort')->first()?->update(['is_cover' => true]);
        }

        $project->forceFill([
            'status' => ProjectStatus::Pending,
            'reject_reason' => null,
        ])->save();

        return redirect()
            ->route('account.projects.edit', $project)
            ->with('status', 'Кейс отправлен на модерацию.');
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function attachUploadedImages(Project $project, array $files, ImageService $imageService): void
    {
        $hasCover = $project->images()->where('is_cover', true)->exists();
        $nextSort = (int) ($project->images()->max('sort') ?? -1) + 1;

        foreach ($files as $file) {
            $stored = $imageService->storeProjectImage($file, $project->id);

            $project->images()->create([
                'path' => $stored['path'],
                'thumb_path' => $stored['thumb_path'],
                'kind' => ProjectImageKind::Main,
                'is_cover' => ! $hasCover,
                'sort' => $nextSort,
            ]);

            $hasCover = true;
            $nextSort++;
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Project $project): array
    {
        return [
            'project' => $project,
            'cities' => City::query()->orderBy('name')->get(),
            'styles' => Style::query()->orderBy('name')->get(),
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'imageKinds' => ProjectImageKind::cases(),
        ];
    }
}
