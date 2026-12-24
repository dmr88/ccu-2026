@extends('layouts.app')

@section('title', 'Личный кабинет | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="page-header">
            <div>
                <h1>Здравствуйте, {{ $user->name }}</h1>
                <span class="badge">{{ $user->role->label() }}</span>
            </div>
            <div class="row">
                <a href="{{ route('account.profile.edit') }}" class="btn btn--ghost">Редактировать профиль</a>
                @if ($user->isDesigner() && $user->designerProfile)
                    <a href="{{ route('designers.show', $user->designerProfile) }}" class="btn btn--ghost">Публичная страница</a>
                @endif
                @if ($user->isDesigner())
                    <a href="{{ route('account.projects.create') }}" class="btn btn--primary">Новый кейс</a>
                @endif
            </div>
        </div>

        @if ($completeness)
            <div class="card mb-3">
                <div class="row" style="justify-content: space-between;">
                    <h2 class="mt-0 mb-0">Заполненность профиля: {{ $completeness['percent'] }}%</h2>
                    <a href="{{ route('account.profile.edit') }}">Дополнить</a>
                </div>
                <div class="progress mt-1" role="progressbar" aria-valuenow="{{ $completeness['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress__bar" style="width: {{ $completeness['percent'] }}%"></div>
                </div>
                <ul class="checklist">
                    @foreach ($completeness['items'] as $item)
                        <li class="checklist__item {{ $item['completed'] ? 'checklist__item--done' : '' }}">
                            <span>{{ $item['completed'] ? '✓' : '○' }}</span>
                            <div>
                                <strong>{{ $item['label'] }}</strong>
                                @unless ($item['completed'])
                                    <div class="text-muted">{{ $item['hint'] }}</div>
                                @endunless
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($projectStats)
            <div class="grid grid--stats mb-3">
                <div class="stat-box">
                    <div class="stat-box__value">{{ $projectStats['total'] }}</div>
                    <div class="stat-box__label">Всего кейсов</div>
                </div>
                <div class="stat-box">
                    <div class="stat-box__value">{{ $projectStats['approved'] }}</div>
                    <div class="stat-box__label">Опубликовано</div>
                </div>
                <div class="stat-box">
                    <div class="stat-box__value">{{ $projectStats['pending'] }}</div>
                    <div class="stat-box__label">На модерации</div>
                </div>
                <div class="stat-box">
                    <div class="stat-box__value">{{ $projectStats['draft'] }}</div>
                    <div class="stat-box__label">Черновики</div>
                </div>
                <div class="stat-box">
                    <div class="stat-box__value">{{ $projectStats['rejected'] }}</div>
                    <div class="stat-box__label">Отклонено</div>
                </div>
            </div>
            <a href="{{ route('account.projects.index') }}" class="btn btn--ghost">Перейти к моим кейсам</a>
        @else
            <div class="card">
                <p class="mt-0 mb-0 text-muted">
                    Разделы заявок, избранного и уведомлений будут подключены на следующем этапе.
                </p>
            </div>
        @endif
    </div>
@endsection
