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

    // Idiomas del sitio público.
    'locales' => ['es', 'en', 'pt'],

    // Categorías del portafolio.
    'categories' => [
        'Branding' => 'Branding',
        'Web' => 'Web & Apps',
        'Marketing' => 'Marketing',
        '3D' => '3D',
    ],

    // Imágenes del portafolio.
    'images' => [
        'max_kb' => 6144,          // 6 MB por archivo subido
        'max_width' => 1600,       // se redimensiona a este ancho
        'max_pixels' => 40_000_000, // evita "bombas" de descompresión
        'quality' => 82,
    ],
];
