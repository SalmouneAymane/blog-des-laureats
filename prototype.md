
prototype :
Réaliser en autonomie (sans IA générative) un premier exercice complet sous Laravel et PHPUnit : calculer et afficher la **somme de deux variables `x` et `y`** avec un test automatique. 1. **Route et Contrôleur :** Créer une route (ex. `/somme/{x}/{y}`) reliée à un contrôleur qui calcule la somme `$x + $y` et l'envoie à une vue Blade. 2. **Vue Blade :** Créer la vue Blade avec Tailwind CSS pour afficher les valeurs `x`, `y` et le résultat de la somme. 3. **Test automatique PHPUnit :** Écrire un test Feature PHPUnit qui appelle la route avec deux valeurs (ex. `/somme/3/5`) et vérifie le statut HTTP `200` et le résultat (`8`), puis exécuter `php artisan test`.
Contraintes
Livrables : 
✓ Route et contrôleur Laravel pour calculer la somme de `x` et `y`
✓ Vue Blade affichant `x`, `y` et leur somme
✓ Test Feature PHPUnit au vert (`php artisan test`)


realisation:
Refaire en autonomie (assisté par IA) le **travail complet du Sprint 0** sur votre Projet Fil Rouge (**Plateforme Cinéma**) : 1. **Cadrage et backlog :** Initialiser le dépôt Git avec `README.md`, rédiger `docs/cadrage/note-cadrage.md`, `docs/cadrage/stack-technique.md`, `docs/produit/vision-produit.md` et `scrum/product-backlog.md`. 2. **Analyse et maquette :** Rédiger `docs/analyse/empathie.md`, `docs/analyse/personas.md`, `docs/conception/user-flow.md`, `docs/conception/ui-kit.md` et créer la maquette HTML responsive dans `docs/conception/maquettes/index.html`. 3. **Laravel, MySQL et test PHPUnit :** Installer Laravel dans `src/`, configurer les deux bases MySQL (`.env` et `.env.testing`), créer la route `/hello` (`HelloWorldController`, `hello.blade.php`) et valider `HelloWorldTest.php` avec `php artisan test`. 4. **Revue et rétrospective :** Rédiger le procès-verbal de revue (`sprints/pv-review-0.md`) et le bilan de rétrospective (`sprints/retrospective-0.md`).
Contraintes
Livrables : 
✓ Cadrage, Vision Produit et Product Backlog (`docs/cadrage/`, `docs/produit/`, `scrum/product-backlog.md`)
✓ Empathie, Personas, User Flow, UI Kit et maquette HTML (`docs/analyse/`, `docs/conception/`)
✓ Socle Laravel, route `/hello` et test `HelloWorldTest.php` au vert (`src/`)
✓ Revue et rétrospective du Sprint 0 (`sprints/pv-review-0.md`, `sprints/retrospective-0.md`)