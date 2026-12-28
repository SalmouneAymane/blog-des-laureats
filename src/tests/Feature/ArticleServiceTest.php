<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_only_published_articles(): void
    {
        Article::factory()->published()->create([
            'title' => 'Newest published article',
            'published_at' => now()->subDay(),
        ]);
        Article::factory()->published()->create([
            'title' => 'Oldest published article',
            'published_at' => now()->subDays(2),
        ]);
        Article::factory()->draft()->create();

        $articles = app(ArticleService::class)->listPublishedArticles();

        $this->assertCount(2, $articles);
        $this->assertSame('Newest published article', $articles->first()->title);
    }

    public function test_it_returns_a_published_article_by_id(): void
    {
        $article = Article::factory()->published()->create();

        $found = app(ArticleService::class)->getPublishedArticleOrFail($article->id);

        $this->assertTrue($found->is($article));
    }

    public function test_it_rejects_unpublished_and_unknown_articles(): void
    {
        $draft = Article::factory()->draft()->create();
        $service = app(ArticleService::class);

        $this->expectException(ModelNotFoundException::class);

        $service->getPublishedArticleOrFail($draft->id);
    }

    public function test_it_calculates_reading_time(): void
    {
        $service = app(ArticleService::class);

        $this->assertSame(1, $service->calculateReadingTime('A short test'));
        $this->assertSame(2, $service->calculateReadingTime(implode(' ', array_fill(0, 201, 'word'))));
    }
}
