# InfinityFree Deployment Guide

Domain: `https://mylibrarysystem.infinityfreeapp.com`

## 1. Create MySQL Database

In InfinityFree dashboard:

1. Open `MySQL Databases`.
2. Create a database.
3. Copy these values:
   - MySQL Host Name
   - MySQL Database Name
   - MySQL Username
   - MySQL Password

## 2. Import Database

1. Open `phpMyAdmin` from the same MySQL database screen.
2. Select your database.
3. Open `Import`.
4. Upload this file:
   `database/infinityfree_import.sql`
5. Click `Go`.

## 3. Update .env

1. Copy `.env.infinityfree.example`.
2. Rename the copy to `.env`.
3. Replace:
   - `YOUR_INFINITYFREE_DB_HOST`
   - `YOUR_INFINITYFREE_DB_NAME`
   - `YOUR_INFINITYFREE_DB_USERNAME`
   - `YOUR_INFINITYFREE_DB_PASSWORD`

## 4. Upload Files

Upload the full Laravel project to InfinityFree `htdocs`.

Important files/folders to upload:

- `.htaccess`
- `.env`
- `app`
- `bootstrap`
- `config`
- `database`
- `public`
- `resources`
- `routes`
- `storage`
- `vendor`
- `artisan`
- `composer.json`
- `composer.lock`

Do not skip `vendor`; InfinityFree free hosting does not provide Composer/SSH.

## 5. Open Website

Open:

`https://mylibrarysystem.infinityfreeapp.com`

If it does not open immediately, wait because new InfinityFree domains can take time to become available.

## Logins

- Admin: `admin@library.test` / `password`
- Librarian: `librarian@library.test` / `password`
- Member: `member@library.test` / `password`
