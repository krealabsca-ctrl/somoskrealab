@php
    $t = $t ?? trans('site');
    $base = $onHome ? '' : route('home');
@endphp
    <header class="nav" id="nav">
        <a href="{{ $base }}#inicio" class="brand" data-cursor="hover">
            <img class="brand-logo" src="{{ asset('logo.png') }}" alt="Krealab">
        </a>
        <nav class="nav-links">
            <a href="{{ $base }}#inicio" data-cursor="hover">{{ $t['nav']['inicio'] }}</a>
            <a href="{{ $base }}#estudio" data-cursor="hover">{{ $t['nav']['estudio'] }}</a>
            <a href="{{ $base }}#trabajo" data-cursor="hover">{{ $t['nav']['trabajo'] }}</a>
            <a href="{{ $base }}#servicios" data-cursor="hover">{{ $t['nav']['servicios'] }}</a>
            <a href="{{ route('blog.index') }}" @if (request()->routeIs('blog.*')) aria-current="page" @endif>{{ $t['nav']['blog'] }}</a>
            <a href="{{ $base }}#contacto" data-cursor="hover">{{ $t['nav']['contacto'] }}</a>
        </nav>
        <div class="nav-right">
            @if ($onHome)
            <div class="lang-switch" role="group" aria-label="Idioma">
                @foreach ($locales as $l)
                    <a href="{{ $urlFor($l) }}" class="lang-btn{{ $lang === $l ? ' active' : '' }}" data-cursor="hover"
                       hreflang="{{ $l }}" @if ($lang === $l) aria-current="true" @endif>{{ strtoupper($l) }}</a>
                @endforeach
            </div>
            @endif
            @if ($onHome)
            <button type="button" class="btn-chat" data-open-contact data-cursor="hover">
                <span class="dot"></span> {{ $t['nav']['chat'] }}
            </button>
            @else
            <a href="{{ route('home') }}#contacto" class="btn-chat"><span class="dot"></span> {{ $t['nav']['chat'] }}</a>
            @endif
        </div>
        <button class="nav-toggle" id="navToggle" aria-label="Menú"><span></span><span></span></button>
    </header>
