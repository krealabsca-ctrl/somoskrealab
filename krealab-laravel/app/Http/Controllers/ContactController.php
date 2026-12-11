<?php

namespace App\Http\Controllers;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Services\Turnstile;
use App\Support\Clean;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Recibe el formulario de contacto.
 * Capas de protección:
 *  1. CSRF (middleware web de Laravel)
 *  2. Límite de envíos por IP / correo / global (throttle:contact)
 *  3. Honeypot "website" y trampa de tiempo firmada "_t"
 *  4. Cloudflare Turnstile (opcional)
 *  5. Validación estricta + limpieza de caracteres de control
 *  6. Filtro de enlaces (spam)
 *  7. El mensaje se guarda en BD aunque el correo falle
 */
class ContactController extends Controller
{
    public function __invoke(Request $request): JsonResponse|RedirectResponse
    {
        // --- 3. Bots: respondemos "ok" sin hacer nada para no darles pistas.
        if ($this->looksLikeBot($request)) {
            Log::info('[contact] envío descartado (honeypot/tiempo)', ['ip' => $request->ip()]);

            return $this->respond($request, true);
        }

        // --- 4. Captcha opcional
        if (! Turnstile::verify($request->input('cf-turnstile-response'), $request->ip())) {
            return $this->respond($request, false, 'captcha', 422);
        }

        // --- 5. Limpieza y validación
        $data = [
            'nombre' => Clean::line($request->input('nombre'), 120),
            'correo' => mb_strtolower(Clean::line($request->input('correo'), 160)),
            'servicio' => Clean::line($request->input('servicio'), 80),
            'mensaje' => Clean::text($request->input('mensaje'), 4000),
            'locale' => Clean::line($request->input('locale'), 5),
        ];

        $validator = Validator::make($data, [
            'nombre' => ['required', 'string', 'min:2', 'max:120'],
            'correo' => ['required', 'string', 'max:160', 'email:rfc,strict'],
            'servicio' => ['nullable', 'string', Rule::in($this->allowedServices())],
            'mensaje' => ['required', 'string', 'min:10', 'max:4000'],
            'locale' => ['required', Rule::in(config('krealab.locales'))],
        ]);

        if ($validator->fails()) {
            return $this->respond($request, false, 'invalid', 422, $validator->errors()->keys());
        }

        // --- 6. Demasiados enlaces = spam
        $links = preg_match_all('~(https?://|www\.)~i', $data['mensaje']);
        if ($links > config('krealab.contact_max_links')) {
            return $this->respond($request, false, 'too_many_links', 422);
        }

        // --- 7. Guardar primero, luego enviar el correo
        $msg = ContactMessage::create([
            'name' => $data['nombre'],
            'email' => $data['correo'],
            'service' => $data['servicio'] ?: null,
            'message' => $data['mensaje'],
            'locale' => $data['locale'],
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        try {
            Mail::to(config('krealab.contact_to'))->send(new NewContactMessage($msg));
            $msg->update(['mail_sent' => true]);
        } catch (\Throwable $e) {
            // El mensaje queda guardado y visible en el panel.
            Log::error('[contact] no se pudo enviar el correo: '.$e->getMessage(), ['id' => $msg->id]);
        }

        return $this->respond($request, true);
    }

    private function looksLikeBot(Request $request): bool
    {
        if (filled($request->input('website'))) {
            return true;
        }

        try {
            $renderedAt = (int) Crypt::decryptString((string) $request->input('_t'));
        } catch (\Throwable) {
            return true; // sin token o manipulado
        }

        $elapsed = time() - $renderedAt;

        // Demasiado rápido (bot) o formulario con más de 12 h abierto (token reutilizado).
        return $elapsed < config('krealab.contact_min_seconds') || $elapsed > 43200;
    }

    /** Servicios válidos en cualquier idioma. */
    private function allowedServices(): array
    {
        $list = [];
        foreach (config('krealab.locales') as $locale) {
            foreach (trans('site.services.items', [], $locale) as $item) {
                $list[] = $item['title'];
            }
            $list[] = trans('site.contact.other', [], $locale);
        }

        return array_values(array_unique($list));
    }

    private function respond(Request $request, bool $ok, string $error = '', int $status = 200, array $fields = []): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return $ok
                ? response()->json(['ok' => true])
                : response()->json(['error' => $error, 'fields' => $fields], $status);
        }

        // Sin JavaScript: volvemos a la página con un aviso.
        $locale = in_array($request->input('locale'), config('krealab.locales'), true) ? $request->input('locale') : 'es';
        $url = $locale === 'es' ? route('home') : route('home.locale', $locale);

        return redirect($url.'#contacto')
            ->with('contact_status', $ok ? 'ok' : 'error')
            ->withInput($ok ? [] : $request->only('nombre', 'correo', 'servicio', 'mensaje'));
    }
}
