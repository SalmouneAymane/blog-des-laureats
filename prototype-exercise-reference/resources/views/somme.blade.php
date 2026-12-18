<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Somme de deux nombres</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f1f5f9; color: #0f172a; font: 16px/1.5 system-ui, sans-serif; }
        main { width: min(90%, 28rem); box-sizing: border-box; padding: 2rem; border-radius: 1rem; background: white; box-shadow: 0 12px 32px #0f172a14; }
        h1 { margin-top: 0; font-size: 1.5rem; }
        .result { margin-bottom: 0; padding: 1rem; border-radius: .75rem; background: #eff6ff; font-size: 1.25rem; }
    </style>
</head>
<body>
    <main>
        <h1>Somme de deux nombres</h1>
        <p>x = <strong>{{ $x }}</strong></p>
        <p>y = <strong>{{ $y }}</strong></p>
        <p class="result">{{ $x }} + {{ $y }} = <strong>{{ $somme }}</strong></p>
    </main>
</body>
</html>
