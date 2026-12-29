<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleReadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_model_allows_bulk_creation_for_tutorial_fields(): void
    {
        $article = Article::create([
            'title' => 'Test Tinker',
            'slug' => 'test-tinker',
            'excerpt' => 'Short summary',
            'content' => 'Test content',
            'author_name' => 'Youssef',
            'reading_time' => 1,
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->assertTrue($article->is_published);
        $this->assertSame(1, $article->reading_time);
        $this->assertInstanceOf(\DateTimeInterface::class, $article->published_at);
    }

    public function test_published_scope_excludes_future_articles(): void
    {
        Article::factory()->published()->create([
            'slug' => 'available-now',
            'published_at' => now()->subMinute(),
        ]);

        Article::factory()->create([
            'slug' => 'available-later',
            'is_published' => true,
            'status' => 'Published',
            'published_at' => now()->addDay(),
        ]);

        $this->assertTrue(Article::published()->where('slug', 'available-now')->exists());
        $this->assertFalse(Article::published()->where('slug', 'available-later')->exists());
    }

    public function test_home_page_lists_only_published_articles(): void
    {
        Article::factory()->published()->create([
            'title' => 'Published Laravel Advice',
        ]);
        Article::factory()->draft()->create([
            'title' => 'Private Draft',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Published Laravel Advice')
            ->assertDontSee('Private Draft');
    }

    public function test_reader_can_open_a_complete_published_article(): void
    {
        $article = Article::factory()->published()->create([
            'title' => 'Complete Reading Test',
            'slug' => 'complete-reading-test',
            'author_name' => 'Test Author',
            'category' => 'Career Advice',
            'tags' => ['Career', 'Advice'],
            'content' => 'This is the complete article content.',
        ]);

        $this->get(route('articles.show', $article->id))
            ->assertOk()
            ->assertSee('Complete Reading Test')
            ->assertSee('Test Author')
            ->assertSee('Career Advice')
            ->assertSee('Advice')
            ->assertSee('This is the complete article content.');
    }

    public function test_non_published_articles_return_not_found(): void
    {
        foreach ([
            'draft',
            'pending',
            'archived',
        ] as $state) {
            $article = Article::factory()->{$state}()->create();

            $this->get(route('articles.show', $article->id))
                ->assertNotFound();
        }
    }

    public function test_unknown_article_returns_not_found(): void
    {
        $this->get('/articles/999999')
            ->assertNotFound();
    }

    public function test_article_detail_route_requires_a_numeric_id(): void
    {
        $this->get('/articles/unknown-article')
            ->assertNotFound();
    }
}
