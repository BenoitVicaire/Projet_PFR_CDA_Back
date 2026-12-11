# Installation du back (API Laravel)

API REST du projet PFR CDA (gestionnaire de budget personnel). Elle remplace Firebase côté front.

## Prérequis

| Outil | Version | Vérification |
|-------|---------|--------------|
| PHP | 8.3 ou plus (extensions `pdo_mysql`, `mbstring`, `openssl`) | `php -v` puis `php -m` |
| Composer | 2.x | `composer -V` |
| MySQL | 5.7 ou plus, fourni par MAMP | MAMP démarré (serveur MySQL actif) |
| pnpm | Seulement pour Vite, facultatif pour une API | `pnpm -v` |

## 1. Récupérer le projet

```powershell
git clone <https://github.com/BenoitVicaire/Projet_PFR_CDA_Back.git> Projet_PFR_CDA_Back
cd Projet_PFR_CDA_Back
```

## 2. Installer les dépendances

```powershell
composer install
pnpm install
```

## 3. Créer la base de données

Dans phpMyAdmin (ou en ligne de commande), créer une base vide :

```sql
CREATE DATABASE budget_perso CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 4. Configurer l'environnement

Copier le modèle puis le remplir :

```powershell
Copy-Item .env.example .env
```

Dans `.env`, renseigner la base MAMP (Windows : port 3306) :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=budget_perso
DB_USERNAME=root
DB_PASSWORD=<mot de passe MAMP>
```

> `DB_CONNECTION` doit valoir `mysql`. Avec `sqlite` (valeur par défaut), Laravel ignore les autres lignes `DB_*`.
> Le fichier `.env` n'est jamais commité.

## 5. Générer la clé de l'application

```powershell
php artisan key:generate
```

Cela remplit `APP_KEY`, la clé qui chiffre et signe les sessions et les cookies. Chaque environnement a la sienne.

## 6. Vérifier la connexion à la base

```powershell
php artisan db:show
```

Le nom de la base et la version de MySQL doivent s'afficher sans erreur.

## 7. Créer les tables

```powershell
php artisan migrate
```

Cela crée les tables de base (`users`, `cache`, `jobs`, `sessions`, etc.).

## 8. Lancer le serveur

```powershell
php artisan serve
```

L'API répond sur http://localhost:8000 (valeur de `APP_URL`).

## 9. Lancer les tests

```powershell
php artisan test
```

## Dépannage

| Symptôme | Cause probable | Solution |
|----------|----------------|----------|
| `No application encryption key has been specified` | `APP_KEY` vide | `php artisan key:generate` |
| `SQLSTATE[HY000] [1049] Unknown database` | Base non créée | Étape 3 |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL de MAMP arrêté, ou mauvais port | Démarrer MAMP, vérifier `DB_PORT` |
| `SQLSTATE[HY000] [1045] Access denied` | Mauvais identifiants | Vérifier `DB_USERNAME` / `DB_PASSWORD` |
| `could not find driver` | Extension `pdo_mysql` désactivée | L'activer dans `php.ini` |
| Les changements du `.env` ne passent pas | Configuration en cache | `php artisan config:clear` |
