# Réservations

Petite application de réservation de créneaux, réalisée avec Laravel 13 pour apprendre le framework.

Démo en ligne : https://reservations.paceweb.it

## Fonctionnalités

- Inscription, connexion et déconnexion (authentification écrite à la main, sans starter kit)
- Liste des créneaux disponibles, avec dates en français
- Réservation d'un créneau par un utilisateur connecté (un créneau ne peut être réservé qu'une fois)
- Page « Mes réservations » avec annulation
- Seul le propriétaire d'une réservation peut l'annuler (policy)
- Interface d'administration : un admin crée et supprime des créneaux (refus des chevauchements, suppression impossible si le créneau est réservé)
- API JSON en lecture seule : `GET /api/creneaux`
- Documentation de l'API générée automatiquement (Scramble), réservée aux admins en production
- Validation des formulaires avec messages en français
- Tests automatisés (PHPUnit)

## Stack

- Laravel 13, PHP
- PostgreSQL
- Blade (layout, héritage de vues)
- CSS simple dans `public/css/app.css`
- Laravel Sanctum (installé pour l'API), Scramble (documentation OpenAPI)
- Déploiement sur un VPS (Nginx, HTTPS avec Let's Encrypt)

## Points techniques

- Relations Eloquent : `Reservation` appartient à un `User` et à un `Creneau`, un `Creneau` a une `Reservation`
- Contrainte d'unicité en base sur `reservations.creneau_id`
- Route model binding et eager loading (`with('reservation')`)
- Middlewares `guest` et `auth`, protection CSRF
- Middleware `EnsureUserIsAdmin` (colonne `users.is_admin`, volontairement absente de `$fillable`) sur le groupe de routes `/admin`
- Policy `ReservationPolicy` pour l'annulation
- API Resource `CreneauResource` : choix explicite des champs exposés (`id`, `jour`, `debut`, `fin`, `disponible`)
- Gate `viewApiDocs` : la documentation de l'API n'est visible que par un admin connecté (libre en local)

## API

```
GET /api/creneaux
```

Renvoie la liste des créneaux, triés par jour puis par heure :

```json
{
  "data": [
    { "id": 1, "jour": "2026-12-14", "debut": "09:00", "fin": "10:00", "disponible": true }
  ]
}
```

La documentation interactive est disponible sur `/docs/api`.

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

### Créer un administrateur

S'inscrire depuis le site, puis passer le compte en admin :

```bash
php artisan tinker
```

```php
App\Models\User::where('email', 'ton@email.fr')->update(['is_admin' => true]);
```

## Tests

```bash
php artisan test
```

Les tests utilisent une base SQLite en mémoire (migrations rejouées via `RefreshDatabase`). La suite couvre les réservations, l'administration des créneaux et l'API.
