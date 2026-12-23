<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} | Graduates' Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4fdf8] text-[#020c06]">
    <main class="mx-auto max-w-3xl px-4 py-10">
        <a class="text-sm text-emerald-700 hover:underline" href="{{ route('articles.index') }}">Back to articles</a>

        <article class="mt-6 rounded border border-slate-200 bg-white p-6 sm:p-8">
            <p class="text-sm font-semibold text-emerald-700">{{ $article->category }}</p>
            <h1 class="mt-3 text-3xl font-bold">{{ $article->title }}</h1>

            <p class="mt-4 text-sm text-slate-600">
                By {{ $article->author_name }}
                @if ($article->published_at)
                    · {{ $article->published_at->format('F j, Y') }}
                @endif
                · {{ $article->reading_time_minutes }} min read
            </p>

            @if ($article->tags)
                <ul class="mt-5 flex flex-wrap gap-2">
                    @foreach ($article->tags as $tag)
                        <li class="rounded-full bg-[#80ebe8] px-3 py-1 text-xs font-semibold">{{ $tag }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-8 whitespace-pre-line leading-7">{{ $article->content }}</div>
        </article>
    </main>
</body>
</html>
