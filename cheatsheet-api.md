# Cheatsheet : créer un endpoint d'API avec Laravel

Les équivalents Symfony sont indiqués entre parenthèses.

## 0. Le circuit d'une requête

```
Requête HTTP
  → routes/api.php                  (Route, #[Route])
  → Middleware (auth:sanctum…)      (firewall, listeners)
  → FormRequest                     (validation, DTO + Validator)
  → Controller                      (Controller)
  → Model Eloquent                  (Entity + Repository Doctrine)
  → API Resource                    (Serializer / groupes de sérialisation)
  → Réponse JSON
```

Toutes les routes de `routes/api.php` sont automatiquement préfixées par `/api`.

## 1. La recette en 6 étapes

Exemple générique : une ressource `Category`.

### Étape 1 : modèle, migration, factory

```powershell
php artisan make:model Category -mf
```

- `-m` crée la migration, `-f` crée la factory (données de test).
- Écrire les colonnes dans `database/migrations/xxxx_create_categories_table.php`.
- Puis lancer `php artisan migrate`.

### Étape 2 : déclarer le modèle

Dans `app/Models/Category.php` :
- Les champs remplissables en masse (attribut `#[Fillable([...])]`, comme dans `User`).
- Les relations (`belongsTo`, `hasMany`…).
- Les casts, si besoin.

### Étape 3 : FormRequest (la validation)

```powershell
php artisan make:request StoreCategoryRequest
```

- `rules()` : les règles de validation (`'name' => ['required', 'string', 'max:50']`).
- `authorize()` : renvoyer `true` si la route est déjà protégée par un middleware.
- Si la validation échoue, Laravel renvoie tout seul un **422** avec le détail des erreurs.

### Étape 4 : API Resource (la forme du JSON)

```powershell
php artisan make:resource CategoryResource
```

- `toArray()` décide exactement ce qui sort (jamais le mot de passe, par exemple).
- C'est ton contrat avec le front : fais correspondre les noms de champs aux types TypeScript.

### Étape 5 : Controller

```powershell
php artisan make:controller CategoryController --api
```

- `--api` génère les 5 méthodes : `index`, `store`, `show`, `update`, `destroy`.
- Pour un controller qui ne fait qu'une chose (login par exemple), on peut garder une simple méthode.
- Un controller reste **fin** : il valide (FormRequest), appelle le modèle, renvoie une Resource.

### Étape 6 : route

Dans `routes/api.php` :

```php
Route::apiResource('categories', CategoryController::class)->middleware('auth:sanctum');
```

- `apiResource` crée les 5 routes REST d'un coup.
- Pour une route isolée : `Route::post('/login', [AuthController::class, 'login']);`
- Vérifier le résultat : `php artisan route:list`.

## 2. Codes HTTP à renvoyer

| Cas | Code | Comment |
|-----|------|---------|
| Lecture ou modification réussie | 200 | `return new XResource($x);` |
| Création réussie | 201 | `->response()->setStatusCode(201)` |
| Suppression réussie | 204 | `return response()->noContent();` |
| Non connecté | 401 | Géré par le middleware `auth:sanctum` |
| Connecté mais interdit (pas ton bien) | 403 | Policy ou `abort(403)` |
| Introuvable | 404 | Automatique avec le route model binding |
| Validation échouée | 422 | Automatique avec un FormRequest |
| Trop de tentatives | 429 | Middleware `throttle:5,15` |

## 3. Pièges classiques

- **Toujours envoyer l'en-tête `Accept: application/json`** dans les tests manuels, sinon Laravel peut répondre en HTML ou rediriger.
- **Isoler les données par utilisateur.** Dans ton modèle, chaque donnée appartient à un `user_id`. Il faut donc filtrer (`$request->user()->categories()`) ou utiliser une Policy, sinon un utilisateur peut lire les données d'un autre (faille IDOR).
- **Les montants se stockent en centimes (entiers)**, comme côté front.
- **`php artisan config:clear`** si une modification du `.env` n'est pas prise en compte.

## 4. Tester

### À la main

Avec Bruno, Postman ou `curl`, en JSON, avec `Accept: application/json`.

### Automatiquement (PHPUnit)

```powershell
php artisan make:test CategoryTest
php artisan test
```

Dans les tests, `actingAs($user)` simule un utilisateur connecté, et `postJson(...)` envoie une requête JSON. Les tests de feature tournent sur la base indiquée dans `phpunit.xml`, pas sur ta base de développement.

## 5. Par où commencer : l'authentification

Oui, c'est le bon point de départ, parce que **toutes les autres routes en dépendent** (`auth:sanctum`) et que chaque donnée appartient à un utilisateur.

### État actuel du projet

| Élément | État |
|---------|------|
| Sanctum | Installé, avec la migration `personal_access_tokens` |
| `routes/api.php` | Existe, avec uniquement `GET /api/user` |
| Modèle `User` | Il manque le trait `HasApiTokens` (sans lui, pas de `createToken()`) |

### Décision à prendre (et à documenter)

Les user stories parlent d'un **JWT**. Sanctum fournit des **tokens opaques** stockés en base, plus simples à mettre en place et à révoquer. Pour un projet d'étude, c'est le choix le plus raisonnable. Si tu le retiens, note l'écart dans `06-demandes-de-changement.md`, comme pour la bascule Firebase → Laravel.

### Endpoints à créer, dans cet ordre

| # | Endpoint | US | Détail |
|---|----------|----|--------|
| 1 | `POST /api/register` | US-001 | Mot de passe d'au moins 12 caractères, email unique, renvoie un token, crée les catégories par défaut (US-011) |
| 2 | `POST /api/login` | US-002 | Message générique « Identifiants invalides », limite à 5 essais en 15 minutes (`throttle`) |
| 3 | `POST /api/logout` | US-002 | Supprime le token courant |
| 4 | `GET /api/user` | existe | Sert à vérifier que le token marche |
| 5 | `PATCH /api/user` | US-004 | Modifier le nom d'affichage |
| 6 | `DELETE /api/user` | US-005 | Confirmation par mot de passe, puis suppression de toutes les données |
| 7 | `GET /api/user/export` | US-005 | Export JSON des données de l'utilisateur |
| 8 | Mot de passe oublié | US-003 | À faire en dernier (release R2, demande l'envoi d'emails) |

Fais d'abord les 4 premiers : ils débloquent tout le reste.

### Ordre de travail conseillé pour register + login

1. Ajouter `HasApiTokens` au modèle `User`.
2. Créer le test d'abord (`make:test AuthTest`) : un test qui échoue te dit exactement quoi coder.
3. `make:request RegisterRequest` et `LoginRequest`.
4. `make:controller AuthController`.
5. `make:resource UserResource`.
6. Les routes dans `routes/api.php`. Seules `/register` et `/login` sont publiques, le reste va dans un groupe `auth:sanctum`.
7. `php artisan route:list`, puis un essai à la main.

### Ce que le front enverra ensuite

Le token reçu au login sera envoyé dans chaque requête : `Authorization: Bearer <token>`.

## 6. Commandes utiles

| Commande | Rôle |
|----------|------|
| `php artisan list` | Toutes les commandes (comme `bin/console list`) |
| `php artisan make:` + Tab | Voir ce qu'on peut générer |
| `php artisan route:list` | Voir les routes déclarées |
| `php artisan migrate:fresh --seed` | Repartir d'une base vide, **efface tout** |
| `php artisan tinker` | Console interactive pour essayer du code Eloquent |
| `php artisan pail` | Suivre les logs en direct |
| `./vendor/bin/pint` | Formater le code (style Laravel) |
