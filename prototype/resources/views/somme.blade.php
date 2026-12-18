<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Somme de deux nombres</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen grid place-items-center bg-slate-100 text-slate-900">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
        <h1 class="text-2xl font-bold">Somme de deux nombres</h1>
        <p class="mt-5">x = <strong>{{ $x }}</strong></p>
        <p class="mt-2">y = <strong>{{ $y }}</strong></p>
        <p class="mt-5 rounded-lg bg-blue-50 p-4 text-lg">{{ $x }} + {{ $y }} = <strong>{{ $somme }}</strong></p>
    </main>
</body>
</html>
