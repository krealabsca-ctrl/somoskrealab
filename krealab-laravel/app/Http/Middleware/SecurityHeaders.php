<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeceras de seguridad para todo el sitio.
 * La CSP no permite scripts en línea: todo el JS vive en /public/js.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $turnstile = config('krealab.turnstile.site_key') ? ' https://challenges.cloudflare.com' : '';

        // Google Tag Manager y Analytics: solo en la web pública, nunca en el panel.
        $isAdmin = $request->is(config('krealab.admin_path').'*');
        $gtm = config('krealab.gtm_id') && ! $isAdmin;
        $gtmScript = $gtm ? ' https://*.googletagmanager.com' : '';
        $gtmData = $gtm ? ' https://*.googletagmanager.com https://*.google-analytics.com https://*.analytics.google.com' : '';

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self'".$turnstile.$gtmScript,
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' https://fonts.gstatic.com",
            "img-src 'self' data: blob:".$gtmData,
            "connect-src 'self'".$turnstile.$gtmData,
            "frame-src 'self'".$turnstile,
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
            'upgrade-insecure-requests',
        ]);

        $headers = [
            'Content-Security-Policy' => $csp,
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
            'Cross-Origin-Resource-Policy' => 'same-origin',
        ];

        if ($request->isSecure() && app()->isProduction()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        // El panel nunca se indexa ni se guarda en caché.
        if ($isAdmin) {
            $headers['X-Robots-Tag'] = 'noindex, nofollow';
            $headers['Cache-Control'] = 'no-store, private';
        }

        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
