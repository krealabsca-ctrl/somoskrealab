<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_blog_lists_only_live_posts(): void
    {
        Post::factory()->create(['title' => 'Artículo visible de prueba']);
        Post::factory()->create(['title' => 'Borrador escondido', 'is_published' => false]);
        Post::factory()->create(['title' => 'Programado futuro', 'published_at' => now()->addWeek()]);

        $this->get('/blog')->assertOk()
            ->assertSee('Artículo visible de prueba')
            ->assertDontSee('Borrador escondido')
            ->assertDontSee('Programado futuro');
    }

    public function test_post_page_has_seo_metadata_and_schema(): void
    {
        $post = Post::factory()->create(['title' => 'Visión computacional en retail', 'slug' => 'vision-retail']);

        $this->get('/blog/vision-retail')->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/blog/vision-retail').'">', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('og:type" content="article"', false);

        $post->update(['is_published' => false]);
        $this->get('/blog/vision-retail')->assertNotFound();
    }

    public function test_markdown_html_is_stripped(): void
    {
        Post::factory()->create(['slug' => 'seguro', 'body' => "## Hola\n\n<script>alert(1)</script>\n\n[malo](javascript:alert(1))"]);

        $this->get('/blog/seguro')->assertOk()
            ->assertSee('<h2>Hola</h2>', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('javascript:alert', false);
    }

    public function test_sitemap_and_robots(): void
    {
        Post::factory()->create(['slug' => 'en-el-sitemap']);
        Post::factory()->create(['slug' => 'oculto', 'is_published' => false]);

        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(url('/blog/en-el-sitemap'), false)
            ->assertDontSee('oculto', false);

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.url('/sitemap.xml'), false)
            ->assertDontSee(config('krealab.admin_path'));

        $this->get('/blog/feed.xml')->assertOk()->assertSee(url('/blog/en-el-sitemap'), false);
    }

    public function test_admin_can_create_and_publish_a_post(): void
    {
        $base = '/'.config('krealab.admin_path');
        $this->get("$base/blog")->assertRedirect($base);

        $this->actingAs($this->admin())
            ->post("$base/blog", [
                'title' => 'Detección de objetos con IA',
                'category' => 'ia',
                'body' => str_repeat('Contenido del artículo sobre visión computacional. ', 5),
                'is_published' => '1',
            ])->assertRedirect();

        $post = Post::firstOrFail();
        $this->assertSame('deteccion-de-objetos-con-ia', $post->slug);
        $this->assertTrue($post->isLive());
        $this->get('/blog/deteccion-de-objetos-con-ia')->assertOk();
    }

    public function test_home_shows_clients_with_links_and_latest_posts(): void
    {
        Client::factory()->create(['name' => 'Cliente Uno', 'url' => 'https://cliente-uno.test']);
        Client::factory()->create(['name' => 'Cliente Oculto', 'is_published' => false]);
        Post::factory()->create(['title' => 'Último artículo del lab']);

        $this->get('/')->assertOk()
            ->assertSee('Cliente Uno')
            ->assertSee('href="https://cliente-uno.test"', false)
            ->assertDontSee('Cliente Oculto')
            ->assertSee('Último artículo del lab')
            ->assertSee('"@type":["Organization","ProfessionalService"]', false)
            ->assertSee('instagram.com/somoskrealab', false)
            ->assertDontSee('Behance');
    }

    public function test_admin_can_manage_clients(): void
    {
        $base = '/'.config('krealab.admin_path');
        $this->post("$base/clientes", ['name' => 'X'])->assertRedirect($base);

        $this->actingAs($this->admin())
            ->post("$base/clientes", ['name' => 'Acme', 'url' => 'https://acme.test', 'is_published' => '1'])
            ->assertRedirect();
        $this->assertDatabaseHas('clients', ['name' => 'Acme', 'url' => 'https://acme.test']);

        $this->post("$base/clientes", ['name' => 'Malo', 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
    }

    public function test_seeder_articles_render(): void
    {
        $this->seed(\Database\Seeders\BlogSeeder::class);
        $this->seed(\Database\Seeders\BlogSeeder::class); // idempotente
        $this->assertSame(10, Post::count());
        $this->assertSame(10, Post::whereNotNull('cover_path')->count());
        $this->get('/blog/vision-computacional-que-es-y-como-usarla-en-tu-empresa')->assertOk()->assertSee('Control de calidad automatizado');
    }

    public function test_seeder_upgrades_old_articles_without_duplicates(): void
    {
        // Así quedó producción con la primera versión del seeder.
        Post::factory()->create(['slug' => 'transformacion-digital-paso-a-paso', 'title' => 'Viejo', 'body' => str_repeat('viejo ', 20)]);
        $edited = Post::factory()->create(['slug' => 'vision-computacional-que-es-y-como-usarla-en-tu-empresa', 'title' => 'Editado a mano']);
        $edited->forceFill(['updated_at' => now()->addMinute()])->save();

        $this->seed(\Database\Seeders\BlogSeeder::class);

        $this->assertSame(10, Post::count());
        $this->assertSame('Transformación digital en Venezuela: guía paso a paso para empresas',
            Post::where('slug', 'transformacion-digital-en-venezuela-paso-a-paso')->value('title'));
        $this->assertSame('Editado a mano', $edited->fresh()->title);
        $this->assertNotNull($edited->fresh()->cover_path);

        $this->get('/blog/transformacion-digital-paso-a-paso')
            ->assertRedirect('/blog/transformacion-digital-en-venezuela-paso-a-paso')->assertStatus(301);
    }
}
