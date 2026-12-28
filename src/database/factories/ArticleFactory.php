<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'slug' => fake()->unique()->slug(),
            'author_name' => fake()->name(),
            'excerpt' => fake()->paragraph(),
            'category' => 'Career Advice',
            'tags' => ['Laravel', 'Career'],
            'content' => fake()->paragraphs(4, true),
            'reading_time' => fake()->numberBetween(1, 10),
            'is_published' => true,
            'status' => 'Published',
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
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
