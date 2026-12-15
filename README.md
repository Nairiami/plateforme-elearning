# Plateforme web de e-learning

Projet du module **PFEL** – Master 2 IAA – Année universitaire 2026/2027
Réalisé par **Nairi Mohammed Elamine**

Application web qui centralise les cours, les échanges entre enseignants et étudiants, et le suivi des apprentissages.

## Fonctionnalités

| Espace | Fonctionnalités |
| --- | --- |
| Visiteur | Catalogue public avec recherche et filtre par catégorie, inscription, connexion |
| Étudiant | Inscription aux cours, lecture des chapitres et ressources (PDF, vidéo, lien), progression en %, quiz à correction automatique, dépôt de devoirs avec date limite, forum, page « Mes notes », notifications |
| Enseignant | Gestion des cours, chapitres et ressources, quiz QCM et résultats, devoirs et notation, annonces, suivi des étudiants, modération de son forum |
| Administrateur | Statistiques, gestion des utilisateurs et des rôles, désactivation de comptes, catégories, modération des cours et du forum |

## Technologies

- **Laravel 13** (PHP 8.5) – architecture MVC
- **MySQL** (XAMPP)
- **Blade + Tailwind CSS**
- **Laravel Breeze** (authentification)

## Installation

Prérequis : PHP 8.2 ou plus, Composer, Node.js, MySQL.

```bash
git clone <adresse-du-depot>
cd elearning
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Dans le fichier `.env`, configurer la base de données :

```
DB_CONNECTION=mysql
DB_DATABASE=elearning
DB_USERNAME=root
DB_PASSWORD=
APP_TIMEZONE=Europe/Paris
APP_LOCALE=fr
```

Créer la base `elearning` dans MySQL, puis :

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

L'application est accessible sur http://127.0.0.1:8000

## Comptes de démonstration

Mot de passe de tous les comptes : `password`

| Rôle | E-mail |
| --- | --- |
| Administrateur | admin@elearning.test |
| Enseignant | enseignant@elearning.test |
| Étudiant | etudiant@elearning.test |

## Organisation du code

| Dossier | Contenu |
| --- | --- |
| `app/Http/Controllers/Admin` | Utilisateurs, catégories, modération |
| `app/Http/Controllers/Teacher` | Cours, chapitres, ressources, quiz, devoirs, annonces |
| `app/Http/Controllers/Student` | Inscription, suivi des cours, quiz, rendus, notes |
| `app/Http/Middleware/RoleMiddleware.php` | Contrôle d'accès par rôle |
| `app/Models` | Modèles Eloquent et relations |
| `database/migrations` | Création des 17 tables |
| `database/seeders` | Données de démonstration |
| `resources/views` | Vues Blade |
| `routes/web.php` | Routes de l'application |
