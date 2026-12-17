# 🏛️ CNI Concours — Plateforme de gestion des candidatures

**Application web de dépôt et de gestion des dossiers de candidature à un concours de recrutement (Ingénieur / Technicien) — Centre National de l'Informatique.**

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![Languages](https://img.shields.io/badge/Languages-FR%20%7C%20EN%20%7C%20AR-2ea44f)](#-multilingue)

---

## 🎬 Website Demo

Watch our video demonstration to discover the CNI platform's main features and user experience.

[▶️ Watch the CNI Project Demo](https://youtu.be/Q0NoNPPQ5ao)

---

## 📖 À propos

Ce projet a été réalisé lors de mon **stage de perfectionnement (2ᵉ année de licence en Développement des Systèmes d'Information)** au sein du **Centre National de l'Informatique (CNI)**.

Il digitalise le processus de candidature à un concours de recrutement : le candidat crée son compte, renseigne son dossier académique, obtient un **score calculé automatiquement** et télécharge son dossier en **PDF**.

De son côté, l'administrateur consulte les candidats par poste et spécialité et suit les statistiques des candidatures à travers un tableau de bord.

## ✨ Fonctionnalités

### 👤 Espace Candidat

- **Inscription sécurisée** : validation côté client (JavaScript) et côté serveur (PHP), contrôle d'âge minimum (25 ans) et captcha arithmétique.
- **Connexion** par CIN et mot de passe (mots de passe hachés avec `password_hash`).
- **Mot de passe oublié** : génération d'un nouveau mot de passe aléatoire envoyé par e-mail (PHPMailer / SMTP).
- **Dossier de candidature** : choix du poste (Ingénieur ou Technicien), de la spécialité, du diplôme, de la date d'obtention et des moyennes.
- **Calcul automatique du score** en temps réel.
- **Enregistrement et mise à jour** du dossier.
- **Export PDF** du dossier avec logo (Dompdf).

### 🛠️ Espace Administrateur

- Connexion dédiée avec gestion des rôles `candidat` / `admin` par session.
- **Liste des candidats filtrée** par poste puis par spécialité (chargement dynamique via `fetch`).
- **Liste de tous les comptes candidats**.
- **Tableau de bord statistique** : répartition Ingénieur / Technicien et par spécialité avec des barres de progression en pourcentage.

### 🌍 Multilingue

Interface disponible en **Français, Anglais et Arabe**, avec bascule instantanée entre les langues et prise en charge de l'affichage **RTL (Right-to-Left)** pour l'arabe.

## 🧮 Règles de calcul du score

| Poste | Spécialités | Formule |
|---|---|---|
| **Ingénieur** | Gestion développement · Sécurité réseaux | `(Moy1 + Moy2 + Moy3 + Moy Bac) / 4` |
| **Technicien** | Mécanique · Électrique | `(Moy1 + Moy2 + Moy Bac) / 3` |

## 🧱 Stack technique

| Couche | Technologies |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript (Vanilla JS) |
| Backend | PHP orienté objet (modèles / CRUD / contrôleurs), PDO |
| Base de données | MySQL 8 (InnoDB, clés étrangères en cascade) |
| Librairies | [Dompdf](https://github.com/dompdf/dompdf) (PDF), [PHPMailer](https://github.com/PHPMailer/PHPMailer) (e-mail) |
| Outils | XAMPP / WAMP, phpMyAdmin, Composer, Git |

## 🗂️ Architecture du projet

```text
CNI_project/
├── backend/
│   ├── config/
│   │   └── connexion.php
│   ├── model/
│   │   └── Entités et classes CRUD
│   └── controller/
│       ├── login.php
│       ├── candidat/
│       │   ├── add.php
│       │   └── find.php
│       ├── dossier/
│       │   └── Création et mise à jour du dossier
│       └── admin/
│           └── get_candidats.php
│
├── frontend/
│   ├── login.php
│   ├── create.php
│   ├── nmdp.php
│   ├── formc.php
│   ├── ingenieur.php
│   ├── technicien.php
│   ├── admin.php
│   ├── candidats_comptes.php
│   ├── stats_candidats.php
│   └── pdf_dossier.php
│
└── gestionconcour.sql
```

## 🗄️ Modèle de données

```text
admin (id, cin, email, mdp)
   └── 1:N ── concours
       (id, titre, date_deb, date_fin, description,
        admin_id, societe, ministere)

candidat (id, cin, nom, prenom, tel, email, mdp, ddn)
   └── 1:1 ── dossier_candidat
       (id, candidat_id, specialite, date_diplome,
        moy_1, moy_2, moy_3, moy_bac, score, diplome)
```

## 🚀 Installation

### Prérequis

- PHP ≥ 8.0
- MySQL ≥ 8
- Serveur local (XAMPP / WAMP)
- Composer

### Étapes d'installation

**1. Cloner le projet**

```bash
git clone https://github.com/safaonfire/CNI_project.git
cd CNI_project
```

**2. Installer les dépendances PHP**

```bash
composer install
```

**3. Installer Dompdf**

Télécharger la dernière release de [Dompdf](https://github.com/dompdf/dompdf/releases) avec ses dépendances et placer son contenu dans `libs/dompdf/`.

Le fichier suivant doit exister :

```text
libs/dompdf/autoload.inc.php
```

**4. Configurer la base de données**

- Ouvrir phpMyAdmin.
- Créer une base de données nommée `gestionconcour`.
- Importer le fichier `gestionconcour.sql`.

**5. Configurer la connexion**

Vérifier les identifiants de connexion dans :

```text
backend/config/connexion.php
```

Par défaut : utilisateur `root` et mot de passe vide (configuration XAMPP locale classique).

**6. Configurer l'envoi des e-mails (optionnel)**

Pour activer la fonctionnalité « Mot de passe oublié », renseigner les paramètres SMTP dans `frontend/nmdp.php`.

Utiliser un mot de passe d'application Gmail et ne jamais publier de véritables identifiants dans le dépôt.

**7. Lancer le projet**

- Démarrer Apache et MySQL.
- Ouvrir le navigateur.
- Accéder à :

```text
http://localhost/CNI_project/frontend/login.php
```

## 🔐 Sécurité mise en œuvre

- Mots de passe hachés avec `password_hash()` et vérifiés avec `password_verify()`.
- Requêtes préparées PDO pour limiter les risques d'injection SQL.
- Échappement des sorties avec `htmlspecialchars()` contre les attaques XSS.
- Politique de mot de passe forte (2 majuscules, 2 minuscules, 2 chiffres et 2 caractères spéciaux).
- Pages administrateur protégées par le rôle de session.
- Unicité du CIN et de l'adresse e-mail.

## 🛣️ Pistes d'amélioration

- Gestion complète des concours (la table `concours` existe déjà dans la base de données).
- Ajout de jetons CSRF sur les formulaires.
- Réinitialisation du mot de passe par lien sécurisé à durée limitée.
- Pagination et export Excel / CSV des candidats.
- Utilisation de variables d'environnement (`.env`) pour protéger les identifiants de connexion.

## 👩‍💻 Auteure

**Safa Balloumi**

Étudiante en Développement des Systèmes d'Information — ISET Radès.

[![GitHub](https://img.shields.io/badge/GitHub-safaonfire-181717?logo=github)](https://github.com/safaonfire)

## 📄 Licence

Projet réalisé dans le cadre d'un stage académique au Centre National de l'Informatique (CNI).

Tous droits réservés © CNI / Safa Balloumi.
