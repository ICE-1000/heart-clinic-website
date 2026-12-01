<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\Event;
use App\Models\LayoutPart;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Smoke test against the real (imported) database: every public page and every
 * admin screen must render. Runs inside a transaction, so nothing is changed.
 */
class SiteSmokeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_every_public_page_renders(): void
    {
        foreach (Page::published()->get() as $page) {
            $this->get($page->is_home ? '/' : '/'.$page->slug)
                ->assertOk();
        }
        foreach (Post::published()->get() as $p) {
            $this->get($p->url())->assertOk();
        }
        foreach (Event::published()->get() as $e) {
            $this->get($e->url())->assertOk();
        }
        foreach (Download::published()->get() as $d) {
            $this->get(route('downloads.show', $d->slug))->assertOk();
        }
        $this->get('/events')->assertOk();
        $this->get('/events?view=past')->assertOk()->assertSee('World Pharmacists Day');
        $this->get('/this-page-does-not-exist')->assertNotFound();
    }

    public function test_every_admin_screen_renders(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        foreach (['/admin', '/admin/pages', '/admin/pages/create', '/admin/layout-parts', '/admin/menu-items', '/admin/posts', '/admin/posts/create',
            '/admin/events', '/admin/events/create', '/admin/downloads', '/admin/downloads/create', '/admin/categories', '/admin/venues',
            '/admin/organizers', '/admin/media', '/admin/users', '/admin/site-settings'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (Page::all() as $page) {
            $this->get("/admin/pages/{$page->id}/edit")->assertOk();
        }
        foreach (LayoutPart::all() as $part) {
            $this->get("/admin/layout-parts/{$part->id}/edit")->assertOk();
        }
        $this->get('/admin/posts/'.Post::first()->id.'/edit')->assertOk();
        $this->get('/admin/events/'.Event::first()->id.'/edit')->assertOk();
        $this->get('/admin/downloads/'.Download::first()->id.'/edit')->assertOk();
    }

    public function test_wordpress_passwords_are_accepted(): void
    {
        // Same algorithm WordPress 6.8+ uses for its "$wp$2y$…" hashes
        $hash = '$wp'.password_hash(base64_encode(hash_hmac('sha384', 'correct horse', 'wp-sha384', true)), PASSWORD_BCRYPT);

        $this->assertTrue(\App\Auth\LegacyAwareUserProvider::checkWordPressHash('correct horse', $hash));
        $this->assertFalse(\App\Auth\LegacyAwareUserProvider::checkWordPressHash('wrong', $hash));
    }

    public function test_saving_a_page_in_the_admin_keeps_its_layout(): void
    {
        $this->actingAs(User::where('is_admin', true)->firstOrFail());
        $page = Page::where('is_home', true)->firstOrFail();
        $before = $page->blocks;

        // Save without touching anything: the block tree must come back identical.
        \Livewire\Livewire::test(\App\Filament\Resources\Pages\Pages\EditPage::class, ['record' => $page->getRouteKey()])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame(json_encode($before), json_encode($page->fresh()->blocks));

        // Change one heading through the content editor: only that heading changes.
        $component = \Livewire\Livewire::test(\App\Filament\Resources\Pages\Pages\EditPage::class, ['record' => $page->getRouteKey()]);
        $rows = $component->get('data.content_rows');
        $key = collect($rows)->search(fn ($r) => ($r['type'] ?? null) === 'heading');
        $component->set("data.content_rows.{$key}.title", 'Changed heading')->call('save')->assertHasNoFormErrors();

        $after = json_encode($page->fresh()->blocks);
        $this->assertStringContainsString('Changed heading', $after);
        $this->assertSame(strlen(json_encode($before)) - strlen($rows[$key]['title']) + strlen('Changed heading'), strlen($after));
        $this->get('/')->assertSee('Changed heading');
    }
}
