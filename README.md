# Products API — Laravel 13

API REST de gestion des produits : CRUD, validation, pagination, filtres, tri sécurisé, relation Category/Product et tests automatisés.

## Prérequis

- PHP 8.3 ou supérieur
- Composer
- MySQL 8+
- Extensions PHP habituelles de Laravel (`pdo_mysql`, `mbstring`, `openssl`, `xml`, `ctype`, `json`, `tokenizer`)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Créez une base MySQL, par exemple `lab_products_api`, puis adaptez les variables `DB_*` dans `.env`.

```bash
php artisan migrate --seed
php artisan serve
```

L'API sera disponible à `http://127.0.0.1:8000`.

> Le ZIP contient le code source du projet, pas le dossier `vendor`. `composer install` télécharge les dépendances sur votre machine.

## Endpoints

| Méthode | URL | Description |
|---|---|---|
| GET | `/api/products` | Liste paginée, filtres et tri |
| POST | `/api/products` | Créer un produit |
| GET | `/api/products/{product}` | Détails d'un produit |
| PUT/PATCH | `/api/products/{product}` | Modifier un produit |
| DELETE | `/api/products/{product}` | Supprimer un produit |

## Exemples

### Créer — POST `/api/products`

Headers : `Accept: application/json`, `Content-Type: application/json`

```json
{
  "name": "Ordinateur portable Lenovo",
  "description": "Intel Core i7, 16 Go RAM, SSD 512 Go",
  "price": 8500.00,
  "quantity": 10
}
```

### Lister, filtrer et trier

```text
GET /api/products?page=1
GET /api/products?name=Lenovo
GET /api/products?price_min=5000&price_max=12000
GET /api/products?name=Lenovo&price_min=5000&price_max=12000
GET /api/products?sort=price&direction=desc
GET /api/products?sort=price,quantity&direction=asc
```

- 10 produits par page.
- Colonnes de tri autorisées : `id`, `name`, `price`, `quantity`, `created_at`.
- Direction autorisée : `asc` ou `desc`.
- Les paramètres sont conservés dans les liens de pagination.

### Modifier — PATCH `/api/products/1`

```json
{
  "price": 7900.00,
  "quantity": 15
}
```

### Supprimer

`DELETE /api/products/1` retourne `204 No Content`.

## Relation Category / Product

Une catégorie possède plusieurs produits (`hasMany`) et un produit appartient à une catégorie (`belongsTo`). La clé étrangère `category_id` est nullable et utilise `nullOnDelete()` : supprimer une catégorie laisse les produits en place, avec `category_id = null`.

Les catégories et produits d'exemple sont ajoutés par les seeders :

- Électronique → Smartphone
- Livres → Roman
- Vêtements → T-shirt

## Tests

```bash
php artisan test
```

Les tests utilisent la base SQLite en mémoire configurée dans `phpunit.xml` (si vous l'ajoutez) ou la configuration de test de votre environnement. Pour exécuter les tests de manière isolée, créez le fichier `phpunit.xml` ci-dessous.

## Configuration PHPUnit

Copiez le contenu suivant dans `phpunit.xml` à la racine :

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true">
    <testsuites>
        <testsuite name="Feature">
            <directory>tests/Feature</directory>
        </testsuite>
    </testsuites>
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="APP_KEY" value="base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA="/>
        <env name="DB_CONNECTION" value="sqlite"/>
        <env name="DB_DATABASE" value=":memory:"/>
        <env name="CACHE_STORE" value="array"/>
        <env name="SESSION_DRIVER" value="array"/>
    </php>
</phpunit>
```
