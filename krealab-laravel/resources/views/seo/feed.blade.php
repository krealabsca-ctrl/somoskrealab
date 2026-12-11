{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>Blog de Krealab</title>
        <link>{{ route('blog.index') }}</link>
        <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml"/>
        <description>Inteligencia artificial, visión computacional, desarrollo y transformación digital.</description>
        <language>es</language>
@foreach ($posts as $post)
        <item>
            <title>{{ $post->title }}</title>
            <link>{{ $post->url() }}</link>
            <guid isPermaLink="true">{{ $post->url() }}</guid>
            <pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>
            <category>{{ $post->categoryLabel() }}</category>
            <description>{{ $post->seoDescription() }}</description>
        </item>
@endforeach
    </channel>
</rss>
