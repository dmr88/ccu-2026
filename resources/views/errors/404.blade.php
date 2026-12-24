@extends('layouts.app')

@section('title', 'Страница не найдена | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">404 — Страница не найдена</h1>
            <p class="text-muted">Возможно, страница была удалена или адрес указан с ошибкой.</p>
            <a href="{{ route('home') }}" class="btn btn--primary">На главную</a>
        </div>
    </div>
@endsection
