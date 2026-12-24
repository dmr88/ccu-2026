<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', __('site.description'))">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a href="{{ route('home') }}" class="site-header__logo">{{ config('app.name') }}</a>

            <nav class="site-nav" aria-label="Основная навигация">
                @auth
                    <a href="{{ route('account.dashboard') }}" class="site-nav__link">{{ __('site.nav.account') }}</a>
                    @if (auth()->user()->isDesigner())
                        <a href="{{ route('account.projects.index') }}" class="site-nav__link">{{ __('site.nav.my_projects') }}</a>
                    @endif
                    <a href="{{ route('account.profile.edit') }}" class="site-nav__link">{{ __('site.nav.profile') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="site-nav__form">
                        @csrf
                        <button type="submit" class="btn btn--ghost btn--sm">{{ __('site.nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="site-nav__link">{{ __('site.nav.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--sm">{{ __('site.nav.register') }}</a>
                @endauth
            </nav>
        </div>
    </header>

    @auth
        @if (! auth()->user()->hasVerifiedEmail())
            <div class="banner banner--warning" role="status">
                <div class="container banner__inner">
                    <span>{{ __('site.auth.verify_banner') }}</span>
                    <a href="{{ route('verification.notice') }}">{{ __('site.auth.verify_action') }}</a>
                </div>
            </div>
        @endif
    @endauth

    <main class="site-main">
        @if (session('status'))
            <div class="container">
                <div class="alert alert--success" role="status">{{ session('status') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="container">
                <div class="alert alert--error" role="alert">
                    <strong>Проверьте заполнение формы:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </div>
    </footer>

    <div class="modal" id="confirm-modal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div class="modal__backdrop" data-modal-close></div>
        <div class="modal__dialog">
            <h2 id="confirm-modal-title" class="modal__title">{{ __('site.common.confirm_title') }}</h2>
            <p class="modal__text" data-confirm-message></p>
            <div class="modal__actions">
                <button type="button" class="btn btn--ghost" data-modal-close>{{ __('site.common.cancel') }}</button>
                <button type="button" class="btn btn--danger" data-confirm-accept>{{ __('site.common.delete') }}</button>
            </div>
        </div>
    </div>
</body>
</html>
