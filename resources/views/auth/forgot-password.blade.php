@extends('layouts.app')

@section('title', 'Восстановление пароля | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">Восстановление пароля</h1>
            <p class="text-muted">Укажите email, и мы отправим ссылку для сброса пароля.</p>

            <form method="POST" action="{{ route('password.email') }}" class="stack">
                @csrf

                <div class="field">
                    <label for="email" class="field__label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="field__input">
                    @error('email')
                        <span class="field__error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn--primary">Отправить ссылку</button>
            </form>

            <p class="mt-2 mb-0">
                <a href="{{ route('login') }}">Вернуться ко входу</a>
            </p>
        </div>
    </div>
@endsection
