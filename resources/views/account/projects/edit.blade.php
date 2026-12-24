@extends('layouts.app')

@section('title', 'Редактирование кейса | '.config('app.name'))

@section('content')
    <div class="container stack">
        <div class="page-header mb-0">
            <div>
                <h1>{{ $project->title }}</h1>
                <div class="row mt-1">
                    <span class="badge badge--{{ $project->status->value }}">{{ $project->status->label() }}</span>
                    <a href="{{ route('projects.show', $project) }}">Открыть страницу кейса</a>
                </div>
            </div>
            <div class="row">
                <a href="{{ route('account.projects.index') }}" class="btn btn--ghost">{{ __('site.common.back') }}</a>
                @can('submit', $project)
                    <form method="POST" action="{{ route('account.projects.submit', $project) }}">
                        @csrf
                        <button type="submit" class="btn btn--primary">Отправить на модерацию</button>
                    </form>
                @endcan
            </div>
        </div>

        @if ($project->status === \App\Enums\ProjectStatus::Approved)
            <div class="alert alert--warning mb-0">
                При сохранении изменений опубликованный кейс автоматически вернётся на модерацию.
            </div>
        @endif

        @if ($project->status === \App\Enums\ProjectStatus::Rejected && $project->reject_reason)
            <div class="alert alert--error mb-0">
                <strong>Кейс отклонён:</strong> {{ $project->reject_reason }}
            </div>
        @endif

        <form method="POST" action="{{ route('account.projects.update', $project) }}" enctype="multipart/form-data" class="card stack">
            @csrf
            @method('PUT')

            @include('account.projects._form')

            <div class="row">
                <button type="submit" class="btn btn--primary">{{ __('site.common.save') }}</button>
            </div>
        </form>

        <section class="card stack">
            <div class="row" style="justify-content: space-between;">
                <h2 class="mt-0 mb-0">Галерея ({{ $project->images->count() }} / 30)</h2>
                <span class="text-muted">Перетаскивайте карточки, чтобы изменить порядок.</span>
            </div>

            <form method="POST" action="{{ route('account.projects.images.store', $project) }}" enctype="multipart/form-data" class="row">
                @csrf
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required class="field__input" style="max-width: 420px;">
                <button type="submit" class="btn btn--ghost">Загрузить фото</button>
            </form>

            @if ($project->images->isNotEmpty())
                <div class="image-list" data-sortable-images data-order-url="{{ route('account.projects.images.order', $project) }}">
                    @foreach ($project->images as $image)
                        <div class="image-item" draggable="true" data-image-id="{{ $image->id }}">
                            <img src="{{ Storage::disk('public')->url($image->thumb_path ?: $image->path) }}" alt="{{ $project->title }}" class="image-item__img">

                            <div class="row" style="justify-content: space-between;">
                                @if ($image->is_cover)
                                    <span class="badge badge--accent">Обложка</span>
                                @else
                                    <form method="POST" action="{{ route('account.projects.images.cover', [$project, $image]) }}">
                                        @csrf
                                        <button type="submit" class="btn btn--ghost btn--sm">Сделать обложкой</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('account.projects.images.destroy', [$project, $image]) }}" data-confirm="Удалить это изображение?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">×</button>
                                </form>
                            </div>

                            <form method="POST" action="{{ route('account.projects.images.kind', [$project, $image]) }}" class="row">
                                @csrf
                                @method('PATCH')
                                <select name="kind" class="field__select" aria-label="Тип изображения" onchange="this.form.submit()">
                                    @foreach ($imageKinds as $kind)
                                        <option value="{{ $kind->value }}" @selected($image->kind === $kind)>
                                            {{ $kind->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">Изображения ещё не загружены. Для отправки на модерацию нужно минимум 3 фото.</p>
            @endif
        </section>

        <div class="card row" style="justify-content: space-between;">
            <span class="text-muted">Удаление кейса переместит его в архив (мягкое удаление).</span>
            <form method="POST" action="{{ route('account.projects.destroy', $project) }}" data-confirm="Удалить кейс «{{ $project->title }}»?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--danger">{{ __('site.common.delete') }} кейс</button>
            </form>
        </div>
    </div>
@endsection
