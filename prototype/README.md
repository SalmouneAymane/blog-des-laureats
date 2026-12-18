# Prototype Laravel : somme de deux nombres

Ce dossier est un projet Laravel autonome. La route `/somme/{x}/{y}` affiche les deux nombres et leur somme; un test Feature vérifie `/somme/3/5`.

## Démarrer

Depuis la racine de ce dépôt, ouvrez PowerShell et entrez dans le projet :

```powershell
Set-Location .\prototype
```

Préparez la configuration et les dépendances si nécessaire :

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
npm install
npm run build
```

Lancez le serveur et consultez `http://127.0.0.1:8000/somme/3/5` :

```powershell
php artisan serve
```

## Réaliser le prototype après l’installation Laravel

1. Dans `routes/web.php`, importez `App\Http\Controllers\SommeController` et déclarez `Route::get('/somme/{x}/{y}', [SommeController::class, 'show'])->name('somme');`.
2. Créez le contrôleur avec `php artisan make:controller SommeController`. Dans `app/Http/Controllers/SommeController.php`, convertissez les paramètres en entiers, calculez `$x + $y` et transmettez `x`, `y` et `somme` à la vue `somme`.
3. Créez `resources/views/somme.blade.php`. Affichez les trois valeurs avec Blade et utilisez Tailwind pour la mise en page.
4. Créez le test avec `php artisan make:test SommeTest`. Dans `tests/Feature/SommeTest.php`, appelez `/somme/3/5`, vérifiez le statut HTTP `200` et la présence des valeurs `3`, `5` et `8`.
5. Exécutez `php artisan test` depuis `prototype/` pour lancer la suite PHPUnit.

## Fichiers principaux

- `routes/web.php` : routes Laravel et route de somme.
- `app/Http/Controllers/SommeController.php` : calcul et réponse Blade.
- `resources/views/somme.blade.php` : affichage avec Tailwind.
- `tests/Feature/SommeTest.php` : vérification automatisée.
