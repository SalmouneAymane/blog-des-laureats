<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasColumn('articles', 'excerpt')) {
                $table->text('excerpt')->nullable();
            }

            if (! Schema::hasColumn('articles', 'reading_time')) {
                $table->unsignedSmallInteger('reading_time')->default(1);
            }

            if (! Schema::hasColumn('articles', 'is_published')) {
                $table->boolean('is_published')->default(false);
            }
        });

        if (Schema::hasColumn('articles', 'excerpt')) {
            $articles = DB::table('articles')
                ->whereNull('excerpt')
                ->get(['id', 'content']);

            foreach ($articles as $article) {
                $plainText = trim(strip_tags((string) $article->content));
                $excerpt = mb_substr($plainText, 0, 500);

                DB::table('articles')
                    ->where('id', $article->id)
                    ->update(['excerpt' => $excerpt]);
            }
        }

        if (Schema::hasColumn('articles', 'reading_time')) {
            $articles = DB::table('articles')->get(['id', 'content']);

            foreach ($articles as $article) {
                $wordCount = str_word_count(strip_tags((string) $article->content));
                $readingTime = max(1, (int) ceil($wordCount / 200));

                DB::table('articles')
                    ->where('id', $article->id)
                    ->update(['reading_time' => $readingTime]);
            }
        }

        if (Schema::hasColumn('articles', 'is_published')) {
            DB::table('articles')
                ->where('status', 'Published')
                ->whereNotNull('published_at')
                ->update(['is_published' => true]);

            DB::table('articles')
                ->where(function ($query) {
                    $query->where('status', '!=', 'Published')
                        ->orWhereNull('published_at');
                })
                ->update(['is_published' => false]);
        }

        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasIndex('articles', ['is_published'])) {
                $table->index('is_published');
            }

            if (! Schema::hasIndex('articles', ['published_at'])) {
                $table->index('published_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasIndex('articles', ['is_published'])) {
                $table->dropIndex(['is_published']);
            }

            if (Schema::hasIndex('articles', ['published_at'])) {
                $table->dropIndex(['published_at']);
            }

            $columns = array_values(array_filter([
                Schema::hasColumn('articles', 'excerpt') ? 'excerpt' : null,
                Schema::hasColumn('articles', 'reading_time') ? 'reading_time' : null,
                Schema::hasColumn('articles', 'is_published') ? 'is_published' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
