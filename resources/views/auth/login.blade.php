@extends('layouts.app')

@section('title', 'Вход | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">Вход в аккаунт</h1>

            <form method="POST" action="{{ route('login') }}" class="stack">
                @csrf

                <div class="field">
                    <label for="email" class="field__label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="field__input">
                    @error('email')
                        <span class="field__error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password" class="field__label">Пароль</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="field__input">
                    @error('password')
                        <span class="field__error">{{ $message }}</span>
                    @enderror
                </div>

                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Запомнить меня</span>
                </label>

                <button type="submit" class="btn btn--primary">Войти</button>
            </form>

            <div class="row mt-2">
                <a href="{{ route('password.request') }}">Забыли пароль?</a>
                <a href="{{ route('register') }}">Создать аккаунт</a>
            </div>
        </div>
    </div>
@endsection
