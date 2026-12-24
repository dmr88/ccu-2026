@extends('layouts.app')

@section('title', 'Профиль | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="page-header">
            <h1>Редактирование профиля</h1>
            @if ($user->isDesigner() && $profile)
                <a href="{{ route('designers.show', $profile) }}" class="btn btn--ghost">Открыть публичный профиль</a>
            @endif
        </div>

        @if ($completeness)
            <div class="card mb-3">
                <div class="row" style="justify-content: space-between;">
                    <strong>Заполненность профиля: {{ $completeness['percent'] }}%</strong>
                </div>
                <div class="progress mt-1" role="progressbar" aria-valuenow="{{ $completeness['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress__bar" style="width: {{ $completeness['percent'] }}%"></div>
                </div>
                <ul class="checklist">
                    @foreach ($completeness['items'] as $item)
                        <li class="checklist__item {{ $item['completed'] ? 'checklist__item--done' : '' }}">
                            <span>{{ $item['completed'] ? '✓' : '○' }}</span>
                            <span>
                                <strong>{{ $item['label'] }}</strong>
                                @unless ($item['completed'])
                                    — <span class="text-muted">{{ $item['hint'] }}</span>
                                @endunless
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="stack">
            <form method="POST" action="{{ route('account.profile.update') }}" enctype="multipart/form-data" class="card stack">
                @csrf
                @method('PUT')

                <h2 class="mt-0 mb-0">Основная информация</h2>

                <div class="row">
                    @if ($user->avatar)
                        <img src="{{ Storage::disk('public')->url($user->avatar) }}" alt="{{ $user->name }}" class="avatar">
                    @else
                        <div class="avatar avatar--placeholder" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</div>
                    @endif

                    <div class="field" style="flex: 1; min-width: 220px;">
                        <label for="avatar" class="field__label">Аватар (JPG, PNG, WebP до 8 МБ)</label>
                        <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="field__input">
                        @if ($user->avatar)
                            <label class="checkbox mt-1">
                                <input type="checkbox" name="remove_avatar" value="1">
                                <span>Удалить текущий аватар</span>
                            </label>
                        @endif
                        @error('avatar')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="name" class="field__label">Имя / название студии</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="field__input">
                        @error('name')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="city_id" class="field__label">Город</label>
                        <select id="city_id" name="city_id" class="field__select">
                            <option value="">Не выбран</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected((string) old('city_id', $user->city_id) === (string) $city->id)>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('city_id')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="phone" class="field__label">Телефон</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+7 700 000 00 00" class="field__input">
                        <span class="field__hint">Контакты дизайнера видны только авторизованным пользователям.</span>
                        @error('phone')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled class="field__input">
                    </div>
                </div>

                @if ($user->isDesigner() && $profile)
                    <hr style="border: 0; border-top: 1px solid var(--color-border); width: 100%;">
                    <h2 class="mt-0 mb-0">Профиль дизайнера</h2>

                    <div class="field">
                        <label for="bio" class="field__label">О себе</label>
                        <textarea id="bio" name="bio" class="field__textarea">{{ old('bio', $profile->bio) }}</textarea>
                        <span class="field__hint">Минимум 200 символов для полной заполненности профиля.</span>
                        @error('bio')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-grid form-grid--3">
                        <div class="field">
                            <label for="experience_years" class="field__label">Опыт работы (лет)</label>
                            <input id="experience_years" type="number" name="experience_years" min="0" max="60" value="{{ old('experience_years', $profile->experience_years) }}" class="field__input">
                            @error('experience_years')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="instagram" class="field__label">Instagram</label>
                            <input id="instagram" type="text" name="instagram" value="{{ old('instagram', $profile->instagram) }}" placeholder="username" class="field__input">
                            @error('instagram')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="pinned_project_id" class="field__label">Закреплённый кейс</label>
                            <select id="pinned_project_id" name="pinned_project_id" class="field__select">
                                <option value="">Не закреплён</option>
                                @foreach ($approvedProjects as $projectOption)
                                    <option value="{{ $projectOption->id }}" @selected((string) old('pinned_project_id', $profile->pinned_project_id) === (string) $projectOption->id)>
                                        {{ $projectOption->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pinned_project_id')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="field">
                        <div class="row" style="justify-content: space-between;">
                            <span class="field__label">Услуги и цены «от» (₸)</span>
                            <button type="button" class="btn btn--ghost btn--sm" data-add-service>Добавить услугу</button>
                        </div>

                        @php
                            $services = old('services', $profile->services ?: [['name' => '', 'price_from' => '']]);
                        @endphp

                        <div class="stack mt-1" data-services-list>
                            @foreach ($services as $index => $service)
                                <div class="service-row">
                                    <input type="text" name="services[{{ $index }}][name]" value="{{ $service['name'] ?? '' }}" class="field__input" placeholder="Название услуги" maxlength="120">
                                    <input type="number" name="services[{{ $index }}][price_from]" value="{{ $service['price_from'] ?? '' }}" class="field__input" placeholder="Цена от, ₸" min="0">
                                    <button type="button" class="btn btn--ghost btn--sm" data-remove-service>Удалить</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <button type="submit" class="btn btn--primary">{{ __('site.common.save') }}</button>
                </div>
            </form>

            <form method="POST" action="{{ route('account.password.update') }}" class="card stack">
                @csrf
                @method('PUT')

                <h2 class="mt-0 mb-0">Смена пароля</h2>

                <div class="form-grid form-grid--3">
                    <div class="field">
                        <label for="current_password" class="field__label">Текущий пароль</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="field__input">
                        @error('current_password')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password" class="field__label">Новый пароль</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="field__input">
                        <span class="field__hint">Не менее 8 символов, буквы и цифры.</span>
                        @error('password')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password_confirmation" class="field__label">Подтверждение пароля</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="field__input">
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn--ghost">Обновить пароль</button>
                </div>
            </form>
        </div>
    </div>
@endsection
