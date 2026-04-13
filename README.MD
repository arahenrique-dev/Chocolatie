# Chocolatie 🍫

Un site e-commerce pour une marque de chocolat, développé avec Symfony.

## Prérequis

- PHP 8.2+
- Composer
- Symfony CLI
- MySQL

## Installation

### 1. Cloner le dépôt

git clone https://github.com/yourusername/chocolatie.git
cd chocolatie

### 2. Installer les dépendances

composer install

### 3. Configurer l'environnement

Copier le fichier d'environnement et renseigner vos identifiants :

cp .env .env.local

Modifier `.env.local` avec vos valeurs :

APP_SECRET=votreclesecrete
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/chocolatie?serverVersion=8.0"

### 4. Créer la base de données

php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

### 5. Charger les données de démonstration

php bin/console doctrine:fixtures:load

### 6. Lancer le serveur

symfony server:start

Puis visiter http://localhost:8000

## Fonctionnalités
OK/ NOK/ Légers bugs/ Syntaxe en place mais non fonctionnelle

- Login (connexion) : OK
- Logout (déconnexion) : OK
- Inscription avec un controle de majorité sur la date de naissance : OK
- Mise à jour du profil du client connecté : OK
- Gestion des utilisateurs : OK

- Parcours par catégorie : OK
- Parcours des articles : OK
- Mise au panier : OK
- Ajustement des quantités au panier avec le prix total : OK
- Message de commande faite : OK
- Ajout d'un nouveau type d'article proposé  : OK
- Ajout d'une nouvelle catégorie : OK
- Gestion du stock : Syntaxe en place mais non fonctionnelle

