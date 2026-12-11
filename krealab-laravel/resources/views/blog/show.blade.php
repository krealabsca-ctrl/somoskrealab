@extends('blog.layout', ['seo' => [
    'title' => $post->seoTitle().' | Krealab',
    'description' => $post->seoDescription(),
    'canonical' => $post->url(),
    'type' => 'article',
    'image' => $post->coverUrl() ?? asset('logo.png'),
    'image_alt' => $post->cover_alt ?: $post->title,
    'published' => $post->published_at->toIso8601String(),
    'modified' => $post->updated_at->toIso8601String(),
]])

@section('schema')
    {!! \App\Support\Schema::render(
        \App\Support\Schema::organization(),
        \App\Support\Schema::article($post),
        \App\Support\Schema::breadcrumbs([
            ['Inicio', route('home')],
            ['Blog', route('blog.index')],
            [$post->categoryLabel(), route('blog.category', $post->category)],
            [$post->title, $post->url()],
        ])
    ) !!}
@endsection

@section('content')
<article class="post">
    <header class="post-head">
        <nav class="crumbs" aria-label="Ruta">
            <a href="{{ route('home') }}">Inicio</a><span>/</span>
            <a href="{{ route('blog.index') }}">Blog</a><span>/</span>
            <a href="{{ route('blog.category', $post->category) }}">{{ $post->categoryLabel() }}</a>
        </nav>
        <h1>{{ $post->title }}</h1>
        @if ($post->excerpt)<p class="post-lead">{{ $post->excerpt }}</p>@endif
        <p class="post-meta">
            @if ($post->author)<span>Por {{ $post->author->name }}</span><span>·</span>@endif
            <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->timezone('America/Caracas')->translatedFormat('j \d\e F \d\e Y') }}</time>
            <span>·</span><span>{{ $post->readingMinutes() }} min de lectura</span>
        </p>
    </header>

    @if ($post->coverUrl())
        <figure class="post-cover">
            <img src="{{ $post->coverUrl() }}" alt="{{ $post->cover_alt ?: $post->title }}" width="1600" height="900" fetchpriority="high" decoding="async">
        </figure>
    @endif

    <div class="post-body">
        {!! $post->bodyHtml() !!}
    </div>

    @if ($post->tagList())
        <ul class="post-tags" aria-label="Etiquetas">
            @foreach ($post->tagList() as $tag)<li>{{ $tag }}</li>@endforeach
        </ul>
    @endif
</article>

@include('blog._cta')

@if ($related->isNotEmpty())
    <section class="post-related" aria-labelledby="relTitle">
        <h2 id="relTitle">Sigue leyendo</h2>
        <div class="post-grid">
            @foreach ($related as $r)
                @include('blog._card', ['post' => $r, 'level' => 3])
            @endforeach
        </div>
    </section>
@endif
@endsection
