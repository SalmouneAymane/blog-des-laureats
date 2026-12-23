<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graduates' Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4fdf8] text-[#020c06]">
    <main class="mx-auto max-w-5xl px-4 py-10">
        <h1 class="font-serif text-3xl font-bold">Graduates' Blog</h1>

        @if ($articles->isEmpty())
            <p class="mt-6 rounded border border-slate-200 bg-white p-6">No published articles yet.</p>
        @else
            <div class="mt-8 grid gap-4 md:grid-cols-2">
                @foreach ($articles as $article)
                    <article class="rounded border border-slate-200 bg-white p-5">
                        <p class="text-sm text-slate-600">{{ $article->category }}</p>
                        <h2 class="mt-2 text-xl font-bold">
                            <a class="hover:text-emerald-700" href="{{ route('articles.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h2>
                        <p class="mt-3 text-sm text-slate-600">
                            {{ $article->author_name }}
                            @if ($article->published_at)
                                · {{ $article->published_at->format('F j, Y') }}
                            @endif
                        </p>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
