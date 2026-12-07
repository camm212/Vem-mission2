# Modèle de Données (MPD) — Base PostgreSQL VEM

## 1. Gestion des accès et journalisation
- **`users`** (`id`, `name`, `email`, `password`, `email_verified_at`, `created_at`, `updated_at`)
- **`roles` / `permissions` / `model_has_roles`** : Tables gérées par *Spatie Permission* attribuant l'un des 8 profils métiers (`Administrateur`, `Direction`, `Chef de site`, `Chef de service`, `Technicien`, `Logistique`, `Chercheur`, `Partenaire`).
- **`activity_log`** : Enregistrement de l'historique des actions sensibles et connexions.

## 2. Exploitation minière et relevés scientifiques
- **`sites`** (`id`, `nom`, `type` [siege|extraction|laboratoire], `adresse`)
- **`types_capteur`** (`id`, `nom`, `unite`)
- **`releves_forage`** (`id`, `site_id` [FK], `operateur_id` [FK users], `date_releve`, `profondeur`, `observations`, `anomalies`)
- **`mesures_capteur`** (`id`, `releve_id` [FK], `type_capteur_id` [FK], `valeur`, `mesure_at`)

## 3. Logistique, stocks et approvisionnements
- **`transporteurs`** (`id`, `nom`, `telephone`, `email`)
- **`mouvements_minerai`** (`id`, `type` [extraction|transport|stockage], `volume_tonnes`, `origine`, `destination`, `statut` [prevu|en_transit|livre], `transporteur_id` [FK], `user_id` [FK], `date_mouvement`)
- **`bons_transport`** (`id`, `mouvement_id` [FK], `numero` [UNIQUE], `genere_at`)
- **`articles`** (`id`, `reference` [UNIQUE], `nom`, `categorie` [materiel|outil|piece], `quantite`, `seuil_alerte`)
- **`mouvements_stock`** (`id`, `article_id` [FK], `user_id` [FK], `type` [entree|sortie], `quantite`, `motif`)
- **`fournisseurs`** (`id`, `nom`, `email`, `telephone`)
- **`commandes_fournisseurs`** (`id`, `fournisseur_id` [FK], `user_id` [FK], `statut` [brouillon|commandee|recue], `date_commande`, `date_reception`)
- **`lignes_commande`** (`id`, `commande_id` [FK], `article_id` [FK], `quantite`)

## 4. Communication externe (Front-Office)
- **`pages`** (`id`, `slug` [UNIQUE], `titre`, `contenu`)
- **`actualites`** (`id`, `titre`, `contenu`, `auteur_id` [FK users], `publie_at`)
- **`rapports_environnementaux`** (`id`, `titre`, `type` [mensuel|trimestriel], `annee`, `periode`, `fichier`)
- **`messages_contact`** (`id`, `nom`, `email`, `type` [contact|partenariat], `message`, `lu`)
