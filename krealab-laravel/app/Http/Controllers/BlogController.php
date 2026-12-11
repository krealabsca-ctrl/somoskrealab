<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request, ?string $category = null): View
    {
        $categories = config('krealab.blog_categories');
        abort_if($category !== null && ! array_key_exists($category, $categories), 404);

        $posts = Post::live()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->latestFirst()
            ->paginate(9);

        abort_if($posts->currentPage() > 1 && $posts->isEmpty(), 404);

        $used = Post::live()->distinct()->pluck('category');

        return view('blog.index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => collect($categories)->filter(fn ($l, $k) => $used->contains($k)),
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        if ($new = config('krealab.blog_redirects')[$slug] ?? null) {
            return redirect()->route('blog.show', $new, 301);
        }

        $post = Post::live()->where('slug', $slug)->with('author')->firstOrFail();

        $related = Post::live()
            ->whereKeyNot($post->id)
            ->orderByRaw('category = ? DESC', [$post->category])
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('blog.show', ['post' => $post, 'related' => $related]);
    }
}
