{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach (config('krealab.locales') as $l)
    <url>
        <loc>{{ $l === 'es' ? route('home') : route('home.locale', $l) }}</loc>
@foreach (config('krealab.locales') as $alt)
        <xhtml:link rel="alternate" hreflang="{{ $alt }}" href="{{ $alt === 'es' ? route('home') : route('home.locale', $alt) }}"/>
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('home') }}"/>
        <changefreq>weekly</changefreq>
        <priority>{{ $l === 'es' ? '1.0' : '0.9' }}</priority>
    </url>
@endforeach
    <url>
        <loc>{{ route('blog.index') }}</loc>
@if ($lastPost)
        <lastmod>{{ $lastPost->toAtomString() }}</lastmod>
@endif
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
@foreach ($categories as $cat)
    <url>
        <loc>{{ route('blog.category', $cat) }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
@endforeach
@foreach ($posts as $post)
    <url>
        <loc>{{ $post->url() }}</loc>
        <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
@if ($post->coverUrl())
        <image:image>
            <image:loc>{{ $post->coverUrl() }}</image:loc>
        </image:image>
@endif
    </url>
@endforeach
</urlset>
