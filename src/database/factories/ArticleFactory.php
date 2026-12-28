<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $content = implode("\n\n", fake()->paragraphs(5));

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'excerpt' => fake()->paragraph(2),
            'content' => $content,
            'author_name' => fake()->name(),
            'category' => 'Career Advice',
            'tags' => ['Laravel', 'Career'],
            'reading_time' => max(1, (int) ceil(str_word_count($content) / 200)),
            'is_published' => true,
            'status' => 'Published',
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'is_published' => true,
            'status' => 'Published',
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'is_published' => false,
            'status' => 'Draft',
            'published_at' => null,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (): array => [
            'is_published' => false,
            'status' => 'Pending',
            'published_at' => null,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (): array => [
            'is_published' => false,
            'status' => 'Archived',
            'published_at' => null,
        ]);
    }
}
