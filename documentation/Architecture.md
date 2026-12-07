# Architecture Technique — Portail Web VEM

## 1. Contexte et Objectifs
L'application web de **Vercorium Extraction & Modélisation (VEM)** centralise la gestion opérationnelle (back-office) et la communication institutionnelle (front-office) de l'entreprise sur ses trois sites (Siège de Valence, Site pilote du Vercors, Laboratoire UGA de Grenoble).

## 2. Stack Technique
- **Langage :** PHP 8.3+
- **Framework :** Laravel 13 (Architecture MVC)
- **Authentification :** Laravel Breeze
- **Gestion des rôles et permissions :** `spatie/laravel-permission`
- **Journalisation des actions :** `spatie/laravel-activitylog`
- **Génération de documents PDF :** `barryvdh/laravel-dompdf`
- **Moteur de templates Front-end :** Blade & Tailwind CSS
- **Base de données :** PostgreSQL (SQLite utilisé en développement local)
- **Versionning & Déploiement :** Git / Gitea, hébergement sous ISPConfig

## 3. Structure des dossiers clés
- `app/Http/Controllers/` : Logique métier découpée par domaine (`Admin`, `Terrain`, `Logistique`, `Front`).
- `app/Models/` : Entités Eloquent reliées aux tables PostgreSQL.
- `database/migrations/` : Historique de création des 21 tables de la base de données.
- `database/seeders/` : Initialisation des 8 rôles, 26 permissions et données de démonstration.
- `resources/views/` : Vues Blade organisées par module.
- `routes/web.php` : Définition des routes publiques et protégées par middlewares (`auth`, `role`, `permission`).
- `docs/` : Documentation technique du projet.
