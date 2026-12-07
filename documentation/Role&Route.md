# Matrice des Rôles et des Routes

## 1. Répartition des droits par profil

| Rôle | Utilisateurs | Relevés & Capteurs | Minerai & Transports | Stocks & Commandes | Communication & Rapports |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Administrateur** | CRUD | CRUD | CRUD | CRUD | CRUD + Logs |
| **Direction** | Lecture | Lecture | Lecture | Lecture | Lecture |
| **Chef de service** | CRUD | - | - | - | - |
| **Chef de site** | - | CRUD Relevés / Gestion Capteurs | - | Lecture Stocks | - |
| **Technicien** | - | Création/Modif Relevés | - | Entrées/Sorties Stocks | - |
| **Logistique** | - | Lecture Relevés | CRUD + Bons PDF | CRUD Stocks & Commandes | - |
| **Chercheur** | - | Lecture + Export | - | - | Lecture Rapports |
| **Partenaire** | - | - | - | - | Lecture Actualités & Rapports |

## 2. Principales routes de l'application
- **Public (Front-Office) :**
    - `GET /` : Accueil et présentation institutionnelle
    - `GET /actualites` : Liste des actualités et communiqués
    - `GET /rapports-environnementaux` : Consultation des rapports périodiques
    - `GET|POST /contact` : Formulaire de contact et demande de partenariat
- **Espace Authentifié (Back-Office) :**
    - `GET /dashboard` : Tableau de bord adapté au rôle connecté
    - `Resource /admin/users` : Gestion des comptes utilisateurs (`Administrateur`, `Chef de service`)
    - `Resource /releves` & `GET /capteurs` : Suivi des forages et export des mesures
    - `Resource /mouvements-minerai` & `GET /bons-transport/{id}/pdf` : Traçabilité minerai et génération PDF
    - `Resource /articles`, `POST /mouvements-stock`, `Resource /commandes` : Gestion des stocks et fournisseurs
