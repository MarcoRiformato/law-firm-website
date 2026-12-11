<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_drafts_are_hidden_from_the_public(): void
    {
        $category = Category::factory()->create();
        User::factory()->create();
        $draft = Article::factory()->create(['status' => 'draft', 'category_id' => $category->id, 'title' => 'Bozza segreta']);
        $published = Article::factory()->create(['status' => 'published', 'category_id' => $category->id]);

        $this->get('/articles/'.$draft->id)->assertNotFound();
        $this->get('/articles/'.$published->id)->assertOk();
        $this->get('/articles/999999')->assertNotFound();

        $this->get('/articles')->assertOk()->assertDontSee('Bozza segreta');

        // Admin can preview drafts
        $this->actingAs($this->admin())->get('/articles/'.$draft->id)->assertOk();
    }

    public function test_admin_can_recreate_an_article_with_the_title_of_a_deleted_one(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        $payload = ['title' => 'Novità appalti', 'status' => 'published', 'category_id' => $category->id];

        $this->actingAs($admin)->post('/admin/articles/store', $payload)->assertRedirect();
        $first = Article::where('title', 'Novità appalti')->firstOrFail();
        $this->actingAs($admin)->delete('/admin/articles/'.$first->id)->assertRedirect();

        $this->actingAs($admin)->post('/admin/articles/store', $payload)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('novita-appalti-2', Article::latest('id')->first()->slug);
    }

    public function test_article_requires_title_and_category(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/articles/store', ['status' => 'draft'])
            ->assertSessionHasErrors(['title', 'category_id']);
    }

    public function test_non_admin_cannot_access_admin(): void
    {
        $this->get('/admin/admindashboard')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/admindashboard')->assertRedirect('/');
    }

    public function test_missing_case_returns_404(): void
    {
        $this->get('/cases/999')->assertNotFound();
    }
}
