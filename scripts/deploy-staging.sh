#!/bin/bash
#
# Script de déploiement staging — ATLAS NOMAD
# Usage : sudo bash scripts/deploy-staging.sh [branche]
#
# Met à jour le code de l'application sur la VM depuis le dépôt Git.
# Préserve wp-config.php et le dossier uploads.
#

set -e

# ------------------------------------------------------------------
# Configuration
# ------------------------------------------------------------------
APP_DIR="/var/www/atlas-nomad"
BRANCH="${1:-main}"
TIMESTAMP=$(date "+%Y-%m-%d %H:%M:%S")

echo "================================================"
echo "  ATLAS NOMAD — Déploiement staging"
echo "  Date : $TIMESTAMP"
echo "  Branche : $BRANCH"
echo "================================================"
echo ""

# ------------------------------------------------------------------
# Vérifications préalables
# ------------------------------------------------------------------
if [ ! -d "$APP_DIR" ]; then
    echo "ERREUR : Le répertoire $APP_DIR n'existe pas."
    echo "Exécutez d'abord le clonage du dépôt."
    exit 1
fi

if [ ! -f "$APP_DIR/wp-config.php" ]; then
    echo "ERREUR : wp-config.php introuvable dans $APP_DIR."
    echo "Copiez wp-config-sample-staging.php vers wp-config.php et configurez-le."
    exit 1
fi

cd "$APP_DIR"

# Vérifier que c'est bien un dépôt Git
if [ ! -d ".git" ]; then
    echo "ERREUR : $APP_DIR n'est pas un dépôt Git."
    exit 1
fi

# ------------------------------------------------------------------
# Sauvegarde de wp-config.php (pour éviter l'écrasement)
# ------------------------------------------------------------------
echo "[1/4] Sauvegarde de wp-config.php..."
cp wp-config.php /tmp/wp-config-staging-backup.php
echo "  → Sauvegarde dans /tmp/wp-config-staging-backup.php"

# ------------------------------------------------------------------
# Mise à jour Git
# ------------------------------------------------------------------
echo "[2/4] Récupération des dernières modifications (git pull)..."
git fetch origin
git checkout "$BRANCH"
git pull origin "$BRANCH"
echo "  → Dernier commit : $(git log --oneline -1)"

# ------------------------------------------------------------------
# Restauration de wp-config.php
# ------------------------------------------------------------------
echo "[3/4] Restauration de wp-config.php..."
if [ -f /tmp/wp-config-staging-backup.php ]; then
    cp /tmp/wp-config-staging-backup.php wp-config.php
    rm /tmp/wp-config-staging-backup.php
    echo "  → wp-config.php restauré"
else
    echo "  ⚠️  Aucune sauvegarde trouvée, wp-config.php peut être manquant."
fi

# ------------------------------------------------------------------
# Permissions
# ------------------------------------------------------------------
echo "[4/4] Application des permissions..."
chown -R www-data:www-data "$APP_DIR"
chmod 640 wp-config.php

# S'assurer que uploads reste accessible
if [ -d wp-content/uploads ]; then
    chmod 755 wp-content/uploads
    echo "  → uploads/ accessible"
fi

# ------------------------------------------------------------------
# Résumé
# ------------------------------------------------------------------
echo ""
echo "================================================"
echo "  DÉPLOIEMENT TERMINÉ"
echo "================================================"
echo ""
echo "  Répertoire : $APP_DIR"
echo "  Branche    : $BRANCH"
echo "  Date       : $TIMESTAMP"
echo ""
echo "  Vérifications recommandées :"
echo "  - Page d'accueil : http://$(hostname -I | awk '{print $1}')/"
echo "  - wp-admin       : http://$(hostname -I | awk '{print $1}')/wp-admin/"
echo "  - Permaliens     : créer et visiter un article de CPT"
echo ""
echo "================================================"
