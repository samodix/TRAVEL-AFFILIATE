# 08 — Workflow IA et règles de collaboration

## Morocco Trip Finder — OpenCode, DeepSeek et ChatGPT

---

### 1. Rôles des outils

#### OpenCode (DeepSeek)
- Rôle : exécution et implémentation
- Actions : écriture de code, commandes bash, fichiers, Git, déploiement
- Responsable de livrer les lots techniques
- Travaille dans l'environnement de développement local

#### ChatGPT (assistant conceptuel)
- Rôle : préparation, vérification, structure
- Actions : 
  - Préparation des prompts et spécifications avant exécution
  - Relecture et correction des fichiers de documentation
  - Planification de la structure de contenu
  - Optimisation des stratégies SEO et contenu
  - Vérification de la cohérence entre les lots

---

### 2. Règles de travail

#### Règle 1 : GitHub comme source de vérité unique

Le dépôt GitHub `TRAVEL-AFFILIATE` est la référence absolue pour tous les livrables. Tout travail non versionné est considéré comme perdu.

#### Règle 2 : Chaque lot sur une branche dédiée

```
lot-N-nom-du-lot
```

Exemples :
- lot-0-cahier-des-charges
- lot-1-installation-structure
- lot-5-liens-affilies
- lot-10-prelancement

#### Règle 3 : Workflow Git standard

```
1. git checkout -b lot-N-nom-du-lot
2. [travail sur le lot]
3. git status
4. git add .
5. git commit -m "LOT N - Description claire du travail"
6. git push origin lot-N-nom-du-lot
```

#### Règle 4 : Messages de commit conventionnels

Format : `LOT N - Message descriptif`

Exemples :
- `LOT 0 - Add project documentation and specifications`
- `LOT 1 - Install WordPress and configure child theme`
- `LOT 4 - Create destination pages for Marrakech and Fes`
- `LOT 5 - Configure Lasso affiliate links and cloaking`

#### Règle 5 : Un résumé à la fin de chaque lot

À la fin de chaque lot, fournir un bilan comprenant :
- Liste des fichiers créés ou modifiés
- Résumé du contenu
- Hash du commit (Git)
- Problèmes rencontrés (le cas échéant)
- Prochaine étape recommandée

#### Règle 6 : Commits propres

- Un commit ne doit contenir que les fichiers pertinents pour le lot en cours
- Vérifier `git status` avant chaque commit
- Ne pas inclure de fichiers de cache, logs, ou fichiers système
- Utiliser `.gitignore` pour exclure les fichiers non pertinents

---

### 3. Étapes typiques d'un lot

#### Étape 1 — Planification (ChatGPT)

- Analyser le cahier des charges
- Définir les fichiers à créer ou modifier
- Préparer la structure du code ou du contenu
- Lister les dépendances et prérequis

#### Étape 2 — Implémentation (OpenCode)

- Créer les fichiers
- Écrire le code ou le contenu
- Configurer les outils
- Tester le résultat

#### Étape 3 — Vérification (OpenCode + ChatGPT)

- Relire les fichiers créés
- Vérifier la cohérence avec la documentation
- Tester le fonctionnement (si applicable)
- Corriger les erreurs

#### Étape 4 — Livraison (OpenCode)

- `git status` pour vérifier les fichiers modifiés
- `git add .` pour staged les fichiers
- `git commit -m "LOT N - Message"` pour committer
- Fournir le bilan de fin de lot

---

### 4. Éviter les problèmes

#### Problèmes courants et solutions

| Problème | Solution |
|---|---|
| Conflit Git | Travailler sur une branche dédiée, communiquer avant merge |
| Fichier oublié | Vérifier `git status` avant chaque commit |
| Lot trop volumineux | Diviser en sous-lots si nécessaire |
| Dépendance non satisfaite | Vérifier les dépendances avant de commencer un lot |
| Contenu dupliqué | Vérifier les traductions et utiliser WPML correctement |
| Performance | Tester après chaque lot impactant la vitesse |

#### Checklist avant de commencer un lot

- [ ] La documentation du LOT 0 est lue et comprise
- [ ] La branche Git est créée et vérifiée
- [ ] Les dépendances avec les lots précédents sont vérifiées
- [ ] Le périmètre exact du lot est clair
- [ ] Les fichiers à modifier sont identifiés

#### Checklist après un lot

- [ ] Tous les fichiers créés sont versionnés (git status propre)
- [ ] Le commit a été effectué avec un message clair
- [ ] Un bilan a été fourni
- [ ] La branche est poussée sur GitHub
- [ ] Le lot précédent a été mergé si nécessaire

---

### 5. Exemple de cycle complet (LOT 0 appliqué)

```
1. [ChatGPT] Analyse du besoin et planification
   → 9 fichiers docs identifiés + README

2. [OpenCode] Création des fichiers
   → docs/00_PROJECT_BRIEF.md ... docs/08_AI_WORKFLOW.md
   → README.md réécrit

3. [ChatGPT] Relecture et vérification
   → Cohérence, orthographe, complétude

4. [OpenCode] Git
   → git add .
   → git commit -m "LOT 0 - Add project documentation and specifications"

5. [OpenCode] Bilan
   → Fichiers créés, hash commit, prochaine étape
```

---
