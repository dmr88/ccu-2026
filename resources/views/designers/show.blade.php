@extends('layouts.app')

@section('title', $designer->name.' — дизайнер интерьера'.($designer->city ? ' в '.$designer->city->name : '').' | '.config('app.name'))
@section('description', $projects->total().' кейсов, рейтинг '.number_format((float) $profile->rating, 1).', '.$reviewsCount.' отзывов.')

@section('content')
    <div class="container stack">
        <section class="card designer-hero">
            <div class="designer-hero__main">
                @if ($designer->avatar)
                    <img src="{{ Storage::disk('public')->url($designer->avatar) }}" alt="{{ $designer->name }}" class="avatar">
                @else
                    <div class="avatar avatar--placeholder" aria-hidden="true">{{ mb_substr($designer->name, 0, 1) }}</div>
                @endif

                <div>
                    <div class="row">
                        <h1 class="mt-0 mb-0">{{ $designer->name }}</h1>
                        @if ($profile->is_verified)
                            <span class="badge badge--approved">Проверенный</span>
                        @endif
                        @if ($profile->isPro())
                            <span class="badge badge--accent">PRO</span>
                        @endif
                    </div>

                    <div class="project-card__meta mt-1">
                        @if ($designer->city)
                            <span>{{ $designer->city->name }}</span>
                        @endif
                        @if ($profile->experience_years !== null)
                            <span>Опыт: {{ $profile->experience_years }} лет</span>
                        @endif
                    </div>

                    @if ($profile->bio)
                        <p class="mt-2 mb-0">{{ $profile->bio }}</p>
                    @endif
                </div>
            </div>

            <div class="stack" style="min-width: 220px;">
                <a href="#contacts" class="btn btn--primary">Обсудить проект</a>
                <div class="card" id="contacts">
                    <strong class="field__label">Контакты</strong>
                    @auth
                        <div class="stack mt-1" style="gap: 0.35rem; font-size: 0.875rem;">
                            @if ($designer->phone)
                                <span>Телефон: <a href="tel:{{ $designer->phone }}">{{ $designer->phone }}</a></span>
                            @endif
                            <span>Email: <a href="mailto:{{ $designer->email }}">{{ $designer->email }}</a></span>
                            @if ($profile->instagram)
                                <span>Instagram: {{ '@'.ltrim($profile->instagram, '@') }}</span>
                            @endif
                        </div>
                    @else
                        <p class="text-muted mt-1 mb-0" style="font-size: 0.875rem;">
                            Контакты доступны только авторизованным пользователям.
                            <a href="{{ route('login') }}">Войти</a>
                        </p>
                    @endauth
                </div>
            </div>
        </section>

        <section class="grid grid--stats">
            <div class="stat-box">
                <div class="stat-box__value">{{ number_format((float) $profile->rating, 1) }}</div>
                <div class="stat-box__label">Рейтинг (из 100)</div>
            </div>
            <div class="stat-box">
                <div class="stat-box__value">{{ $averageRating !== null ? number_format($averageRating, 1) : '—' }}</div>
                <div class="stat-box__label">Средняя оценка</div>
            </div>
            <div class="stat-box">
                <div class="stat-box__value">{{ $reviewsCount }}</div>
                <div class="stat-box__label">Отзывов</div>
            </div>
            <div class="stat-box">
                <div class="stat-box__value">{{ $completedDealsCount }}</div>
                <div class="stat-box__label">Завершённых сделок</div>
            </div>
        </section>

        @if (! empty($profile->services))
            <section class="card">
                <h2 class="mt-0">Услуги и цены</h2>
                <table class="services-table">
                    <tbody>
                        @foreach ($profile->services as $service)
                            <tr>
                                <td>{{ $service['name'] ?? '' }}</td>
                                <td style="text-align: right; white-space: nowrap;">
                                    @if (isset($service['price_from']) && (int) $service['price_from'] > 0)
                                        от {{ number_format((int) $service['price_from'], 0, ',', ' ') }} ₸
                                    @else
                                        По договорённости
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif

        <section>
            <h2>Кейсы дизайнера ({{ $projects->total() }})</h2>
            @if ($projects->isEmpty())
                <div class="card text-muted">Опубликованных кейсов пока нет.</div>
            @else
                <div class="grid grid--projects">
                    @foreach ($projects as $project)
                        <article class="project-card">
                            <div class="project-card__media">
                                @if ($project->cover)
                                    <img src="{{ Storage::disk('public')->url($project->cover->thumb_path ?: $project->cover->path) }}" alt="{{ $project->title }}" loading="lazy">
                                @else
                                    <div class="project-card__placeholder">Нет фото</div>
                                @endif

                                @if ($profile->pinned_project_id === $project->id)
                                    <span class="badge badge--accent project-card__badge">Закреплён</span>
                                @elseif ($project->is_editors_choice)
                                    <span class="badge badge--approved project-card__badge">Выбор редакции</span>
                                @endif
                            </div>

                            <div class="project-card__body">
                                <h3 class="project-card__title">
                                    <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                                </h3>
                                <div class="project-card__meta">
                                    @if ($project->style)
                                        <span>{{ $project->style->name }}</span>
                                    @endif
                                    @if ($project->area_m2)
                                        <span>{{ rtrim(rtrim((string) $project->area_m2, '0'), '.') }} м²</span>
                                    @endif
                                    <span>❤ {{ $project->likes_count }}</span>
                                    <span>👁 {{ $project->views_count }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pagination">
                    {{ $projects->links() }}
                </div>
            @endif
        </section>

        <section>
            <h2>Отзывы заказчиков ({{ $reviewsCount }})</h2>
            @if ($reviews->isEmpty())
                <div class="card text-muted">Отзывов пока нет.</div>
            @else
                <div class="stack">
                    @foreach ($reviews as $review)
                        <article class="card">
                            <div class="row" style="justify-content: space-between;">
                                <strong>{{ $review->customer?->name ?? 'Заказчик' }}</strong>
                                <span class="badge badge--approved">{{ $review->rating }} / 5</span>
                            </div>
                            <p class="mb-0 mt-1">{{ $review->text }}</p>
                            @if ($review->designer_reply)
                                <div class="mt-2 text-muted" style="border-left: 3px solid var(--color-border); padding-left: 0.75rem;">
                                    <strong>Ответ дизайнера:</strong> {{ $review->designer_reply }}
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="pagination">
                    {{ $reviews->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
