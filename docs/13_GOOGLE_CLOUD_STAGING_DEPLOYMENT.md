# Déploiement Staging — Google Cloud Compute Engine

## 1. Objectif du staging

Mettre à disposition un environnement de préproduction sur Google Cloud pour :

- Visualiser l'avancement du site en conditions réelles
- Tester les CPT, templates et contenus avant mise en production
- Valider le comportement des permaliens et des URL
- Partager un lien public avec les parties prenantes
- Effectuer des tests de performance et de compatibilité

> **Marque publique :** ATLAS NOMAD
> **Projet interne :** TRAVEL-AFFILIATE

---

## 2. Architecture recommandée

| Composant | Technologie |
|---|---|
| Compute Engine | VM e2-small (2 vCPU, 2 Go RAM) |
| OS | Ubuntu 24.04 LTS |
| Serveur web | Apache 2.4 |
| PHP | 8.1+ |
| Base de données | MariaDB 10.11 ou MySQL 8.0 |
| WordPress | 6.7 (français) versionné dans le repo |
| Stockage | Disque persistant 30 Go standard |
| Région | europe-west1 (Belgique) ou europe-west9 (Paris) |

---

## 3. Prérequis Google Cloud

- **Compte Google Cloud** avec billing activé
- **Projet GCP** dédié (ex: `atlas-nomad-staging`)
- **Budget alerte** recommandé (ex: 50 $/mois) pour éviter les dépassements
- **Google Cloud CLI** (optionnel, utilisable via Cloud Shell)
- **Console Google Cloud** pour créer la VM
- **Clé SSH** pour l'accès à la VM

---

## 4. Configuration VM recommandée

Via la console Google Cloud :

1. Aller dans **Compute Engine → Instances de VM**
2. Cliquer **Créer une instance**
3. Configurer :

   | Paramètre | Valeur |
   |---|---|
   | Nom | `atlas-nomad-staging` |
   | Région | `europe-west1` (Belgique) |
   | Zone | `europe-west1-b` |
   | Machine | **E2 — e2-small** (2 vCPU, 2 Go RAM) |
   | Disque de démarrage | Ubuntu 24.04 LTS (20 Go, passer à 30 Go) |
   | HTTP | Activer (80) |
   | HTTPS | Activer (443) |
   | SSH | Activer (22) |

   > **Important :** Cocher « Autoriser le trafic HTTP/HTTPS » dans le pare-feu.

---

## 5. Installation du serveur

### 5.1 Connexion SSH

```bash
ssh -i ~/.ssh/ma-clef.pem utilisateur@IP_VM
```

### 5.2 Mise à jour du système

```bash
sudo apt update && sudo apt upgrade -y
```

### 5.3 Installation Apache

```bash
sudo apt install apache2 -y
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 5.4 Installation PHP et extensions

```bash
sudo apt install php php-mysql php-curl php-gd php-mbstring php-xml php-zip php-intl php-imagick -y
```

Vérifier :
```bash
php -v
```

### 5.5 Installation MariaDB

```bash
sudo apt install mariadb-server -y
sudo mysql_secure_installation
```

### 5.6 Création base de données

```bash
sudo mysql -u root -e "
  CREATE DATABASE travel_affiliate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  CREATE USER 'travel_affiliate_user'@'localhost' IDENTIFIED BY 'change_me';
  GRANT ALL PRIVILEGES ON travel_affiliate.* TO 'travel_affiliate_user'@'localhost';
  FLUSH PRIVILEGES;
"
```

---

## 6. Déploiement du repo

### 6.1 Cloner le dépôt

```bash
cd /var/www
sudo git clone https://github.com/utilisateur/travel-affiliate.git atlas-nomad
```

### 6.2 Permissions

```bash
sudo chown -R www-data:www-data /var/www/atlas-nomad

# Répertoires accessibles en écriture
sudo chmod 755 /var/www/atlas-nomad/wp-content

# uploads si existant
if [ -d /var/www/atlas-nomad/wp-content/uploads ]; then
  sudo chmod 755 /var/www/atlas-nomad/wp-content/uploads
fi
```

### 6.3 Configuration VirtualHost Apache

Copier le fichier d'exemple :

```bash
sudo cp server/apache/atlas-nomad-staging.conf.example /etc/apache2/sites-available/atlas-nomad.conf
sudo nano /etc/apache2/sites-available/atlas-nomad.conf
# Modifier ServerName et les chemins si nécessaire
```

Activer le site :

```bash
sudo a2dissite 000-default.conf
sudo a2ensite atlas-nomad.conf
sudo systemctl reload apache2
```

---

## 7. Configuration WordPress

### 7.1 Créer wp-config.php

```bash
cp wp-config-sample-staging.php wp-config.php
nano wp-config.php
# Remplacer les valeurs de la base de données et les salts
```

### 7.2 Générer les salts

Depuis la VM :
```bash
curl -s https://api.wordpress.org/secret-key/1.1/salt/
```

Copier le résultat et le remplacer dans `wp-config.php`.

### 7.3 Installation via navigateur

1. Ouvrir `http://IP_VM/`
2. Suivre l'assistant WordPress
3. Titre du site : ATLAS NOMAD — Morocco Trip Finder (Staging)
4. Identifiants admin (les conserver ou utiliser un gestionnaire)

### 7.4 Configuration post-installation

1. Activer le thème **Morocco Trip Finder**
2. Activer l'extension **Morocco Trip Affiliate Core**
3. Aller dans Réglages → Permaliens → **Nom de l'article** → Enregistrer

---

## 8. Sécurité minimale

| Action | Détail |
|---|---|
| **wp-config.php** | Jamais commité, ajouté dans .gitignore |
| **SSH** | Utiliser clé privée uniquement, pas de mot de passe |
| **Pare-feu** | Ne pas exposer le port 3306 (MySQL) |
| **Édition de fichiers** | `DISALLOW_FILE_EDIT` activé dans wp-config |
| **Permissions** | `wp-config.php` en 640, wp-content en 755 |
| **Mises à jour** | WordPress et plugins : maintenir à jour |
| **Sauvegardes** | Script cron pour sauvegarder la base et les uploads |

---

## 9. Checklist de validation

- [ ] Page d'accueil accessible (`http://IP_VM/`)
- [ ] `wp-admin` accessible et fonctionnel
- [ ] Thème **Morocco Trip Finder** actif
- [ ] Extension **Morocco Trip Affiliate Core** active
- [ ] CPT visibles dans le menu admin (Destinations, Activities, Tours…)
- [ ] Permaliens configurés en `/article/`
- [ ] Aucune erreur PHP visible (frontend et admin)
- [ ] Les liens des CPT ne retournent pas 404
- [ ] Le fichier `wp-config.php` est absent du repo

---

## 10. Déploiement après chaque lot

```bash
cd /var/www/atlas-nomad
sudo git pull origin main
sudo chown -R www-data:www-data .
```

- Vérifier le frontend
- Vérifier `wp-admin`
- Vider le cache navigateur
- Tester un CPT existant

---

## 11. Prochaines étapes

1. Exécuter le script `scripts/gcloud-staging-server-setup.sh` sur la VM
2. Cloner le repo et copier `wp-config-sample-staging.php` → `wp-config.php`
3. Lancer l'installation WordPress via le navigateur
4. Exécuter le script `scripts/deploy-staging.sh` pour les mises à jour suivantes
5. Après validation, préparer LOT 3 (design final homepage)
