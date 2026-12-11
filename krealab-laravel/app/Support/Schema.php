<?php

namespace App\Support;

use App\Models\Post;

/**
 * Datos estructurados (schema.org / JSON-LD) para Google.
 * Se imprimen en <script type="application/ld+json">, que no es JavaScript ejecutable.
 */
class Schema
{
    public static function organization(): array
    {
        $c = config('krealab.company');

        return array_filter([
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => url('/').'#organization',
            'name' => $c['name'],
            'legalName' => $c['legal_name'],
            'url' => url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('logo.png'),
            ],
            'image' => asset(is_file(public_path('og-krealab.png')) ? 'og-krealab.png' : 'logo.png'),
            'email' => $c['email'],
            'telephone' => $c['phone'],
            'foundingDate' => $c['founded'],
            'address' => ['@type' => 'PostalAddress', 'addressCountry' => $c['country']],
            'areaServed' => ['Venezuela', 'Latinoamérica', 'España', 'Estados Unidos'],
            'sameAs' => array_values(array_filter([$c['instagram'], $c['linkedin']])),
            'knowsAbout' => [
                'Visión computacional', 'Inteligencia artificial', 'Machine learning',
                'Detección de objetos', 'Reconocimiento óptico de caracteres (OCR)',
                'Desarrollo web', 'Desarrollo de aplicaciones', 'Transformación digital',
                'Identidad de marca', 'Marketing digital', 'SEO', 'Visualización 3D',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Servicios de Krealab',
                'itemListElement' => collect(trans('site.services.items', [], 'es'))->map(fn ($s) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $s['title'], 'description' => $s['desc']],
                ])->all(),
            ],
        ]);
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'url' => url('/'),
            'name' => 'Krealab',
            'inLanguage' => ['es', 'en', 'pt'],
            'publisher' => ['@id' => url('/').'#organization'],
        ];
    }

    public static function article(Post $post): array
    {
        return array_filter([
            '@type' => 'BlogPosting',
            '@id' => $post->url().'#article',
            'mainEntityOfPage' => $post->url(),
            'headline' => mb_substr($post->title, 0, 110),
            'description' => $post->seoDescription(),
            'image' => [$post->coverUrl() ?? asset('logo.png')],
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'inLanguage' => 'es',
            'articleSection' => $post->categoryLabel(),
            'keywords' => implode(', ', array_filter([$post->focus_keyword, ...$post->tagList()])) ?: null,
            'wordCount' => str_word_count($post->plainText()),
            'timeRequired' => 'PT'.$post->readingMinutes().'M',
            'author' => $post->author
                ? ['@type' => 'Person', 'name' => $post->author->name, 'worksFor' => ['@id' => url('/').'#organization']]
                : ['@id' => url('/').'#organization'],
            'publisher' => ['@id' => url('/').'#organization'],
            'isPartOf' => ['@id' => route('blog.index').'#blog'],
        ]);
    }

    /** @param list<array{0:string,1:string}> $items [nombre, url] */
    public static function breadcrumbs(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($it, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $it[0],
                'item' => $it[1],
            ])->all(),
        ];
    }

    public static function render(array ...$nodes): string
    {
        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_values($nodes)],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
        );

        return '<script type="application/ld+json">'.$json.'</script>';
    }
}
