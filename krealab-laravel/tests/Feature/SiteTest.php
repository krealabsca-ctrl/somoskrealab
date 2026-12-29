<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_in_three_languages(): void
    {
        $this->get('/')->assertOk()->assertSee('Tu historia');
        $this->get('/en')->assertOk()->assertSee('Your story');
        $this->get('/pt')->assertOk()->assertSee('A sua história');
        $this->get('/fr')->assertNotFound();
    }

    public function test_only_published_projects_are_shown_and_there_is_no_admin_button(): void
    {
        Project::factory()->create(['title' => 'Proyecto Visible']);
        Project::factory()->create(['title' => 'Proyecto Oculto', 'is_published' => false]);

        $this->get('/')
            ->assertSee('Proyecto Visible')
            ->assertDontSee('Proyecto Oculto')
            ->assertDontSee('Administrar portafolio')
            ->assertSee('href="'.route('admin.login').'"', false);
    }

    public function test_project_text_is_escaped(): void
    {
        Project::factory()->create(['title' => '<script>alert(1)</script>']);

        $this->get('/')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_tag_manager_loads_on_public_pages_only(): void
    {
        $this->get('/')->assertDontSee('gtm.js', false); // apagado fuera de producción

        config(['krealab.gtm_id' => 'GTM-PRUEBA']);

        foreach (['/', '/en', '/blog'] as $url) {
            $res = $this->get($url)->assertOk()->assertSee('data-gtm-id="GTM-PRUEBA"', false);
            $this->assertStringContainsString("script-src 'self' https://*.googletagmanager.com;", $res->headers->get('Content-Security-Policy'));
        }

        $res = $this->get('/'.config('krealab.admin_path'))->assertOk()->assertDontSee('gtm.js', false);
        $this->assertStringNotContainsString('google', str_replace(['fonts.googleapis.com'], '', $res->headers->get('Content-Security-Policy')));
    }
}
