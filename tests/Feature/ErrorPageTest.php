<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    public function test_404_page_is_in_italian(): void
    {
        $this->get('/pagina-che-non-esiste')
            ->assertNotFound()
            ->assertSee('Pagina non trovata');
    }

    public function test_sitemap_lists_public_pages_and_published_articles_only(): void
    {
        $user = \App\Models\User::factory()->create();
        $category = \App\Models\Category::create(['name' => 'Appalti']);
        $published = \App\Models\Article::create(['title' => 'Pubblicato', 'slug' => 'pubblicato', 'status' => 'published', 'category_id' => $category->id, 'user_id' => $user->id]);
        $draft = \App\Models\Article::create(['title' => 'Bozza', 'slug' => 'bozza', 'status' => 'draft', 'category_id' => $category->id, 'user_id' => $user->id]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('privacy'), false)
            ->assertSee(route('articles.show', $published->id), false)
            ->assertDontSee(route('articles.show', $draft->id), false);
    }
}
