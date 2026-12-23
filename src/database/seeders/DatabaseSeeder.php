<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Article::factory()->create([
            'title' => 'How to start a career in Laravel',
            'slug' => 'how-to-start-a-career-in-laravel',
            'author_name' => 'Yasmine Benali',
            'category' => 'Laravel Tutorials',
            'tags' => ['Laravel', 'Career'],
            'content' => 'Start with the fundamentals of PHP and build small projects. ' .
                'Practice routing, validation, Eloquent, and tests before applying for opportunities.',
        ]);

        Article::factory()->draft()->create([
            'title' => 'Private draft',
            'slug' => 'private-draft',
        ]);

        Article::factory()->pending()->create([
            'title' => 'Article awaiting review',
            'slug' => 'article-awaiting-review',
        ]);

        Article::factory()->archived()->create([
            'title' => 'Archived article',
            'slug' => 'archived-article',
        ]);
    }
}
