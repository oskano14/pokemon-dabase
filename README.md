# POKEBIBLIO — Lancement rapide

Guide simple pour démarrer l’API Symfony (MySQL) et le frontend Next.js, puis tester un appel à l’API interne (basée sur PokeAPI).

## 📦 Prérequis

PHP ≥ 8.1 + Composer

Extension PHP pdo_mysql activée

macOS/Linux : php -m | grep pdo_mysql

Windows (PowerShell) : php -m | findstr pdo_mysql

Node.js ≥ 20 + npm

MySQL ≥ 8.0 en local (port par défaut 3306)

MAMP (macOS) : MySQL écoute souvent sur 8889 (user: root, pass: root)

WAMP/XAMPP (Windows) : par défaut 3306

(Optionnel) Symfony CLI

## 🗂️ Structure rapide

    POKEBIBLIO/        # API Symfony 7.3 (Doctrine, CORS, PokePHP)
      ├─ src/Controller/PokemonController.php  # /pokemon/search, /pokemons/load-more
      ├─ migrations/...
      └─ public/index.php

    front/             # Next.js 15 + React 19 + Tailwind v4
      ├─ app/
      │  └─ reactbasics/Listeppokemon.jsx, Search.jsx
      └─ package.json

## 🚀 Démarrage

 Cloner le dépôt

    git clone https://github.com/oskano14/pokemon-dabase.git
    cd pokemon-dabase

 Backend (Symfony) — dossier POKEBIBLIO/
   
    cd POKEBIBLIO
    composer install

## (si besoin) installe Guzzle si non présent dans composer.json
composer require guzzlehttp/guzzle

Configurer l’environnement MySQL

Crée POKEBIBLIO/.env.local avec une URL adaptée à ton installation :

MySQL local (port 3306) :

    DATABASE_URL="mysql://app:!ChangeMe!@127.0.0.1:3306/app?serverVersion=8.0&charset=utf8mb4"


MAMP (macOS, port 8889, root/root) :

    DATABASE_URL="mysql://root:root@127.0.0.1:8889/app?serverVersion=8.0&charset=utf8mb4"


Remplace user, password, host:port, database et serverVersion selon ta config (ex. 8.4).

## Initialiser la base + migrations
    php bin/console doctrine:database:create
    php bin/console doctrine:migrations:migrate -n

Démarrer l’API (choisis 1 méthode)

### Symfony CLI

    symfony server:start --port=8080

### ou PHP natif

    php -S 127.0.0.1:8080 -t public

## Frontend (Next.js) — dossier front/

Dans un nouveau terminal (à la racine du repo) :

    cd front
    npm install
    npm run dev


Frontend : http://localhost:3000

API : http://127.0.0.1:8080

## ❗Dépannage express


Connexion DB échoue : vérifie DATABASE_URL (user/pass/port/base/serverVersion).

Port 8080 occupé : lance l’API sur un autre port (ex. --port=8081) et ajuste l’URL côté front
