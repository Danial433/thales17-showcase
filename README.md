# SAE_Thales17

Projet SAE - Galerie sécurisée de photos avec gestion des utilisateurs, capture webcam et système d’authentification avancé.

---

# 📌 Description

SAE_Thales17 est une application web développée en PHP/MySQL permettant :

- la capture de photos via webcam
- la gestion d’une galerie de photos
- la gestion sécurisée des utilisateurs
- l’authentification avec rôles
- la première connexion avec code d’activation
- la réinitialisation sécurisée des mots de passe
- la journalisation des événements
- l’intégration future avec une caméra Raspberry Pi

Le projet a été réalisé dans le cadre d’une SAE Réseaux & Télécommunications.

---

# 🚀 Fonctionnalités principales

## 🔐 Authentification

- Connexion sécurisée
- Mot de passe hashé avec `password_hash`
- Vérification avec `password_verify`
- Blocage automatique après plusieurs tentatives échouées
- Déblocage par administrateur
- Première connexion obligatoire
- Code d’activation pour créer son mot de passe
- Changement de mot de passe par l’utilisateur connecté
- Réinitialisation administrateur avec nouveau code d’activation

---

## 🔑 Première connexion sécurisée

Lorsqu’un administrateur crée un utilisateur, il ne définit pas son mot de passe.

Le système génère un code d’activation. L’utilisateur doit ensuite utiliser ce code pour créer son propre mot de passe.

```text
Admin crée un utilisateur
↓
Le système génère un code d’activation
↓
L’utilisateur reçoit ce code
↓
L’utilisateur va sur Première connexion
↓
Il entre son identifiant + code d’activation
↓
Il crée son mot de passe
↓
Le compte devient actif
```

Cette méthode évite qu’un administrateur connaisse le mot de passe d’un utilisateur et empêche une personne externe d’activer un compte seulement avec le nom d’utilisateur.

---

## 🔁 Réinitialisation du mot de passe

En cas d’oubli du mot de passe :

```text
Administrateur clique sur Réinitialiser
↓
Le mot de passe est supprimé
↓
Un nouveau code d’activation est généré
↓
L’utilisateur utilise Première connexion
↓
L’utilisateur crée un nouveau mot de passe
```

---

## 👤 Gestion des utilisateurs

### Rôles disponibles

- `super_admin`
- `admin`
- `operator`

### Fonctions administrateur

- Créer un utilisateur
- Supprimer un utilisateur
- Débloquer un utilisateur
- Réinitialiser un mot de passe
- Générer un nouveau code d’activation
- Voir les journaux d’événements

### Statuts utilisateurs

- `Actif`
- `Bloqué`
- `En attente d’activation`

Le compte `super_admin` est protégé contre certaines actions sensibles.

---

## 📷 Capture photo

L’utilisateur connecté peut prendre une photo depuis la page `dashboard.php`.

La capture utilise la webcam du navigateur pour les tests actuels, puis la photo est envoyée vers PHP et sauvegardée automatiquement dans :

```text
uploads/YYYY-MM-DD/
```

Chaque prise de photo est aussi enregistrée dans le journal des événements.

---

## 🖼️ Galerie

Fonctionnalités :

- Classement des photos par date
- Affichage dynamique :
  - mode grille
  - mode liste automatique si beaucoup d’images
- Zoom image
- Téléchargement
- Renommage
- Suppression par glisser-déposer dans une corbeille
- Bouton retour vers la galerie

---

## 📜 Journalisation

Les actions importantes sont enregistrées :

- connexion réussie
- mot de passe incorrect
- blocage de compte
- création utilisateur
- suppression utilisateur
- changement de mot de passe
- réinitialisation de mot de passe
- première connexion
- prise de photo
- suppression photo
- renommage photo

Le journal peut être filtré par :

- utilisateur
- action
- date

---

# 🛠️ Technologies utilisées

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Git / GitHub
- XAMPP uniquement pour les tests locaux
- Raspberry Pi prévu pour le déploiement final

---

# 📂 Structure du projet

```text
SAE_Thales17/
│
├── database/
│   ├── connexion.php
│   └── init_db.php
│
├── uploads/
│   └── YYYY-MM-DD/
│
├── site_web/
│   │
│   ├── homepage/
│   │   ├── admin/
│   │   │   ├── create_user.php
│   │   │   ├── create_user_process.php
│   │   │   ├── event-log.php
│   │   │   └── reset_password.php
│   │   │
│   │   ├── dashboard.php
│   │   ├── user-gallery.php
│   │   ├── view-image.php
│   │   ├── upload_process.php
│   │   └── change_password.php
│   │
│   ├── Login/
│   │   ├── login_fixed.php
│   │   ├── first_login.php
│   │   └── first_login_process.php
│   │
│   └── Outils/
│       ├── navbar.php
│       ├── style2.css
│       └── image/
│
├── index.php
├── login.php
└── README.md
```
## ⚙️ Configuration administrateur

Une page de configuration permet aux administrateurs de modifier certains paramètres sans changer le code source.

Paramètres disponibles :

- nombre maximum de tentatives de connexion
- longueur minimale du mot de passe
- règles de mot de passe
- résolution caméra
- délai avant capture
- nombre d’images ignorées avant capture

Ces valeurs sont stockées dans la table `config`.
---

# ⚙️ Installation locale pour les tests

> XAMPP est utilisé uniquement pour tester le site en local pendant le développement.  
> Le projet est prévu pour être déployé ensuite sur un Raspberry Pi avec un serveur web Apache et une base MySQL/MariaDB.

## 1. Cloner le projet

```bash
git clone https://github.com/VOTRE-USERNAME/SAE_Thales17.git
```

---

## 2. Placer le projet dans le dossier serveur local

Avec XAMPP, copier le dossier dans :

```text
xampp/htdocs/
```

---

## 3. Lancer le serveur local

Avec XAMPP, activer :

```text
Apache
MySQL
```

---

## 4. Configurer la connexion MySQL

Modifier :

```text
database/connexion.php
```

Exemple avec XAMPP :

```php
$host = 'localhost';
$dbname = 'thales17';
$username = 'root';
$password = '';
```

Sur Raspberry Pi, les identifiants MySQL/MariaDB devront être adaptés selon la configuration du serveur.

---

## 5. Initialiser la base de données

Le fichier `database/init_db.php` crée automatiquement les tables nécessaires.

La table `users` contient notamment :

```text
id_util
nom_util
motdp
ROLE
is_blocked
failed_attempts
must_set_password
activation_code
creer_a
```

La table `logs` permet d’enregistrer les événements importants du site.

---

# 🔑 Compte super administrateur

Un compte `super_admin` peut être créé automatiquement par `init_db.php`.

Exemple :

```text
Nom utilisateur : superadmin
Mot de passe : Admin123!
```

Il est recommandé de changer ce mot de passe après la première connexion.

---

# 🌐 Pages principales

| Page | Rôle |
|---|---|
| `index.php` | Page publique / invité |
| `login.php` | Page de connexion |
| `site_web/Login/first_login.php` | Première connexion |
| `site_web/homepage/dashboard.php` | Accueil utilisateur connecté / capture webcam |
| `site_web/homepage/user-gallery.php` | Galerie |
| `site_web/homepage/view-image.php` | Affichage des photos |
| `site_web/homepage/change_password.php` | Changement de mot de passe |
| `site_web/homepage/admin/create_user.php` | Gestion utilisateurs |
| `site_web/homepage/admin/event-log.php` | Journal des événements |

---

# 🔒 Sécurité implémentée

- Mots de passe hashés
- Requêtes préparées PDO
- Protection par sessions
- Contrôle des rôles
- Blocage après échecs de connexion
- Code d’activation pour la première connexion
- Code d’activation pour la réinitialisation
- Validation des mots de passe
- Protection du compte `super_admin`
- Échappement HTML avec `htmlspecialchars`
- Encodage des paramètres URL avec `urlencode`

---

# 📷 Intégration Raspberry Pi

Le projet est prévu pour fonctionner sur un Raspberry Pi.

Le Raspberry Pi servira à :

- héberger le site web
- gérer la caméra
- capturer automatiquement les photos
- stocker les images par date
- rendre la galerie accessible depuis le réseau local
- journaliser les prises de vue

Pendant le développement, XAMPP est utilisé uniquement pour simuler l’environnement serveur sur un ordinateur.

---

# 👨‍💻 Auteurs

Projet réalisé par :

- Nur Qistina BINTI MOHD RODZI
- Muhammad Danial A'qil BIN MOHD FITRI AZIZ
- Muhammad Anas BIN JASNI
- Muhammad Hafiz BIN ARIEF RAHMAN HAKIM
