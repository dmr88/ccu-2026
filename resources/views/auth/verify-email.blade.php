@extends('layouts.app')

@section('title', 'Подтверждение email | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">Подтвердите email</h1>
            <p class="text-muted">
                Мы отправили письмо со ссылкой на <strong>{{ auth()->user()->email }}</strong>.
                Без подтверждения нельзя публиковать кейсы и отправлять заявки.
            </p>

            <form method="POST" action="{{ route('verification.send') }}" class="stack">
                @csrf
                <button type="submit" class="btn btn--primary">Отправить письмо повторно</button>
            </form>

            <p class="mt-2 mb-0">
                <a href="{{ route('account.dashboard') }}">Перейти в личный кабинет</a>
            </p>
        </div>
    </div>
@endsection
