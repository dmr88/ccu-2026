@extends('layouts.app')

@section('title', 'Новый кейс | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="page-header">
            <h1>Создание кейса</h1>
            <a href="{{ route('account.projects.index') }}" class="btn btn--ghost">{{ __('site.common.back') }}</a>
        </div>

        <form method="POST" action="{{ route('account.projects.store') }}" enctype="multipart/form-data" class="card stack">
            @csrf

            @include('account.projects._form')

            <div class="field">
                <label for="images" class="field__label">Изображения (JPG, PNG, WebP до 8 МБ; от 3 до 30 для публикации)</label>
                <input id="images" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="field__input">
                <span class="field__hint">После сохранения можно выбрать обложку, настроить порядок перетаскиванием и отметить фото «до» / «после».</span>
                @error('images')
                    <span class="field__error">{{ $message }}</span>
                @enderror
                @error('images.*')
                    <span class="field__error">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <button type="submit" class="btn btn--ghost">Сохранить черновик</button>
                <button type="submit" name="submit_for_moderation" value="1" class="btn btn--primary">Сохранить и отправить на модерацию</button>
            </div>
        </form>
    </div>
@endsection
