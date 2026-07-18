# Thème WordPress ALEODATA

Thème sur mesure pour le site vitrine ALEODATA (agence IA & développement d'apps),
reprenant le design et le contenu du site React/Netlify.

## Installation

1. Compressez ce dossier `aleodata-wp-theme` en `.zip` (ou utilisez `aleodata-wp-theme.zip` fourni).
2. Dans l'admin WordPress : **Apparence → Thèmes → Ajouter → Téléverser un thème**.
3. Sélectionnez le zip puis **Installer** → **Activer**.
4. Allez sur la page d'accueil du site : le contenu s'affiche automatiquement
   (le thème utilise `front-page.php`, aucune configuration "page statique" n'est nécessaire).

## Personnaliser le contenu

Tout le contenu (services, étapes du processus, textes) est dans :
- `template-parts/hero.php`
- `template-parts/services.php` (tableau `$aleodata_services`)
- `template-parts/process.php` (tableau `$aleodata_steps`)
- `template-parts/cta.php`
- `footer.php`

Modifiez directement ces tableaux PHP pour changer les textes, sans toucher au design.

## Menus (optionnel)

Dans **Apparence → Menus**, créez un menu et assignez-le à l'emplacement
"Menu principal" pour remplacer le menu par défaut (Services / Processus / Contact).

## Couleurs / design

Les variables de couleur sont en haut de `style.css` (`:root`) :
- `--color-ink` : fond principal (bleu nuit)
- `--color-accent` / `--color-accent-2` : dégradé violet → cyan

## Prérequis

- WordPress 6.0+
- PHP 7.4+
- Aucun plugin requis (thème autonome)
