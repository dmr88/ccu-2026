@extends('layouts.app')

@section('title', 'Регистрация | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">Регистрация</h1>

            <form method="POST" action="{{ route('register') }}" class="stack">
                @csrf

                <div class="field">
                    <label for="name" class="field__label">Имя или название студии</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="field__input">
                    @error('name')
                        <span class="field__error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="email" class="field__label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="field__input">
                    @error('email')
                        <span class="field__error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="role" class="field__label">Роль</label>
                    <select id="role" name="role" required class="field__select">
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected(old('role', 'customer') === $role->value)>
                                {{ $role->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <span class="field__error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="city_id" class="field__label">Город</label>
                    <select id="city_id" name="city_id" class="field__select">
                        <option value="">Не выбран</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected((string) old('city_id') === (string) $city->id)>
                                {{ $city->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('city_id')
                        <span class="field__error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password" class="field__label">Пароль</label>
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

                <label class="checkbox">
                    <input type="checkbox" name="consent" value="1" required {{ old('consent') ? 'checked' : '' }}>
                    <span>Соглашаюсь на обработку персональных данных.</span>
                </label>
                @error('consent')
                    <span class="field__error">{{ $message }}</span>
                @enderror

                <button type="submit" class="btn btn--primary">Зарегистрироваться</button>
            </form>

            <p class="mt-2 mb-0 text-muted">
                Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
            </p>
        </div>
    </div>
@endsection
