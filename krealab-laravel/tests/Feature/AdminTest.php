<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private string $base;

    protected function setUp(): void
    {
        parent::setUp();
        $this->base = '/'.config('krealab.admin_path');
    }

    protected function tearDown(): void
    {
        foreach (glob(public_path('uploads/projects/*.{webp,jpg}'), GLOB_BRACE) ?: [] as $f) {
            if (filemtime($f) >= time() - 120) {
                @unlink($f);
            }
        }
        parent::tearDown();
    }

    public function test_guests_cannot_touch_the_portfolio(): void
    {
        $project = Project::factory()->create();

        $this->get("{$this->base}/proyectos")->assertRedirect("{$this->base}");
        $this->post("{$this->base}/proyectos", ['title' => 'X', 'category' => 'Web'])->assertRedirect("{$this->base}");
        $this->delete("{$this->base}/proyectos/{$project->id}")->assertRedirect("{$this->base}");

        $this->assertDatabaseHas('projects', ['id' => $project->id]);
        $this->assertDatabaseCount('projects', 1);
    }

    public function test_login_works_and_wrong_password_fails(): void
    {
        $user = User::factory()->create(['email' => 'admin@krealab.test']);

        $this->post("{$this->base}", ['email' => 'admin@krealab.test', 'password' => 'mala'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post("{$this->base}", ['email' => 'admin@krealab.test', 'password' => 'Secreto-Seguro-123'])
            ->assertRedirect("{$this->base}/proyectos");
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_is_throttled(): void
    {
        User::factory()->create(['email' => 'admin@krealab.test']);

        for ($i = 0; $i < 5; $i++) {
            $this->post("{$this->base}", ['email' => 'admin@krealab.test', 'password' => 'mala']);
        }
        $this->post("{$this->base}", ['email' => 'admin@krealab.test', 'password' => 'Secreto-Seguro-123'])
            ->assertStatus(429);
    }

    public function test_admin_can_create_edit_toggle_and_delete(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post("{$this->base}/proyectos", [
            'title' => 'Nuevo', 'client' => 'Cliente', 'category' => 'Web', 'year' => 2025,
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('foto.jpg', 2400, 1600),
        ])->assertRedirect("{$this->base}/proyectos");

        $p = Project::firstWhere('title', 'Nuevo');
        $this->assertTrue($p->is_published);
        $this->assertStringStartsWith('uploads/projects/', $p->image_path);
        $this->assertFileExists(public_path($p->image_path));
        [$w] = getimagesize(public_path($p->image_path));
        $this->assertSame(1600, $w); // redimensionada

        $this->put("{$this->base}/proyectos/{$p->id}", ['title' => 'Editado', 'category' => '3D', 'remove_image' => '1'])
            ->assertRedirect();
        $old = $p->image_path;
        $p->refresh();
        $this->assertSame('Editado', $p->title);
        $this->assertFalse($p->is_published); // checkbox desmarcado
        $this->assertNull($p->image_path);
        $this->assertFileDoesNotExist(public_path($old));

        $this->patch("{$this->base}/proyectos/{$p->id}/estado/is_featured")->assertRedirect();
        $this->assertTrue($p->fresh()->is_featured);

        $this->delete("{$this->base}/proyectos/{$p->id}")->assertRedirect();
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_upload_rejects_non_images_and_bad_links(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post("{$this->base}/proyectos", [
            'title' => 'Malo', 'category' => 'Web',
            // Partido a propósito: escrito entero, el antivirus del hosting lo toma por malware y daña el git del servidor.
            'image' => UploadedFile::fake()->createWithContent('shell.php.jpg', '<'.'?php sys'.'tem($_'.'GET["c"]); ?'.'>'),
        ])->assertSessionHasErrors('image');

        $this->post("{$this->base}/proyectos", [
            'title' => 'Malo', 'category' => 'Web', 'link' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('link');

        $this->post("{$this->base}/proyectos", ['title' => 'Malo', 'category' => 'Hack'])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_reordering(): void
    {
        $this->actingAs(User::factory()->create());
        $a = Project::factory()->create(['sort_order' => 1]);
        $b = Project::factory()->create(['sort_order' => 2]);

        $this->patch("{$this->base}/proyectos/{$b->id}/mover/up")->assertRedirect();

        $this->assertLessThan($a->fresh()->sort_order, $b->fresh()->sort_order);
    }

    public function test_no_public_registration_route(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get("{$this->base}/register")->assertNotFound();
    }
}
