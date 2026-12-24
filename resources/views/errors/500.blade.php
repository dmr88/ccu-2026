@extends('layouts.app')

@section('title', 'Ошибка сервера | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">500 — Внутренняя ошибка сервера</h1>
            <p class="text-muted">Что-то пошло не так. Попробуйте обновить страницу позже.</p>
            <a href="{{ route('home') }}" class="btn btn--primary">На главную</a>
        </div>
    </div>
@endsection
