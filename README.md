# ERP VEM (Vercorium) — Documentation Technique & Déploiement

## 1. Présentation du Projet
Application web interne de gestion opérationnelle développée sous **Laravel** et **PostgreSQL** avec gestion des habilitations **Spatie Laravel-Permission** et interface unifiée aux couleurs **Corail / Saumon** (`#431407`, `#c2410c`, `#ff7f6a`, `#fff7f5`).

### Modules intégrés
- **Utilisateurs & Habilitations (`/admin/users`) :** Gestion des collaborateurs, matricules VEM, affectations par site, rôles Spatie, plafonds de validation d'achat et activation/suspension des comptes.
- **Stocks & Alertes (`/stocks`) :** Suivi de l'inventaire multi-sites, alertes automatiques sous seuil critique et journalisation des entrées/sorties.
- **Achats Fournisseurs (`/achats`) :** Émission de bons de commande, workflow de validation (`en_attente` → `commandee` → `recue`) et réception automatique en stock via transaction SQL.

---

## 2. Arborescence du Livrable
```text
Hello-World/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/UserController.php
│   │   ├── CommandeFournisseurController.php
│   │   ├── DashboardController.php
│   │   └── StockController.php
│   └── Models/
│       ├── Article.php
│       ├── CommandeFournisseur.php
│       ├── Fournisseur.php
│       ├── LigneCommande.php
│       ├── MouvementStock.php
│       ├── Site.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/VemErpSeeder.php
├── resources/views/
│   ├── layouts/navigation.blade.php
│   ├── dashboard.blade.php
│   ├── users/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── stocks/index.blade.php
│   └── achats/index.blade.php
└── routes/web.php
```

---

## 3. Installation & Lancement Local
```powershell
# 1. Installer les dépendances PHP et JS
composer install
npm install && npm run build

# 2. Exécuter les migrations et le jeu de données de démonstration
php artisan migrate
php artisan db:seed --class=VemErpSeeder

# 3. Nettoyer les caches et démarrer le serveur
php artisan optimize:clear
php artisan serve
```

## 4. Comptes de Démonstration
- **Administrateur :** `admin@vercorium.fr` / `password` (Plafond validation : `50 000 €`)
- **Magasinier :** `stock@vercorium.fr` / `password` (Plafond validation : `1 500 €`)
