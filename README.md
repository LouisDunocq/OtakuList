# OtakuList

## Présentation du projet

**OtakuList** est une application web développée dans le cadre de notre deuxième année de **BUT Informatique**.

L'objectif du projet est de permettre aux utilisateurs de gérer et de consulter une liste d'œuvres d'animation japonaise (animes) à travers une interface web.

L'application dispose d'un système de comptes utilisateurs avec une gestion des droits et des permissions selon le rôle attribué à chaque compte. Deux types de rôles sont disponibles : `contributeur` et `administrateur`.

Le projet fonctionne exclusivement en local. Il est donc nécessaire de récupérer le dépôt Git et de procéder à l'installation et à la configuration de l'environnement pour pouvoir utiliser l'application.

## Fonctionnalités

### Gestion des utilisateurs

- Création et gestion de comptes utilisateurs.
- Connexion et déconnexion.
- Gestion des droits selon le rôle du compte.
- Distinction entre les contributeurs et les administrateurs.

### Gestion des animes

Chaque anime possède plusieurs informations permettant de le décrire :

- **Nom :** titre de l'anime.
- **Statut :** en cours ou terminé.
- **Genre :** catégorie de l'œuvre.
- **Nombre d'épisodes :** nombre total d'épisodes.
- **Studio :** studio d'animation responsable de l'œuvre.
- **Note moyenne :** évaluation moyenne de l'anime.
- **Description :** présentation de l'œuvre.

L'application propose également différentes fonctionnalités :

- Consultation de la liste des animes.
- Affichage des informations détaillées de chaque œuvre.
- Recherche et filtrage des animes par titre.
- Modification des informations d'un anime.
- Suppression d'un anime.

### Gestion des rôles

L'application distingue deux types de comptes :

**Contributeur (`contributeur`)**

- Accès à la liste des œuvres.
- Consultation des informations des animes.
- Utilisation des fonctionnalités autorisées pour son rôle.

**Administrateur (`administrateur`)**

- Accès aux fonctionnalités classiques.
- Gestion des œuvres de la plateforme.
- Accès aux fonctionnalités d'administration non disponibles pour les contributeurs classiques.

Les permissions permettent ainsi de limiter certaines actions en fonction du rôle du compte connecté.

## Aperçu de l'application

### Liste des œuvres

L'interface principale permet de visualiser les différents animes sous forme de cartes présentant leurs informations principales.

![Capture d'écran de la liste des œuvres](CaptureEcranAccueil.png)

*Capture d'écran de la page principale d'OtakuList.*

## Technologies utilisées

Les technologies utilisées pour le développement du projet sont les suivantes :

| Technologie | Utilisation |
|---|---|
| PHP 8.5.12 | Langage de programmation principal |
| Laravel | Framework de développement web |
| CSS | Mise en forme et design de l'interface |
| Vite | Gestion et compilation des ressources frontend |
| SQLite | Gestion de la base de données |
| Git | Gestion des versions du projet |
| GitHub | Hébergement du dépôt et travail collaboratif |

## Installation et lancement

L'application fonctionnant uniquement en local, chaque utilisateur doit installer les dépendances et configurer son environnement avant de pouvoir la lancer.

### Prérequis

Avant de commencer, il est nécessaire de disposer des outils suivants :

- PHP 8.5.12
- Composer
- Git
- SQLite
- Node.js et npm

### 1. Récupération du projet

Cloner le dépôt Git :

```bash
git clone https://github.com/LouisDunocq/OtakuList
```

Se déplacer dans le dossier du projet :

```bash
cd OtakuList
```

### 2. Installation des dépendances PHP

Installer les dépendances du projet avec Composer :

```bash
composer install
```

### 3. Configuration de l'environnement

Créer le fichier `.env` à partir du fichier d'exemple :

```bash
cp .env.example .env
```

Générer la clé de l'application Laravel :

```bash
php artisan key:generate
```

### 4. Configuration de la base de données

Le projet utilise SQLite comme système de gestion de base de données.

Créer le fichier de base de données s'il n'existe pas déjà :

```bash
touch database/database.sqlite
```

Vérifier ensuite que la configuration du fichier `.env` correspond à SQLite :

```env
DB_CONNECTION=sqlite
```

### 5. Installation des dépendances frontend

Le projet utilise Vite pour gérer les ressources frontend.

Installer les dépendances JavaScript avec npm :

```bash
npm install
```

Compiler les ressources frontend :

```bash
npm run build
```

### 6. Initialisation de la base de données

Pour initialiser la base de données et créer les différentes tables nécessaires au fonctionnement de l'application, exécuter les migrations Laravel :

```bash
php artisan migrate
```

### 7. Remplissage de la base de données

Le projet dispose de seeders permettant de préremplir la base de données avec des données de test, notamment des comptes utilisateurs.

Pour exécuter les seeders :

```bash
php artisan db:seed
```

Cette commande permet notamment de créer les comptes de démonstration présentés dans la section suivante.

### 8. Lancement de l'application

Démarrer le serveur de développement Laravel :

```bash
php artisan serve
```

Lancer Vite en mode développement dans un second terminal :

```bash
npm run dev
```

L'application est alors accessible depuis un navigateur à l'adresse suivante :

```text
http://127.0.0.1:8000
```

## Comptes de démonstration

Des comptes de test sont disponibles afin de pouvoir essayer les différentes fonctionnalités de l'application et tester les permissions associées à chaque rôle.

| Rôle | Nom | Adresse e-mail | Mot de passe |
|---|---|---|---|
| Contributeur | Contributeur | contributeur@otakulist.fr | password |
| Administrateur | Administrateur | admin@otakulist.fr | password |

Ces comptes sont créés automatiquement lors de l'exécution des seeders.

**Remarque :** ces identifiants sont uniquement destinés à une utilisation locale dans le cadre de la démonstration du projet.

## Organisation du projet

Le projet suit l'organisation classique d'une application Laravel.

| Dossier | Description |
|---|---|
| `app/` | Contient la logique principale de l'application |
| `database/` | Contient les migrations, les seeders et la base de données SQLite |
| `public/` | Contient les fichiers accessibles publiquement |
| `resources/` | Contient notamment les vues et les fichiers CSS/JavaScript |
| `routes/` | Contient les routes de l'application |
| `storage/` | Contient les fichiers générés par l'application |
| `tests/` | Contient les tests du projet |

## Équipe de développement

Ce projet a été réalisé en groupe de quatre étudiants dans le cadre de notre deuxième année de BUT Informatique.

| Nom des membres | Linkedin |
|---|---|
| DELEAU Tom | https://www.linkedin.com/in/tom-deleau-lens/ |
| DUNOCQ Louis | https://www.linkedin.com/in/louis-dunocq/|
| HALIPRE Hugo| https://www.linkedin.com/in/hugo-halipr%C3%A9/ |
| NYS Eva | https://www.linkedin.com/in/eva-nys-lens/ |

**Professeur encadrant :** Ce projet a été réalisé sous l'encadrement de M.HEMERY. (https://www.linkedin.com/in/fred-hemery-805a8a2a/)

## Contexte pédagogique

Ce projet a été réalisé dans le cadre d'un travail pratique de deuxième année de BUT Informatique.

Il nous a permis de mettre en pratique nos connaissances en développement web, en travaillant notamment sur la conception d'une application avec Laravel, la gestion d'une base de données, l'authentification des utilisateurs ainsi que la gestion des droits et des permissions.

Le développement a été effectué en équipe de quatre étudiants, avec l'utilisation de Git pour la gestion du code source et le travail collaboratif.

---

*Projet universitaire – BUT Informatique – Deuxième année.*


---

| Membre du groupe | Tâches réalisées | Tickets réalisés | Jalon   |
|:-----------------| :--- | :---: |:--------|
| Hugo Halipre     | *Profil* | #15 | Jalon 2 |
| Louis Dunocq           | *Messages d'erreurs* | #14 | Jalon 2 |
| Louis Dunocq          | *Connection* | #13 | Jalon 2 |
| Eva Nys          | *Inscription* | #12 | Jalon 2 |
| Hugo Halipre     | *Routes entre les pages webs* | #11 | Jalon 2 |
| Tom Deleau       | *Filtre et cookie* | #10 | Jalon 2 |
| Tom Deleau       | *Liste des œuvres* | #9 | Jalon 1 |
| Eva Nys          | *Page présentation* | #8 | Jalon 1 |
| Louis Dunocq     | *Page contact* | #7 | Jalon 1 |
| Eva Nys          | *Page 404* | #6 | Jalon 1 |
| Tom Deleau       | *Stockage anime + api* | #5 | Jalon 1 |
| Tom Deleau       | *Base de donnée* | #4 | Jalon 1 |
| Hugo Halipre     | *Page d'accueil* | #3 | Jalon 1 |
| Hugo Halipre     | *Footer* | #2 | Jalon 1 |
| Tom Deleau       | *Création Header* | #1 | Jalon 1 |

