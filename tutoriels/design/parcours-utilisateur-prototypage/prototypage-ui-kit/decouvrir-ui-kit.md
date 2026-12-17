# Découvrir l'UI Kit avec Tailwind CSS et Preline UI

## 1. Bases de l'UI Kit avec Tailwind CSS

Les classes ci-dessous utilisent les valeurs arbitraires de Tailwind pour reprendre exactement les tokens du système fourni, sans les rapprocher des couleurs ou tailles par défaut de Tailwind. Les classes `dark:` correspondent au mode sombre.

### Palette de couleurs

| Rôle | Mode clair | Mode sombre |
|---|---|---|
| Fond (`background`) | `bg-[#F5FEFC]` | `dark:bg-[#0e1615]` |
| Texte principal (`text`) | `text-[#151D1C]` | `dark:text-[#f0f2f2]` |
| Primaire (`primary`) | `bg-[#053734]` | `dark:bg-[#a5d2cd]` |
| Texte sur primaire (`on-primary`) | `text-[#FFFFFF]` | `dark:text-[#00201E]` |
| Secondaire / catégories (`secondary`) | `bg-[#2d7970]` | `dark:bg-[#2d7970]` |
| Texte sur secondaire (`on-secondary`) | `text-[#FFFFFF]` | `dark:text-[#FFFFFF]` |
| Accent (`accent`) | `text-[#006A62]` | `dark:text-[#59d4c6]` |
| Texte sur accent (`on-accent`) | `text-[#FFFFFF]` | `dark:text-[#00201D]` |
| Surface (`surface`) | `bg-[#FFFFFF]` | `dark:bg-[#151D1C]` |
| Texte sur surface (`on-surface`) | `text-[#151D1C]` | `dark:text-[#f0f2f2]` |
| Surface élevée (`surface-elevated`) | `bg-[#EAF3F0]` | `dark:bg-[#1E2827]` |
| Bordure (`border`) | `border-[#C0C8C6]` | `dark:border-[#2A3231]` |
| Texte secondaire (`muted`) | `text-[#404847]` | `dark:text-[#A4ADAB]` |
| Erreur (`error`) | `bg-[#BA1A1A]` | `dark:bg-[#FFB4AB]` |
| Texte sur erreur (`on-error`) | `text-[#FFFFFF]` | `dark:text-[#690005]` |

Pour une même couleur, adapter le préfixe à l'usage : `bg-[...]` pour un fond, `text-[...]` pour le texte et `border-[...]` pour une bordure. Exemple de fond de page : `bg-[#F5FEFC] dark:bg-[#0e1615]`. Les couleurs d'état ne doivent pas être le seul indicateur : associer une couleur à une icône et à un libellé.

### Typographie (tailles de texte)

Les familles de caractères doivent être chargées par le projet. Les valeurs arbitraires ci-dessous en reprennent le nom et les mesures exactes.

| Usage / token | Classes Tailwind |
|---|---|
| Grand titre (mobile → grand écran, `display-lg-mobile` → `display-lg`) | `font-['Cormorant_Garamond'] text-[28px] font-bold leading-[34px] tracking-normal md:text-[36px] md:leading-[42px] md:tracking-[-0.25px]` |
| Titre intermédiaire (`headline-md`) | `font-['Cormorant_Garamond'] text-[22px] font-semibold leading-[28px] tracking-normal` |
| Titre de carte (`title-md`) | `font-['PT_Sans'] text-[15px] font-bold leading-[20px] tracking-normal` |
| Texte normal (`body-md`) | `font-['PT_Sans'] text-[14px] font-normal leading-[20px] tracking-[0.1px]` |
| Libellé (`label-lg`) | `font-['PT_Sans'] text-[13px] font-bold leading-[18px] tracking-[0.2px]` |
| Petit libellé (`label-sm`) | `font-['Spline_Sans_Mono'] text-[11px] font-medium leading-[16px] tracking-[0.3px]` |
| Texte monospace (`mono-md`) | `font-['Spline_Sans_Mono'] text-[13px] font-normal leading-[18px] tracking-normal` |

### Espacement et mise en page

| Token | Valeur | Classes Tailwind équivalentes |
|---|---:|---|
| `xs` | 4 px | `p-1`, `gap-1` |
| `sm` | 8 px | `p-2`, `gap-2` |
| `md` | 12 px | `p-3`, `gap-3` |
| `lg` | 16 px | `p-4`, `gap-4` |
| `xl` | 24 px | `p-6`, `gap-6` |
| `section` | 32 px | `py-8`, `my-8`, `gap-8` |

La grille de référence utilise `grid grid-cols-12`, `max-w-[1120px]` et des gouttières de `16px` (`px-4`). Dans l'espace de travail, la colonne de lecture est `max-w-[64ch]` et le rail de ressources `w-[320px]`.

### Rayons de bordure et ombres

| Token de forme | Valeur | Classe Tailwind |
|---|---:|---|
| `sm` | 2 px | `rounded-[2px]` |
| `DEFAULT` | 4 px | `rounded-[4px]` |
| `md` | 6 px | `rounded-[6px]` |
| `full` | 9999 px | `rounded-full` |

Le système ne définit pas d'ombre portée : utiliser `shadow-none`. La séparation des niveaux repose sur une bordure de `1px` (`border`) et sur les teintes distinctes `background`, `surface` et `surface-elevated`, plutôt que sur une ombre ajoutée.

## 2. Les 4 composants principaux avec Preline UI

Les classes de couleurs de chaque exemple doivent reprendre les rôles décrits dans la palette ci-dessus. Les préfixes `sm:`, `md:` et `lg:` appliquent les utilitaires Tailwind à partir de ces points de rupture.

### Header / Navbar

**Rôle :** présenter l'identité visuelle, les liens principaux et les actions, en gardant la navigation accessible sur toutes les tailles d'écran.

- **Mobile :** afficher la marque et un bouton de menu. Le bouton `hs-collapse-toggle` contrôle le panneau d'identifiant `nav-collapse` avec `data-hs-collapse="#nav-collapse"`, `aria-controls="nav-collapse"` et `aria-expanded="false"`. Le panneau est replié au départ; le plugin Preline Collapse l'ouvre et le referme.
- **Grand écran :** masquer le bouton (`sm:hidden`) et afficher les liens à l'horizontale (`sm:block`, `sm:flex-row`). Le panneau est visible à partir du point de rupture `sm`.
- **Classes de base :** conteneur `flex flex-wrap items-center justify-between`; panneau `hs-collapse hidden w-full basis-full grow overflow-hidden transition-[height] duration-300 sm:block`; liens `flex flex-col gap-2 sm:flex-row sm:items-center`. Ajouter au bouton `hs-collapse-toggle sm:hidden` et l'attribut `data-hs-collapse` qui cible le panneau.
- **Comportement Preline :** `hs-collapse` et `hs-collapse-toggle` sont les sélecteurs du plugin; `hs-collapse-open:*` permet de styliser l'état ouvert. Le JavaScript de Collapse doit être inclus ou Preline UI doit être installé comme package.

### Hero Section

**Rôle :** accueillir la personne avec un titre prioritaire, un texte bref et, si nécessaire, une illustration ou une action principale.

- **Mobile :** empiler le texte, l'action et l'illustration en une colonne; conserver un ordre de lecture naturel.
- **Grand écran :** placer le texte et le visuel côte à côte, chacun dans une colonne.
- **Classes de base :** zone `mx-auto grid max-w-[1120px] grid-cols-1 items-center gap-8 px-4 py-8 md:grid-cols-2`; titre avec les classes `display-lg` ci-dessus; bouton d'action avec les tokens primaire et `rounded-[4px]`.
- **Comportement Preline :** il s'agit d'une composition de mise en page Tailwind, sans hook JavaScript Preline requis.

### Card (carte)

**Rôle :** regrouper une image, un titre, une description et une action autour d'un même élément.

- **Mobile :** afficher une carte par rangée, avec l'image au-dessus du contenu et une action facile à atteindre.
- **Grand écran :** distribuer les cartes en grille responsive; une disposition horizontale peut placer image et contenu côte à côte si l'espace le permet.
- **Classes de base :** grille `grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3`; carte `overflow-hidden rounded-[4px] border border-[#C0C8C6] bg-[#FFFFFF] shadow-none dark:border-[#2A3231] dark:bg-[#151D1C]`; image `w-full`; contenu `p-4`; titre `title-md`; texte `body-md`; action après le texte.
- **Comportement Preline :** une carte statique n'a pas besoin de JavaScript. Composer ses zones avec les utilitaires Tailwind; réserver le hook d'un composant Preline aux interactions qui le nécessitent.

### Footer

**Rôle :** regrouper les liens secondaires, informations utiles et mentions de bas de page.

- **Mobile :** empiler les groupes de liens en une colonne, avec des espacements suffisants.
- **Grand écran :** aligner les groupes en plusieurs colonnes, puis placer les mentions de bas de page sur une ligne séparée ou alignée selon l'espace disponible.
- **Classes de base :** conteneur `mx-auto max-w-[1120px] px-4 py-8`; groupes `grid grid-cols-1 gap-6 md:grid-cols-4`; alignement responsive `md:items-start`. Appliquer les tokens de fond, de texte et de bordure de la palette.
- **Comportement Preline :** le pied de page est une composition Tailwind responsive; aucun hook JavaScript Preline n'est requis par défaut.

## 3. Glossaire

- **UI Kit :** ensemble réutilisable de règles visuelles et de composants d'interface.
- **Tailwind CSS :** framework CSS qui compose les styles à partir de classes utilitaires.
- **Preline UI :** bibliothèque de composants et de comportements d'interface construite autour de Tailwind CSS.
- **Responsive :** adaptation de la disposition et des éléments d'interface à la largeur de l'écran.

### Références Preline

- [Navbar responsive](https://preline.co/docs/components/navbar.html)
- [Plugin Collapse](https://preline.co/plugins/collapse.html)
- [Cartes](https://preline.co/docs/components/card.html)
