# Chocolatie 🍫

Un site e-commerce pour une marque de chocolat, développé avec Symfony 7.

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

- Catalogue de produits avec catégories
- Panier (basé sur la session)
- Inscription avec contrôle de majorité (18 ans minimum)
- Historique des commandes
- Panneau d'administration (EasyAdmin 5)