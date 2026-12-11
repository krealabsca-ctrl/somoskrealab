<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PostController extends Controller
{
    private const DIR = 'uploads/blog';

    public function __construct(private ImageUploader $images) {}

    public function index(Request $request): View
    {
        $filter = $request->query('estado');
        $category = $request->query('categoria');
        $search = trim((string) $request->query('q'));

        $posts = Post::query()
            ->when($filter === 'publicados', fn ($q) => $q->live())
            ->when($filter === 'programados', fn ($q) => $q->where('is_published', true)->where('published_at', '>', now()))
            ->when($filter === 'borradores', fn ($q) => $q->where('is_published', false))
            ->when(array_key_exists((string) $category, config('krealab.blog_categories')), fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->orderByRaw('published_at IS NULL DESC')->latestFirst()
            ->paginate(20)->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'stats' => [
                'total' => Post::count(),
                'published' => Post::live()->count(),
                'drafts' => Post::where('is_published', false)->count(),
            ],
            'filter' => $filter,
            'category' => $category,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['category' => 'ia', 'is_published' => false]),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Post::uniqueSlug($data['slug'] ?? $data['title']);

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $this->images->store($request->file('cover'), self::DIR);
        }

        $post = Post::create($data);

        return redirect()->route('admin.posts.edit', $post)
            ->with('status', "Artículo «{$post->title}» creado.");
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] = Post::uniqueSlug($data['slug'] ?? $post->slug, $post->id);
        $old = $post->cover_path;

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $this->images->store($request->file('cover'), self::DIR);
        } elseif ($request->boolean('remove_cover')) {
            $data['cover_path'] = null;
        }

        $post->update($data);

        if ($old && $old !== $post->cover_path) {
            $this->images->delete($old);
        }

        return redirect()->route('admin.posts.edit', $post)
            ->with('status', 'Cambios guardados.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $this->images->delete($post->cover_path);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('status', "Artículo «{$title}» eliminado.");
    }

    public function toggle(Post $post): RedirectResponse
    {
        $publish = ! $post->is_published;
        $post->update([
            'is_published' => $publish,
            'published_at' => $publish ? ($post->published_at ?? now()) : $post->published_at,
        ]);

        return back()->with('status', $publish ? 'Artículo publicado.' : 'Artículo pasado a borrador.');
    }

    /** Datos validados listos para guardar. */
    private function payload(PostRequest $request): array
    {
        $data = $request->safe()->except(['cover', 'remove_cover']);

        $data['published_at'] = $data['published_at']
            ? Carbon::parse($data['published_at'], 'America/Caracas')->utc()
            : ($data['is_published'] ? now() : null);

        return $data;
    }
}
