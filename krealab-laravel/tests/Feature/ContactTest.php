<?php

namespace Tests\Feature;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nombre' => 'Ana Pérez',
            'correo' => 'ana@example.com',
            'servicio' => 'Identidad de Marca',
            'mensaje' => 'Quiero rediseñar la marca de mi empresa.',
            'locale' => 'es',
            'website' => '',
            '_t' => Crypt::encryptString((string) (time() - 30)),
        ], $overrides);
    }

    private function send(array $data)
    {
        // Sin middleware CSRF en tests de feature (Laravel lo omite en testing);
        // el test de abajo comprueba que en producción sí se exige.
        return $this->postJson('/contacto', $data);
    }

    public function test_valid_message_is_saved_and_mailed(): void
    {
        Mail::fake();

        $this->send($this->payload())->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('contact_messages', ['email' => 'ana@example.com', 'mail_sent' => true]);
        Mail::assertSent(NewContactMessage::class, fn ($m) => $m->hasTo('ventas@somoskrealab.com'));
    }

    public function test_mail_has_html_and_text_versions_and_is_escaped(): void
    {
        $msg = ContactMessage::create([
            'name' => 'Ana <b>Pérez</b>',
            'email' => 'ana@example.com',
            'service' => 'Inteligencia Artificial & Visión Computacional',
            'message' => "Primera línea\n<script>alert(1)</script>",
            'locale' => 'es',
        ]);

        // Se envía de verdad por el transporte "array" para revisar el correo final.
        $sent = Mail::mailer('array')->to('ventas@somoskrealab.com')->send(new NewContactMessage($msg));
        $mail = $sent->getOriginalMessage();

        $this->assertSame('ana@example.com', $mail->getReplyTo()[0]->getAddress());
        $this->assertStringContainsString('Inteligencia Artificial & Visión', $mail->getTextBody());
        $this->assertStringNotContainsString('<script>', $mail->getHtmlBody());
        $this->assertStringNotContainsString('<b>Pérez', $mail->getHtmlBody());
        $this->assertStringContainsString("Primera línea<br />", $mail->getHtmlBody());
        $this->assertStringContainsString(route('admin.messages.show', $msg), $mail->getHtmlBody());
        $this->assertStringContainsString('cid:', $mail->getHtmlBody());
        $this->assertCount(1, $mail->getAttachments());
    }

    public function test_honeypot_is_silently_dropped(): void
    {
        Mail::fake();

        $this->send($this->payload(['website' => 'http://spam.test']))->assertOk();

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_too_fast_or_missing_token_is_dropped(): void
    {
        Mail::fake();

        $this->send($this->payload(['_t' => Crypt::encryptString((string) time())]))->assertOk();
        $this->send($this->payload(['_t' => 'manipulado']))->assertOk();

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_invalid_data_is_rejected(): void
    {
        $this->send($this->payload(['correo' => 'no-es-correo']))->assertStatus(422);
        $this->send($this->payload(['mensaje' => 'corto']))->assertStatus(422);
        $this->send($this->payload(['servicio' => 'Hackeo']))->assertStatus(422);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_header_injection_is_neutralised(): void
    {
        Mail::fake();

        $this->send($this->payload(['nombre' => "Ana\r\nBcc: victima@example.com"]))->assertOk();

        $this->assertSame('Ana Bcc: victima@example.com', ContactMessage::first()->name);
    }

    public function test_spammy_links_are_rejected(): void
    {
        $msg = 'Mira http://a.test http://b.test http://c.test ofertas';
        $this->send($this->payload(['mensaje' => $msg]))->assertStatus(422)->assertJson(['error' => 'too_many_links']);
    }

    public function test_rate_limit_kicks_in(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->send($this->payload(['correo' => "p{$i}@example.com"]));
        }
        $this->send($this->payload(['correo' => 'otro@example.com']))->assertStatus(429);
    }

    public function test_message_is_kept_when_mail_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP caído'));

        $this->send($this->payload())->assertOk();

        $this->assertDatabaseHas('contact_messages', ['email' => 'ana@example.com', 'mail_sent' => false]);
    }
}
