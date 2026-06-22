# Installation WordPress Locale — TRAVEL-AFFILIATE

## Prérequis

| Logiciel | Version minimale | Recommandé |
|---|---|---|
| PHP | 8.1+ | 8.2 |
| MySQL | 5.7+ | 8.0 |
| MariaDB | 10.4+ | 10.11 |
| Apache / Nginx | - | Apache 2.4 |
| Serveur local | - | XAMPP 8.2+ |

## Création de la base de données

```sql
CREATE DATABASE IF NOT EXISTS travel_affiliate
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Sous XAMPP, utiliser phpMyAdmin (http://localhost/phpmyadmin) ou la ligne de commande :

```bash
mysql -u root -e "CREATE DATABASE travel_affiliate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## Installation WordPress locale

1. Copier le modèle de configuration :

```bash
cp wp-config-sample-local.php wp-config.php
```

2. Générer les clés secrètes depuis https://api.wordpress.org/secret-key/1.1/salt/ et les remplacer dans `wp-config.php`.

3. Lancer l'installateur WordPress :

   - Ouvrir http://localhost/travel-affiliate/ (ou le chemin configuré)
   - Suivre l'assistant d'installation (français)
   - Titre du site : ATLAS NOMAD — Morocco Trip Finder
   - Identifiants admin à choisir

## Configuration post-installation

### Permaliens

1. Aller dans Réglages → Permaliens
2. Choisir « Nom de l'article » (`/%postname%/`)
3. Enregistrer

### Thème

1. Aller dans Apparence → Thèmes
2. Activer **Morocco Trip Finder**

### Plugin

1. Aller dans Extensions → Extensions installées
2. Activer **Morocco Trip Affiliate Core**

### Vérification des CPT

1. Aller dans le menu d'administration
2. Vérifier que les 7 CPT apparaissent :

   - Destinations
   - Activities
   - Tours
   - Hotel Partners
   - Travel Guides
   - Comparisons
   - Affiliate Offers

3. Vérifier que les taxonomies sont visibles dans l'éditeur de chaque CPT

### Vérification des templates

1. Créer une publication pour chaque CPT
2. Visiter la page sur le front-end
3. Vérifier que le template `single-{cpt}.php` s'affiche correctement
4. Visiter l'archive `/{cpt-slug}/`
5. Vérifier que le template `archive-{cpt}.php` s'affiche

## Problèmes fréquents

### Sous Windows / XAMPP

| Problème | Cause | Solution |
|---|---|---|
| Erreur 500 après installation | Permissions de fichiers | Vérifier que `wp-config.php` appartient à l'utilisateur courant |
| CSS non chargée | Permaliens non réécrits | Aller dans Réglages → Permaliens → Enregistrer |
| CPT 404 | Règles de réécriture périmées | Activer/désactiver le plugin mtaf-core ou aller dans Réglages → Permaliens → Enregistrer |
| Base de données non trouvée | MySQL non démarré | Lancer le service MySQL depuis le panneau XAMPP |
| Uploads impossibles | Dossier wp-content/uploads manquant | Créer le dossier manuellement avec droits 755 |

### Commandes Git à ne pas oublier

```bash
# Ne JAMAIS committer wp-config.php
git status                        # vérifier que wp-config.php n'apparaît pas
git add -A                        # ajouter tous les fichiers sauf wp-config.php (via .gitignore)
git commit -m "description"
```

## Structure du projet

```
TRAVEL-AFFILIATE/
├── wp-admin/                     # WordPress core (versionnable)
├── wp-includes/                  # WordPress core (versionnable)
├── wp-content/
│   ├── themes/
│   │   └── morocco-trip-finder/  # Thème custom
│   ├── plugins/
│   │   └── mtaf-core/            # Plugin custom
│   └── uploads/                  # Non versionné (dans .gitignore)
├── index.php                     # WordPress core
├── wp-config-sample-local.php    # Modèle de configuration locale
├── wp-config.php                 # NON versionné (dans .gitignore)
├── docs/                         # Documentation du projet
└── README.md
```
