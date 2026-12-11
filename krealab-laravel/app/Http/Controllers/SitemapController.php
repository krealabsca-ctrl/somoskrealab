<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $posts = Post::live()->latestFirst()->get(['slug', 'category', 'updated_at', 'published_at', 'cover_path', 'title']);
        $lastPost = $posts->max('updated_at');

        $xml = view('seo.sitemap', [
            'posts' => $posts,
            'lastPost' => $lastPost,
            'categories' => $posts->pluck('category')->unique(),
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function feed(): Response
    {
        $posts = Post::live()->latestFirst()->with('author')->limit(30)->get();

        return response(view('seo.feed', ['posts' => $posts])->render(), 200, [
            'Content-Type' => 'application/rss+xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /contacto',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
