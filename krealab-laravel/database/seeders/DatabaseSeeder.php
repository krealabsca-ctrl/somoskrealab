<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Carga los proyectos de ejemplo solo si la tabla está vacía.
     * El administrador se crea con: php artisan krealab:admin
     */
    public function run(): void
    {
        if (Project::exists()) {
            return;
        }

        $seed = [
            ['Nova Identity', 'Nova Tech', 'Branding', 2025, 'Sistema de marca completo para una startup de IA.'],
            ['Razer Store', 'Razer', 'Web', 2025, 'E-commerce de alto rendimiento con animaciones.'],
            ['Themis App', 'Themis Legal', 'Web', 2024, 'App móvil para gestión de casos legales.'],
            ['AEVA Launch', 'AEVA', 'Marketing', 2025, 'Campaña de lanzamiento multicanal.'],
            ['CHR Tower', 'CHR Innovations', '3D', 2024, 'Visualización arquitectónica fotorrealista.'],
            ['Profit Saloon', 'Profit', 'Branding', 2025, 'Identidad visual para barbería premium.'],
        ];

        foreach ($seed as $i => [$title, $client, $category, $year, $desc]) {
            Project::create([
                'title' => $title,
                'client' => $client,
                'category' => $category,
                'year' => $year,
                'description' => $desc,
                'is_published' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
