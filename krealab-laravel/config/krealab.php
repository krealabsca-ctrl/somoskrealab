<?php

return [

    // Ruta secreta del panel (p. ej. "panel-kl-2026"). Cámbiala en .env.
    'admin_path' => env('ADMIN_PATH', 'enterprise'),

    // A dónde llegan los mensajes del formulario.
    'contact_to' => env('CONTACT_TO', 'ventas@somoskrealab.com'),

    // Segundos mínimos que un humano tarda en llenar el formulario.
    'contact_min_seconds' => (int) env('CONTACT_MIN_SECONDS', 3),

    // Máximo de enlaces permitidos en un mensaje (anti-spam).
    'contact_max_links' => (int) env('CONTACT_MAX_LINKS', 2),

    // Cloudflare Turnstile (opcional). Si las dos claves están, se exige.
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret' => env('TURNSTILE_SECRET_KEY'),
    ],

    // Google Tag Manager. Solo mide en producción, para no ensuciar los datos con pruebas.
    'gtm_id' => env('GTM_ID', env('APP_ENV') === 'production' ? 'GTM-PBZ37VHT' : null),

    // Idiomas del sitio público.
    'locales' => ['es', 'en', 'pt'],

    // Categorías del portafolio.
    'categories' => [
        'Branding' => 'Branding',
        'Web' => 'Web & Apps',
        'Marketing' => 'Marketing',
        '3D' => '3D',
    ],

    // Categorías del blog (clave en la URL => nombre visible).
    'blog_categories' => [
        'ia' => 'IA & Visión Computacional',
        'desarrollo' => 'Desarrollo Web & Apps',
        'transformacion' => 'Transformación Digital',
        'marketing' => 'Marketing & SEO',
        'branding' => 'Branding & Diseño',
        '3d' => 'Visualización 3D',
    ],

    // Artículos que cambiaron de URL: la vieja redirige (301) a la nueva.
    'blog_redirects' => [
        'inteligencia-artificial-para-pymes-guia-practica' => 'inteligencia-artificial-para-pymes-en-venezuela',
        'transformacion-digital-paso-a-paso' => 'transformacion-digital-en-venezuela-paso-a-paso',
    ],

    // Datos de la empresa para SEO (datos estructurados de Google).
    'company' => [
        'name' => 'Krealab',
        'legal_name' => 'Krealab — Laboratorio Creativo Digital',
        'email' => 'ventas@somoskrealab.com',
        'phone' => '+58 412-1698252',
        'country' => 'VE',
        'founded' => '2024',
        'instagram' => 'https://www.instagram.com/somoskrealab/',
        'linkedin' => env('COMPANY_LINKEDIN_URL'),
    ],

    // Imágenes del portafolio.
    'images' => [
        'max_kb' => 6144,          // 6 MB por archivo subido
        'max_width' => 1600,       // se redimensiona a este ancho
        'max_pixels' => 40_000_000, // evita "bombas" de descompresión
        'quality' => 82,
    ],
];
