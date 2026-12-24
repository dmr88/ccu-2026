@extends('layouts.app')

@section('title', 'Доступ запрещён | '.config('app.name'))

@section('content')
    <div class="container">
        <div class="card auth-card">
            <h1 class="mt-0">403 — Доступ запрещён</h1>
            <p class="text-muted">У вас недостаточно прав для просмотра этой страницы.</p>
            <a href="{{ route('home') }}" class="btn btn--primary">На главную</a>
        </div>
    </div>
@endsection
