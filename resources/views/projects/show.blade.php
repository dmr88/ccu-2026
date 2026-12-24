@extends('layouts.app')

@section('title', $project->title.($project->roomType ? ' — дизайн '.$project->roomType->name : '').' | '.config('app.name'))
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $project->description), 150))

@section('content')
    <div class="container stack">
        <div class="page-header mb-0">
            <div>
                <div class="row">
                    <h1>{{ $project->title }}</h1>
                    @if ($project->status !== \App\Enums\ProjectStatus::Approved)
                        <span class="badge badge--{{ $project->status->value }}">{{ $project->status->label() }}</span>
                    @endif
                    @if ($project->is_editors_choice)
                        <span class="badge badge--approved">Выбор редакции</span>
                    @endif
                </div>

                <div class="project-card__meta mt-1">
                    @if ($project->designer->designerProfile)
                        <span>Автор: <a href="{{ route('designers.show', $project->designer->designerProfile) }}">{{ $project->designer->name }}</a></span>
                    @else
                        <span>Автор: {{ $project->designer->name }}</span>
                    @endif
                    <span>❤ {{ $project->likes_count }}</span>
                    <span>👁 {{ $project->views_count }}</span>
                </div>
            </div>

            @can('update', $project)
                <a href="{{ route('account.projects.edit', $project) }}" class="btn btn--ghost">{{ __('site.common.edit') }}</a>
            @endcan
        </div>

        <section class="grid grid--stats">
            @if ($project->roomType)
                <div class="stat-box">
                    <div class="stat-box__label">Тип помещения</div>
                    <strong>{{ $project->roomType->name }}</strong>
                </div>
            @endif
            @if ($project->style)
                <div class="stat-box">
                    <div class="stat-box__label">Стиль</div>
                    <strong>{{ $project->style->name }}</strong>
                </div>
            @endif
            @if ($project->city)
                <div class="stat-box">
                    <div class="stat-box__label">Город</div>
                    <strong>{{ $project->city->name }}</strong>
                </div>
            @endif
            @if ($project->area_m2)
                <div class="stat-box">
                    <div class="stat-box__label">Площадь</div>
                    <strong>{{ rtrim(rtrim((string) $project->area_m2, '0'), '.') }} м²</strong>
                </div>
            @endif
            @if ($project->duration_weeks)
                <div class="stat-box">
                    <div class="stat-box__label">Срок</div>
                    <strong>{{ $project->duration_weeks }} нед.</strong>
                </div>
            @endif
            @if ($project->budget_min || $project->budget_max)
                <div class="stat-box">
                    <div class="stat-box__label">Бюджет</div>
                    <strong>
                        @if ($project->budget_min && $project->budget_max)
                            {{ number_format((int) $project->budget_min, 0, ',', ' ') }} – {{ number_format((int) $project->budget_max, 0, ',', ' ') }} ₸
                        @elseif ($project->budget_min)
                            от {{ number_format((int) $project->budget_min, 0, ',', ' ') }} ₸
                        @else
                            до {{ number_format((int) $project->budget_max, 0, ',', ' ') }} ₸
                        @endif
                    </strong>
                </div>
            @endif
        </section>

        @if ($project->description)
            <section class="card">
                <h2 class="mt-0">О проекте</h2>
                <p class="mb-0" style="white-space: pre-line;">{{ $project->description }}</p>
            </section>
        @endif

        <section>
            <h2>Галерея</h2>
            @if ($project->images->isEmpty())
                <div class="card text-muted">Изображения ещё не добавлены.</div>
            @else
                <div class="gallery">
                    @foreach ($project->images as $image)
                        @php
                            $alt = trim($project->title.($project->roomType ? ' — '.$project->roomType->name : ''));
                            $fullUrl = Storage::disk('public')->url($image->path);
                            $thumbUrl = Storage::disk('public')->url($image->thumb_path ?: $image->path);
                        @endphp
                        <button type="button" class="gallery__item" data-lightbox-src="{{ $fullUrl }}" data-lightbox-alt="{{ $alt }}" aria-label="Открыть изображение на весь экран">
                            <img src="{{ $thumbUrl }}" alt="{{ $alt }}" loading="lazy">
                            @if ($image->kind !== \App\Enums\ProjectImageKind::Main)
                                <span class="badge badge--accent gallery__kind">{{ $image->kind->label() }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @endif
        </section>

        @if ($project->tags->isNotEmpty())
            <div class="tag-list">
                @foreach ($project->tags as $tag)
                    <span class="badge">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        @if ($similarProjects->isNotEmpty())
            <section>
                <h2>Похожие кейсы</h2>
                <div class="grid grid--projects">
                    @foreach ($similarProjects as $similar)
                        <article class="project-card">
                            <div class="project-card__media">
                                @if ($similar->cover)
                                    <img src="{{ Storage::disk('public')->url($similar->cover->thumb_path ?: $similar->cover->path) }}" alt="{{ $similar->title }}" loading="lazy">
                                @else
                                    <div class="project-card__placeholder">Нет фото</div>
                                @endif
                            </div>
                            <div class="project-card__body">
                                <h3 class="project-card__title">
                                    <a href="{{ route('projects.show', $similar) }}">{{ $similar->title }}</a>
                                </h3>
                                <div class="project-card__meta">
                                    <span>{{ $similar->designer->name }}</span>
                                    @if ($similar->style)
                                        <span>{{ $similar->style->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <div class="lightbox" id="gallery-lightbox" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-label="Просмотр изображения">
        <div class="lightbox__backdrop" data-lightbox-close></div>
        <button type="button" class="btn btn--ghost lightbox__close" style="background: #fff;" data-lightbox-close aria-label="Закрыть">✕</button>
        <div class="lightbox__content">
            <button type="button" class="btn btn--ghost" style="background: #fff;" data-lightbox-prev aria-label="Предыдущее">‹</button>
            <img src="" alt="" class="lightbox__img">
            <button type="button" class="btn btn--ghost" style="background: #fff;" data-lightbox-next aria-label="Следующее">›</button>
        </div>
    </div>
@endsection
