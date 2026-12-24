@extends('layouts.app')

@section('title', 'Новый пароль | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">Установка нового пароля</h1>

            <form method="POST" action="{{ route('password.update') }}" class="stack">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="field">
                    <label for="email" class="field__label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="field__input">
                    @error('email')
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

                <button type="submit" class="btn btn--primary">Сохранить пароль</button>
            </form>
        </div>
    </div>
@endsection
