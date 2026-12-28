<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'how-to-start-a-career-in-laravel',
                'title' => 'How to start a career in Laravel',
                'excerpt' => 'A practical roadmap for learning PHP and Laravel before applying for a first role.',
                'content' => 'Start with the fundamentals of PHP and build small projects. Practice routing, validation, Eloquent, and tests before applying for opportunities.',
                'author_name' => 'Yasmine Benali',
                'category' => 'Laravel Tutorials',
                'tags' => ['Laravel', 'Career'],
                'reading_time' => 1,
                'is_published' => true,
                'status' => 'Published',
                'published_at' => now()->subDays(1),
            ],
            [
                'slug' => 'preparing-for-your-first-technical-interview',
                'title' => 'Preparing for Your First Technical Interview',
                'excerpt' => 'Review the fundamentals, explain your decisions, and practice realistic questions.',
                'content' => 'Prepare concise examples from your projects, revisit core programming concepts, and practice explaining your technical decisions clearly.',
                'author_name' => 'Amine El Idrissi',
                'category' => 'Career Advice',
                'tags' => ['Interview', 'Career'],
                'reading_time' => 2,
                'is_published' => true,
                'status' => 'Published',
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'building-a-mobile-friendly-portfolio',
                'title' => 'Building a Mobile-Friendly Portfolio',
                'excerpt' => 'Present your projects clearly for recruiters and mobile visitors.',
                'content' => 'Choose a few strong projects, document your responsibilities, and test every portfolio page on small screens and slow networks.',
                'author_name' => 'Israa Mansouri',
                'category' => 'Portfolio',
                'tags' => ['Portfolio', 'Responsive Design'],
                'reading_time' => 2,
                'is_published' => true,
                'status' => 'Published',
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'working-effectively-with-git',
                'title' => 'Working Effectively with Git',
                'excerpt' => 'Use small commits and clear branches to keep collaborative work understandable.',
                'content' => 'Create focused branches, write clear commit messages, review diffs before pushing, and resolve merge conflicts carefully.',
                'author_name' => 'Khawla Benjelloun',
                'category' => 'Development',
                'tags' => ['Git', 'Teamwork'],
                'reading_time' => 2,
                'is_published' => true,
                'status' => 'Published',
                'published_at' => now()->subDays(7),
            ],
            [
                'slug' => 'from-student-project-to-production',
                'title' => 'From Student Project to Production',
                'excerpt' => 'Turn a course project into a reliable application with tests and deployment practices.',
                'content' => 'Document setup requirements, add automated tests, secure configuration values, and deploy in stages before announcing the application.',
                'author_name' => 'Youssef Amrani',
                'category' => 'Deployment',
                'tags' => ['Laravel', 'Deployment'],
                'reading_time' => 2,
                'is_published' => true,
                'status' => 'Published',
                'published_at' => now()->subDays(9),
            ],
            [
                'slug' => 'private-draft',
                'title' => 'Private Draft',
                'excerpt' => 'This draft is not available to public readers.',
                'content' => 'This article is a draft and remains unavailable until it is reviewed and published.',
                'author_name' => 'Test Author',
                'category' => 'Writing',
                'tags' => ['Draft'],
                'reading_time' => 1,
                'is_published' => false,
                'status' => 'Draft',
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
