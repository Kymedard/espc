#!/bin/bash

# Script de mise à jour progressive pour ESPC
echo "Début de la mise à jour progressive du projet ESPC..."

# Étape 1: Mise à jour des dépendances Composer compatibles
echo "Étape 1: Mise à jour des dépendances Composer..."
composer require --no-update guzzlehttp/guzzle:^7.8
composer require --no-update laravel/tinker:^2.8
composer require --no-update spatie/laravel-sitemap:^6.4

# Étape 2: Mise à jour des dépendances de développement
echo "Étape 2: Mise à jour des dépendances de développement..."
composer require --dev --no-update fakerphp/faker:^1.23
composer require --dev --no-update mockery/mockery:^1.6
composer require --dev --no-update nunomaduro/collision:^6.4
composer require --dev --no-update phpunit/phpunit:^9.6
composer require --dev --no-update spatie/laravel-ignition:^1.6

# Étape 3: Exécution de la mise à jour
echo "Étape 3: Exécution de composer update..."
composer update --no-interaction

# Étape 4: Installation des dépendances Node.js
echo "Étape 4: Mise à jour des dépendances Node.js..."
npm install

# Étape 5: Build des assets
echo "Étape 5: Build des assets..."
npm run build

# Étape 6: Clear cache Laravel
echo "Étape 6: Nettoyage du cache..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "Mise à jour terminée !"
