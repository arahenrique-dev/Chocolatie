# Cocolatie 🍫

An e-commerce website for a chocolate brand built with Symfony 7.

## Requirements

- PHP 8.2+
- Composer
- Symfony CLI
- MySQL

## Installation

### 1. Clone the repository

git clone https://github.com/arahenrique-dev/Chocolatie.git
cd chocolatie

### 2. Install dependencies

composer install

### 3. Configure environment

Copy the example env file and fill in your credentials:

cp .env .env.local

Edit `.env.local` and set your values:

APP_SECRET=yoursecretkey
DATABASE_URL="mysql://user:password@127.0.0.1:3306/chocolatie?serverVersion=8.0"

### 4. Create the database

php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

### 5. Load sample data

php bin/console doctrine:fixtures:load

### 6. Start the server

symfony server:start

Then visit http://localhost:8000

## Default accounts

After loading fixtures:

| Role  | Email                    | Password  |
|-------|--------------------------|-----------|
| Admin | admin@chocolatie.com      | admin123  |
| User  | user@cocolatie.com       | user123   |

## Features

- Product catalogue with categories
- Shopping cart (session-based)
- User registration with age verification (18+)
- Order history
- Admin panel (EasyAdmin 5)