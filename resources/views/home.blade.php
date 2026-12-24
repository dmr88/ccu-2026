@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>{{ __('site.hero_title') }}</h1>
            <p>{{ __('site.description') }}</p>
        </div>
    </section>
@endsection
