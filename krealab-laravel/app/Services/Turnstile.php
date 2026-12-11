<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Verificación opcional de Cloudflare Turnstile (captcha invisible). */
class Turnstile
{
    public static function enabled(): bool
    {
        return filled(config('krealab.turnstile.site_key')) && filled(config('krealab.turnstile.secret'));
    }

    public static function verify(?string $token, ?string $ip): bool
    {
        if (! self::enabled()) {
            return true;
        }
        if (blank($token)) {
            return false;
        }

        try {
            $res = Http::asForm()->timeout(6)->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => config('krealab.turnstile.secret'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]
            );

            return (bool) $res->json('success', false);
        } catch (\Throwable $e) {
            Log::warning('[contact] Turnstile no respondió: '.$e->getMessage());

            return false;
        }
    }
}
