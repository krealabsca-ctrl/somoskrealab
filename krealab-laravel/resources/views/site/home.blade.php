@php
    $t = trans('site');
    $lang = app()->getLocale();
    $urlFor = fn (string $l) => $l === 'es' ? route('home') : route('home.locale', $l);
    $services = array_merge(array_column($t['services']['items'], 'title'), [$t['contact']['other']]);
    $contactStatus = session('contact_status');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $t['meta']['title'] }}</title>
    <meta name="description" content="{{ $t['meta']['description'] }}">
    <link rel="canonical" href="{{ $urlFor($lang) }}">
    @foreach ($locales as $l)
        <link rel="alternate" hreflang="{{ $l }}" href="{{ $urlFor($l) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route('home') }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $t['meta']['title'] }}">
    <meta property="og:description" content="{{ $t['meta']['description'] }}">
    <meta property="og:url" content="{{ $urlFor($lang) }}">
    <meta property="og:image" content="{{ asset('logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    @if ($turnstileKey)
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</head>
<body>

    <div class="loader" id="loader">
        <img class="loader-logo-img" src="{{ asset('logo.png') }}" alt="Krealab">
        <div class="loader-bar"><span id="loaderBar"></span></div>
        <div class="loader-pct" id="loaderPct">0%</div>
    </div>

    <div class="bg-grid"></div>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="scroll-progress" id="scrollProgress"></div>

    {{-- NAV --}}
    <header class="nav" id="nav">
        <a href="#inicio" class="brand" data-cursor="hover">
            <img class="brand-logo" src="{{ asset('logo.png') }}" alt="Krealab">
        </a>
        <nav class="nav-links">
            <a href="#inicio" data-cursor="hover">{{ $t['nav']['inicio'] }}</a>
            <a href="#estudio" data-cursor="hover">{{ $t['nav']['estudio'] }}</a>
            <a href="#trabajo" data-cursor="hover">{{ $t['nav']['trabajo'] }}</a>
            <a href="#servicios" data-cursor="hover">{{ $t['nav']['servicios'] }}</a>
            <a href="#contacto" data-cursor="hover">{{ $t['nav']['contacto'] }}</a>
        </nav>
        <div class="nav-right">
            <div class="lang-switch" role="group" aria-label="Idioma">
                @foreach ($locales as $l)
                    <a href="{{ $urlFor($l) }}" class="lang-btn{{ $lang === $l ? ' active' : '' }}" data-cursor="hover"
                       hreflang="{{ $l }}" @if ($lang === $l) aria-current="true" @endif>{{ strtoupper($l) }}</a>
                @endforeach
            </div>
            <button type="button" class="btn-chat" data-open-contact data-cursor="hover">
                <span class="dot"></span> {{ $t['nav']['chat'] }}
            </button>
        </div>
        <button class="nav-toggle" id="navToggle" aria-label="Menú"><span></span><span></span></button>
    </header>

    {{-- HERO --}}
    <section class="hero" id="inicio">
        <div class="hero-inner">
            <p class="hero-eyebrow reveal">{{ $t['hero']['eyebrow'] }}</p>
            <h1 class="hero-title">
                <span class="line"><span>{{ $t['hero']['t1'] }}</span></span>
                <span class="line"><span>{{ $t['hero']['t2'] }} <em>{{ $t['hero']['em'] }}</em></span></span>
                @if ($t['hero']['t3'])
                    <span class="line"><span>{{ $t['hero']['t3'] }}</span></span>
                @endif
            </h1>
            <p class="hero-sub reveal">{{ $t['hero']['sub'] }}</p>
            <div class="hero-cta reveal">
                <a href="#trabajo" class="btn-primary" data-cursor="hover">{{ $t['hero']['ctaWork'] }} <span class="arrow">→</span></a>
                <button type="button" class="btn-ghost" data-open-contact data-cursor="hover">{{ $t['hero']['ctaStart'] }}</button>
            </div>
        </div>
        <div class="hero-scroll">
            <span>{{ $t['hero']['scroll'] }}</span>
            <div class="scroll-line"><span></span></div>
        </div>
        <div class="hero-orb" id="heroOrb">
            @include('site._hero-visual')
        </div>
    </section>

    {{-- MARQUEE --}}
    <div class="marquee" aria-hidden="true">
        <div class="marquee-track">
            @foreach (array_merge($t['marquee'], $t['marquee']) as $item)
                <span>{{ $item }}</span><span class="sep">⬡</span>
            @endforeach
        </div>
    </div>

    {{-- ESTUDIO --}}
    <section class="studio" id="estudio">
        <div class="section-head">
            <span class="tag reveal">{{ $t['studio']['tag'] }}</span>
            @include('site._reveal-words', ['text' => $t['studio']['h2']])
        </div>
        <div class="studio-grid">
            <p class="studio-lead reveal">{{ $t['studio']['lead'] }}</p>
            <div class="studio-stats">
                @foreach ([[120, '+'], [45, '+'], [98, '%'], [7, '+']] as $i => [$num, $suffix])
                    <div class="stat reveal">
                        <span class="num" data-count="{{ $num }}">{{ $num }}</span><span class="plus">{{ $suffix }}</span>
                        <p>{{ $t['studio']['stats'][$i] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PORTAFOLIO (solo lectura; se administra desde el panel) --}}
    <section class="work" id="trabajo">
        <div class="section-head work-head">
            <div>
                <span class="tag reveal">{{ $t['work']['tag'] }}</span>
                @include('site._reveal-words', ['text' => $t['work']['h2']])
            </div>
            <div class="work-head-right reveal">
                <p>{{ $t['work']['intro'] }}</p>
            </div>
        </div>

        @if ($categories->count() > 1)
            <div class="work-filters" id="workFilters">
                <button class="filter active" data-filter="all" data-cursor="hover">{{ $t['work']['filterAll'] }}</button>
                @foreach ($categories as $key => $label)
                    <button class="filter" data-filter="{{ $key }}" data-cursor="hover">{{ $label }}</button>
                @endforeach
            </div>
        @endif

        <div class="work-grid" id="workGrid">
            @forelse ($projects as $p)
                @php $tag = $p->link ? 'a' : 'article'; @endphp
                <{{ $tag }} class="work-card{{ $p->is_featured ? ' is-featured' : '' }}" data-category="{{ $p->category }}"
                    @if ($p->link) href="{{ $p->link }}" target="_blank" rel="noopener noreferrer nofollow" @endif>
                    @if ($p->imageUrl())
                        <img class="thumb" src="{{ $p->imageUrl() }}" alt="{{ $p->title }}" loading="lazy" decoding="async">
                    @else
                        <div class="thumb placeholder"><span>{{ $p->initial() }}</span></div>
                    @endif
                    <div class="overlay">
                        <span class="cat">{{ $p->categoryLabel() }}</span>
                        <h3>{{ $p->title }}</h3>
                        <p class="meta">{{ collect([$p->client, $p->year])->filter()->implode(' · ') }}</p>
                        @if ($p->description)
                            <p class="desc">{{ $p->description }}</p>
                        @endif
                    </div>
                </{{ $tag }}>
            @empty
                <div class="work-empty">{{ $t['work']['emptyTitle'] }}</div>
            @endforelse
            <div class="work-empty" id="workEmpty" hidden>{{ $t['work']['emptyTitle'] }}</div>
        </div>
    </section>

    {{-- SERVICIOS --}}
    <section class="services" id="servicios">
        <div class="section-head">
            <span class="tag reveal">{{ $t['services']['tag'] }}</span>
            @include('site._reveal-words', ['text' => $t['services']['h2']])
        </div>
        <div class="services-list">
            @foreach ($t['services']['items'] as $i => $s)
                <article class="service reveal" data-cursor="hover">
                    <span class="service-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="service-main">
                        <h3>{{ $s['title'] }}</h3>
                        <p>{{ $s['desc'] }}</p>
                    </div>
                    <ul class="service-tags">
                        @foreach ($s['tags'] as $tag)
                            <li>{{ $tag }}</li>
                        @endforeach
                    </ul>
                    <span class="service-arrow">↗</span>
                </article>
            @endforeach
        </div>
    </section>

    {{-- PROCESO --}}
    <section class="process">
        <div class="section-head">
            <span class="tag reveal">{{ $t['process']['tag'] }}</span>
            @include('site._reveal-words', ['text' => $t['process']['h2']])
        </div>
        <div class="process-grid">
            @foreach ($t['process']['steps'] as $i => $step)
                <div class="step reveal">
                    <span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h4>{{ $step['title'] }}</h4>
                    <p>{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="cta" id="contacto">
        <div class="cta-card">
            <div class="cta-text">
                <span class="tag reveal">{{ $t['cta']['tag'] }}</span>
                <h2 class="cta-title">
                    <span class="line"><span>{{ $t['cta']['t1'] }}</span></span>
                    <span class="line"><span>{{ $t['cta']['t2'] }}</span></span>
                </h2>
                <p class="reveal">{{ $t['cta']['p'] }}</p>
                @if ($contactStatus === 'ok')
                    <p class="cta-flash" role="status">{{ $t['contact']['okText'] }}</p>
                @elseif ($contactStatus === 'error')
                    <p class="cta-flash is-error" role="alert">{{ $t['contact']['errInvalid'] }}</p>
                @endif
            </div>
            <button type="button" class="btn-primary btn-on-brand big reveal" data-open-contact data-cursor="hover">
                {{ $t['hero']['ctaStart'] }} <span class="arrow">→</span>
            </button>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="footer">
        <div class="footer-top">
            <a href="#inicio" class="brand footer-brand" data-cursor="hover">
                <img class="brand-logo" src="{{ asset('logo.png') }}" alt="Krealab">
            </a>
            <div class="footer-cols">
                <div class="footer-col">
                    <h5>{{ $t['footer']['navega'] }}</h5>
                    <a href="#inicio" data-cursor="hover">{{ $t['nav']['inicio'] }}</a>
                    <a href="#estudio" data-cursor="hover">{{ $t['nav']['estudio'] }}</a>
                    <a href="#trabajo" data-cursor="hover">{{ $t['nav']['trabajo'] }}</a>
                    <a href="#servicios" data-cursor="hover">{{ $t['nav']['servicios'] }}</a>
                </div>
                <div class="footer-col">
                    <h5>{{ $t['footer']['social'] }}</h5>
                    <a href="#" data-cursor="hover">LinkedIn</a>
                    <a href="#" data-cursor="hover">Instagram</a>
                    <a href="#" data-cursor="hover">Behance</a>
                    <a href="#" data-cursor="hover">X / Twitter</a>
                </div>
                <div class="footer-col">
                    <h5>{{ $t['footer']['contacto'] }}</h5>
                    <a href="mailto:ventas@somoskrealab.com" data-cursor="hover">ventas@somoskrealab.com</a>
                    <a href="tel:+584121698252" data-cursor="hover">+58 412-1698252</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} {{ $t['footer']['copy'] }}</p>
            <a class="footer-enterprise" href="{{ route('admin.login') }}" rel="nofollow">Enterprise</a>
            <button class="go-up" id="goUp" data-cursor="hover">{{ $t['footer']['up'] }} ↑</button>
        </div>
    </footer>

    {{-- MODAL DE CONTACTO --}}
    <div class="admin-overlay" id="contactOverlay">
        <div class="admin-panel contact-panel" role="dialog" aria-modal="true" aria-labelledby="contactTitle">
            <button class="admin-close" id="contactClose" type="button" aria-label="{{ $t['contact']['close'] }}">✕</button>
            <div id="contactFormWrap">
                <span class="contact-tag">{{ $t['contact']['tag'] }}</span>
                <h3 id="contactTitle">{{ $t['contact']['title'] }}</h3>
                <p class="admin-note" style="margin-bottom:0">{{ $t['contact']['intro'] }}</p>

                <form class="admin-form contact-form" id="contactForm" method="POST" action="{{ route('contact.store') }}" novalidate
                      data-msg-invalid="{{ $t['contact']['errInvalid'] }}"
                      data-msg-links="{{ $t['contact']['errLinks'] }}"
                      data-msg-rate="{{ $t['contact']['errRate'] }}"
                      data-msg-sending="{{ $t['contact']['sending'] }}">
                    @csrf
                    <input type="hidden" name="_t" value="{{ $formToken }}">
                    <input type="hidden" name="locale" value="{{ $lang }}">
                    {{-- Honeypot anti-spam: los humanos no lo ven --}}
                    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <label>{{ $t['contact']['name'] }}
                        <input id="cNombre" name="nombre" required minlength="2" maxlength="120" autocomplete="name" value="{{ old('nombre') }}">
                    </label>
                    <label>{{ $t['contact']['email'] }}
                        <input name="correo" type="email" required maxlength="160" autocomplete="email" value="{{ old('correo') }}">
                    </label>
                    <label>{{ $t['contact']['service'] }}
                        <select name="servicio">
                            @foreach ($services as $s)
                                <option @selected(old('servicio') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>{{ $t['contact']['message'] }}
                        <textarea name="mensaje" required rows="4" minlength="10" maxlength="4000">{{ old('mensaje') }}</textarea>
                    </label>

                    @if ($turnstileKey)
                        <div class="cf-turnstile" data-sitekey="{{ $turnstileKey }}" data-theme="dark"></div>
                    @endif

                    <button type="submit" class="btn-primary contact-submit" id="contactSubmit">
                        <span class="label">{{ $t['contact']['send'] }}</span> <span class="arrow">→</span>
                    </button>
                    <p class="contact-err" id="contactErr" role="alert" hidden>
                        <span class="msg">{{ $t['contact']['err'] }}</span>
                        <a href="mailto:ventas@somoskrealab.com">ventas@somoskrealab.com</a>
                    </p>
                    <p class="contact-foot">{{ $t['contact']['foot'] }}</p>
                </form>
            </div>
            <div class="contact-ok" id="contactOk" hidden>
                <h3 style="margin:0">{{ $t['contact']['okTitle'] }}</h3>
                <p>{{ $t['contact']['okText'] }}</p>
                <button type="button" class="btn-primary" id="contactDone">{{ $t['contact']['close'] }}</button>
            </div>
        </div>
    </div>
</body>
</html>
