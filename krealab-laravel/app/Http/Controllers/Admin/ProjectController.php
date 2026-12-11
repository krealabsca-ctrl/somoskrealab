<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private ImageUploader $images) {}

    public function index(Request $request): View
    {
        $filter = $request->query('estado');
        $category = $request->query('categoria');
        $search = trim((string) $request->query('q'));

        $projects = Project::query()
            ->when($filter === 'publicados', fn ($q) => $q->where('is_published', true))
            ->when($filter === 'borradores', fn ($q) => $q->where('is_published', false))
            ->when($filter === 'destacados', fn ($q) => $q->where('is_featured', true))
            ->when(array_key_exists((string) $category, config('krealab.categories')), fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.addcslashes($search, '%_\\').'%')
                ->orWhere('client', 'like', '%'.addcslashes($search, '%_\\').'%')))
            ->orderBy('sort_order')->orderByDesc('id')
            ->get();

        return view('admin.projects.index', [
            'projects' => $projects,
            'stats' => [
                'total' => Project::count(),
                'published' => Project::where('is_published', true)->count(),
                'drafts' => Project::where('is_published', false)->count(),
                'unread' => ContactMessage::unread()->count(),
            ],
            'filter' => $filter,
            'category' => $category,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['category' => 'Branding', 'is_published' => true, 'year' => (int) date('Y')]),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'));
        }

        // Los nuevos van al principio.
        Project::query()->increment('sort_order');
        $data['sort_order'] = 0;

        $project = Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('status', "Proyecto «{$project->title}» creado.");
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', ['project' => $project]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $old = $project->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        $project->update($data);

        if ($old && $old !== $project->image_path) {
            $this->images->delete($old);
        }

        return redirect()->route('admin.projects.index')
            ->with('status', "Proyecto «{$project->title}» actualizado.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;
        $this->images->delete($project->image_path);
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('status', "Proyecto «{$title}» eliminado.");
    }

    public function toggle(Project $project, string $field): RedirectResponse
    {
        $project->update([$field => ! $project->{$field}]);

        return back()->with('status', 'Cambios guardados.');
    }

    /** Sube o baja un proyecto en el orden del portafolio. */
    public function move(Project $project, string $direction): RedirectResponse
    {
        DB::transaction(function () {
            // Normaliza el orden 1..n para que los intercambios sean limpios.
            Project::orderBy('sort_order')->orderByDesc('id')->get()
                ->each(fn ($p, $i) => $p->updateQuietly(['sort_order' => $i + 1]));
        });

        $project->refresh();
        $neighbor = Project::query()
            ->where('sort_order', $direction === 'up' ? '<' : '>', $project->sort_order)
            ->orderBy('sort_order', $direction === 'up' ? 'desc' : 'asc')
            ->first();

        if ($neighbor) {
            DB::transaction(function () use ($project, $neighbor) {
                $a = $project->sort_order;
                $project->update(['sort_order' => $neighbor->sort_order]);
                $neighbor->update(['sort_order' => $a]);
            });
        }

        return back();
    }
}
