#!/bin/bash
#
# Script d'installation serveur pour VM Google Cloud (Ubuntu 24.04)
# Usage : sudo bash scripts/gcloud-staging-server-setup.sh
#
# Ce script prépare une VM Ubuntu pour héberger ATLAS NOMAD.
# Il installe Apache, MariaDB, PHP et les extensions WordPress.
#
# Attention :
# - Ne pas exécuter sur une machine de production
# - Ne pas utiliser sans avoir vérifié les variables
# - Les mots de passe sont à remplacer manuellement après exécution
#

set -e

echo "================================================"
echo "  ATLAS NOMAD — Installation serveur staging"
echo "  Google Cloud Compute Engine / Ubuntu 24.04"
echo "================================================"
echo ""

# Vérifier que le script est exécuté en root
if [ "$(id -u)" -ne 0 ]; then
    echo "ERREUR : Ce script doit être exécuté en root (sudo)."
    exit 1
fi

# ------------------------------------------------------------------
# Étape 1 : Mise à jour du système
# ------------------------------------------------------------------
echo "[1/6] Mise à jour du système..."
apt update && apt upgrade -y

# ------------------------------------------------------------------
# Étape 2 : Installation Apache
# ------------------------------------------------------------------
echo "[2/6] Installation d'Apache..."
apt install apache2 -y
a2enmod rewrite
systemctl enable apache2
systemctl restart apache2
echo "  Apache OK — mod_rewrite activé"

# ------------------------------------------------------------------
# Étape 3 : Installation MariaDB
# ------------------------------------------------------------------
echo "[3/6] Installation de MariaDB..."
apt install mariadb-server -y
systemctl enable mariadb
systemctl start mariadb

# Note : mysql_secure_installation est interactif.
# Exécuter manuellement : sudo mysql_secure_installation
echo ""
echo "  ⚠️  Exécuter manuellement : sudo mysql_secure_installation"
echo ""

# ------------------------------------------------------------------
# Étape 4 : Installation PHP et extensions
# ------------------------------------------------------------------
echo "[4/6] Installation de PHP 8.x et extensions WordPress..."
apt install php php-mysql php-curl php-gd php-mbstring php-xml php-zip php-intl -y

# Imagick est optionnel, installation silencieuse en cas d'échec
apt install php-imagick -y 2>/dev/null || echo "  (php-imagick non disponible, ignoré)"

echo "  PHP OK — version : $(php -v | head -1)"

# ------------------------------------------------------------------
# Étape 5 : Création du répertoire d'hébergement
# ------------------------------------------------------------------
echo "[5/6] Création du répertoire /var/www/atlas-nomad..."
mkdir -p /var/www/atlas-nomad

# ------------------------------------------------------------------
# Étape 6 : Résumé et étapes manuelles
# ------------------------------------------------------------------
echo "[6/6] Résumé des étapes restantes"
echo ""
echo "================================================"
echo "  INSTALLATION SERVEUR TERMINÉE"
echo "================================================"
echo ""
echo "Étapes manuelles à réaliser :"
echo ""
echo "  1. Sécuriser MariaDB :"
echo "     sudo mysql_secure_installation"
echo ""
echo "  2. Créer la base de données :"
echo "     sudo mysql -u root -e \"CREATE DATABASE travel_affiliate"
echo "       CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\""
echo "     sudo mysql -u root -e \"CREATE USER 'travel_affiliate_user'@'localhost'"
echo "       IDENTIFIED BY 'change_me';\""
echo "     sudo mysql -u root -e \"GRANT ALL PRIVILEGES ON travel_affiliate.*"
echo "       TO 'travel_affiliate_user'@'localhost';\""
echo "     sudo mysql -u root -e \"FLUSH PRIVILEGES;\""
echo ""
echo "  3. Cloner le dépôt :"
echo "     cd /var/www"
echo "     sudo git clone https://github.com/user/travel-affiliate.git atlas-nomad"
echo ""
echo "  4. Configurer Apache :"
echo "     sudo cp /var/www/atlas-nomad/server/apache/atlas-nomad-staging.conf.example"
echo "       /etc/apache2/sites-available/atlas-nomad.conf"
echo "     sudo nano /etc/apache2/sites-available/atlas-nomad.conf"
echo "     sudo a2dissite 000-default.conf"
echo "     sudo a2ensite atlas-nomad.conf"
echo "     sudo systemctl reload apache2"
echo ""
echo "  5. Configurer WordPress :"
echo "     cd /var/www/atlas-nomad"
echo "     cp wp-config-sample-staging.php wp-config.php"
echo "     nano wp-config.php  # modifier DB_USER, DB_PASSWORD, salts"
echo ""
echo "  6. Définir les permissions :"
echo "     sudo chown -R www-data:www-data /var/www/atlas-nomad"
echo "     sudo chmod 640 /var/www/atlas-nomad/wp-config.php"
echo ""
echo "  7. Lancer l'installation WordPress via le navigateur"
echo "     http://IP_DE_LA_VM/"
echo ""
echo "================================================"
