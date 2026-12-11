<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

/**
 * Artículos iniciales del blog. Es seguro ejecutarlo varias veces:
 * si un artículo ya existe (por su URL), no lo toca.
 *
 *   php artisan db:seed --class=BlogSeeder --force
 */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'file' => 'vision-computacional-empresas.md',
                'slug' => 'vision-computacional-que-es-y-como-usarla-en-tu-empresa',
                'title' => 'Visión computacional: qué es y cómo usarla en tu empresa',
                'category' => 'ia',
                'excerpt' => 'Control de calidad, conteo, seguridad, placas y OCR: así es como la visión computacional con IA convierte tus cámaras en datos que ahorran dinero.',
                'meta_title' => 'Visión computacional para empresas: guía práctica',
                'meta_description' => 'Qué es la visión computacional, 7 aplicaciones reales en empresas, cuánto cuesta implementarla y cómo evitar los errores más comunes.',
                'focus_keyword' => 'visión computacional',
                'tags' => 'visión computacional, inteligencia artificial, visión artificial, automatización, control de calidad',
                'days_ago' => 6,
            ],
            [
                'file' => 'ia-para-pymes.md',
                'slug' => 'inteligencia-artificial-para-pymes-guia-practica',
                'title' => 'Inteligencia artificial para pymes: guía práctica para empezar',
                'category' => 'ia',
                'excerpt' => 'Cómo encontrar en una tarde las tareas que la IA puede automatizar en tu empresa, ejemplos por área y qué esperar de un primer proyecto.',
                'meta_title' => 'Inteligencia artificial para pymes: guía práctica',
                'meta_description' => 'Descubre dónde aplicar inteligencia artificial en tu pyme: ejemplos por área, cómo priorizar proyectos y qué esperar en costos, tiempos y resultados.',
                'focus_keyword' => 'inteligencia artificial para pymes',
                'tags' => 'inteligencia artificial, pymes, automatización, IA generativa, transformación digital',
                'days_ago' => 3,
            ],
            [
                'file' => 'transformacion-digital.md',
                'slug' => 'transformacion-digital-paso-a-paso',
                'title' => 'Transformación digital paso a paso: de procesos manuales a decisiones con IA',
                'category' => 'transformacion',
                'excerpt' => 'Seis pasos para digitalizar tu empresa sin perder el rumbo: datos ordenados, web que convierte, automatización e inteligencia artificial.',
                'meta_title' => 'Transformación digital paso a paso para empresas',
                'meta_description' => 'Guía de transformación digital en 6 pasos: diagnóstico, datos, presencia web, automatización, inteligencia artificial y medición continua.',
                'focus_keyword' => 'transformación digital',
                'tags' => 'transformación digital, automatización, desarrollo web, inteligencia artificial, SEO',
                'days_ago' => 1,
            ],
        ];

        foreach ($posts as $p) {
            if (Post::where('slug', $p['slug'])->exists()) {
                continue;
            }

            Post::create([
                'slug' => $p['slug'],
                'title' => $p['title'],
                'category' => $p['category'],
                'excerpt' => $p['excerpt'],
                'body' => trim(file_get_contents(__DIR__.'/blog/'.$p['file'])),
                'meta_title' => $p['meta_title'],
                'meta_description' => $p['meta_description'],
                'focus_keyword' => $p['focus_keyword'],
                'tags' => $p['tags'],
                'is_published' => true,
                'published_at' => now()->subDays($p['days_ago']),
            ]);
        }
    }
}
