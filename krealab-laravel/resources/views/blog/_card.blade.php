<article class="post-card">
    <a href="{{ $post->url() }}" class="post-card-media" tabindex="-1" aria-hidden="true">
        @if ($post->coverUrl())
            <img src="{{ $post->coverUrl() }}" alt="" loading="lazy" decoding="async" width="800" height="450">
        @else
            <span class="post-card-ph">{{ mb_strtoupper(mb_substr($post->categoryLabel(), 0, 2)) }}</span>
        @endif
    </a>
    <div class="post-card-body">
        <p class="post-meta">
            <a href="{{ route('blog.category', $post->category) }}">{{ $post->categoryLabel() }}</a>
            <span>·</span>
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->timezone('America/Caracas')->translatedFormat('j M Y') }}</time>
        </p>
        <h{{ $level ?? 2 }} class="post-card-title"><a href="{{ $post->url() }}">{{ $post->title }}</a></h{{ $level ?? 2 }}>
        @if ($post->excerpt)<p class="post-card-excerpt">{{ $post->excerpt }}</p>@endif
        <span class="post-card-more">{{ $post->readingMinutes() }} min de lectura →</span>
    </div>
</article>
