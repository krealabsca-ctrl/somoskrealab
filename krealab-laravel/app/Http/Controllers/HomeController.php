<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\Turnstile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $projects = Project::published()->ordered()->get();

        // Solo mostramos filtros de categorías que tienen proyectos.
        $usedCategories = $projects->pluck('category')->unique();
        $categories = collect(config('krealab.categories'))
            ->filter(fn ($label, $key) => $usedCategories->contains($key));

        return view('site.home', [
            'projects' => $projects,
            'categories' => $categories,
            'formToken' => Crypt::encryptString((string) time()),
            'turnstileKey' => Turnstile::enabled() ? config('krealab.turnstile.site_key') : null,
            'locales' => config('krealab.locales'),
        ]);
    }
}
