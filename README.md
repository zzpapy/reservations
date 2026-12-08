# Réservations

Petite application de réservation de créneaux, réalisée avec Laravel 13 pour apprendre le framework.

## Fonctionnalités

- Inscription, connexion et déconnexion (authentification écrite à la main, sans starter kit)
- Liste des créneaux disponibles, avec dates en français
- Réservation d'un créneau par un utilisateur connecté (un créneau ne peut être réservé qu'une fois)
- Page « Mes réservations » avec annulation
- Seul le propriétaire d'une réservation peut l'annuler (policy)
- Validation des formulaires avec messages en français
- Tests automatisés (PHPUnit)

## Stack

- Laravel 13, PHP
- PostgreSQL
- Blade (layout, héritage de vues)
- CSS simple dans `public/css/app.css`

## Points techniques

- Relations Eloquent : `Reservation` appartient à un `User` et à un `Creneau`, un `Creneau` a une `Reservation`
- Contrainte d'unicité en base sur `reservations.creneau_id`
- Route model binding et eager loading (`with('reservation')`)
- Middlewares `guest` et `auth`, protection CSRF
- Policy `ReservationPolicy` pour l'annulation

## Installation

```bash
git clone https://github.com/zzpapy/reservations.git
cd reservations
composer install
cp .env.example .env
php artisan key:generate
```

Créer une base PostgreSQL, puis renseigner les variables `DB_*` dans le fichier `.env`.

```bash
php artisan migrate
php artisan db:seed --class=CreneauSeeder
```

## Tests

```bash
php artisan test
```

Les tests utilisent une base SQLite en mémoire.