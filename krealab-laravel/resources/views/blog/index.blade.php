@extends('blog.layout', ['seo' => [
    'title' => $category
        ? config('krealab.blog_categories')[$category].' — Blog de Krealab'
        : 'Blog de Krealab — IA, visión computacional y transformación digital',
    'description' => $category
        ? 'Artículos sobre '.mb_strtolower(config('krealab.blog_categories')[$category]).' escritos por el equipo de Krealab: guías prácticas, casos reales y tendencias.'
        : 'Guías y casos reales sobre inteligencia artificial, visión computacional, desarrollo de software, marketing y transformación digital para empresas.',
    'canonical' => $posts->currentPage() > 1 ? $posts->url($posts->currentPage()) : ($category ? route('blog.category', $category) : route('blog.index')),
    'robots' => $posts->currentPage() > 1 ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1',
]])

@section('schema')
    {!! \App\Support\Schema::render(
        \App\Support\Schema::organization(),
        [
            '@type' => 'Blog',
            '@id' => route('blog.index').'#blog',
            'url' => route('blog.index'),
            'name' => 'Blog de Krealab',
            'inLanguage' => 'es',
            'publisher' => ['@id' => url('/').'#organization'],
            'blogPost' => $posts->map(fn ($p) => ['@type' => 'BlogPosting', 'headline' => $p->title, 'url' => $p->url(), 'datePublished' => $p->published_at->toIso8601String()])->all(),
        ],
        \App\Support\Schema::breadcrumbs(array_filter([
            ['Inicio', route('home')],
            ['Blog', route('blog.index')],
            $category ? [config('krealab.blog_categories')[$category], route('blog.category', $category)] : null,
        ]))
    ) !!}
@endsection

@section('content')
<header class="blog-hero">
    <nav class="crumbs" aria-label="Ruta">
        <a href="{{ route('home') }}">Inicio</a><span>/</span>
        @if ($category)
            <a href="{{ route('blog.index') }}">Blog</a><span>/</span><span aria-current="page">{{ config('krealab.blog_categories')[$category] }}</span>
        @else
            <span aria-current="page">Blog</span>
        @endif
    </nav>
    <span class="tag">[ Laboratorio de ideas ]</span>
    <h1>{{ $category ? config('krealab.blog_categories')[$category] : 'Blog: IA, visión computacional y tecnología que hace crecer empresas' }}</h1>
    <p class="blog-lead">Lo que aprendemos construyendo productos digitales, sistemas de inteligencia artificial y marcas: explicado sin humo y con casos reales.</p>

    @if ($categories->count() > 1)
        <nav class="blog-cats" aria-label="Categorías">
            <a href="{{ route('blog.index') }}" @class(['active' => ! $category])>Todo</a>
            @foreach ($categories as $key => $label)
                <a href="{{ route('blog.category', $key) }}" @class(['active' => $category === $key])>{{ $label }}</a>
            @endforeach
        </nav>
    @endif
</header>

@if ($posts->isEmpty())
    <p class="blog-empty">Muy pronto publicaremos nuestros primeros artículos.</p>
@else
    <section class="post-grid" aria-label="Artículos">
        @foreach ($posts as $post)
            @include('blog._card', ['post' => $post, 'level' => 2])
        @endforeach
    </section>

    @if ($posts->hasPages())
        <nav class="blog-pages" aria-label="Paginación">
            @if ($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}" rel="prev">← Anteriores</a>@endif
            <span>Página {{ $posts->currentPage() }} de {{ $posts->lastPage() }}</span>
            @if ($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}" rel="next">Siguientes →</a>@endif
        </nav>
    @endif
@endif

@include('blog._cta')
@endsection
