@extends('layouts.app')

@section('title', 'Мои кейсы | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="page-header">
            <h1>Мои кейсы</h1>
            <a href="{{ route('account.projects.create') }}" class="btn btn--primary">Создать кейс</a>
        </div>

        @if ($projects->isEmpty())
            <div class="card">
                <p class="mt-0 text-muted">У вас пока нет кейсов. Добавьте первый проект, чтобы привлечь заказчиков.</p>
                <a href="{{ route('account.projects.create') }}" class="btn btn--primary">Создать первый кейс</a>
            </div>
        @else
            <div class="grid grid--projects">
                @foreach ($projects as $project)
                    <article class="project-card">
                        <div class="project-card__media">
                            @if ($project->cover)
                                <img src="{{ Storage::disk('public')->url($project->cover->thumb_path ?: $project->cover->path) }}" alt="{{ $project->title }}" loading="lazy">
                            @else
                                <div class="project-card__placeholder">Нет обложки</div>
                            @endif
                            <span class="badge project-card__badge badge--{{ $project->status->value }}">
                                {{ $project->status->label() }}
                            </span>
                        </div>

                        <div class="project-card__body">
                            <h2 class="project-card__title">
                                <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                            </h2>

                            <div class="project-card__meta">
                                @if ($project->roomType)
                                    <span>{{ $project->roomType->name }}</span>
                                @endif
                                @if ($project->area_m2)
                                    <span>{{ rtrim(rtrim((string) $project->area_m2, '0'), '.') }} м²</span>
                                @endif
                                <span>Просмотры: {{ $project->views_count }}</span>
                            </div>

                            @if ($project->status === \App\Enums\ProjectStatus::Rejected && $project->reject_reason)
                                <div class="field__error">Причина отклонения: {{ $project->reject_reason }}</div>
                            @endif

                            <div class="project-card__actions">
                                <a href="{{ route('account.projects.edit', $project) }}" class="btn btn--ghost btn--sm">{{ __('site.common.edit') }}</a>

                                <form method="POST" action="{{ route('account.projects.destroy', $project) }}" data-confirm="Удалить кейс «{{ $project->title }}»?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">{{ __('site.common.delete') }}</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pagination">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
@endsection
