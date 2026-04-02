# API CRUD Users avec Authentification Laravel Sanctum

API RESTful pour la gestion des utilisateurs avec système d'authentification simple et sécurisé.

## Base URL
```
http://localhost:8000/api
```

## Authentification

### Inscription
```http
POST /api/auth/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "telephone": "+33612345678"
}
```

**Réponse (201):**
```json
{
    "message": "Utilisateur créé avec succès.",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "telephone": "+33612345678",
            "email_verified_at": null,
            "created_at": "2026-04-02T12:47:43.000000Z",
            "updated_at": "2026-04-02T12:47:43.000000Z"
        },
        "token": "1|abc123...",
        "expires_at": null
    }
}
```

### Connexion
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "john@example.com",
    "password": "password123"
}
```

**Réponse (200):**
```json
{
    "message": "Connexion réussie.",
    "data": {
        "user": { ... },
        "token": "1|abc123...",
        "expires_at": null
    }
}
```

### Routes Protégées (Nécessite: `Authorization: Bearer TOKEN`)
```http
GET /api/auth/me                    # Profil utilisateur
POST /api/auth/logout               # Déconnexion
POST /api/auth/logout-all           # Déconnexion tous appareils
```

## Gestion des Utilisateurs

Toutes les routes nécessitent une authentification :

```http
GET /api/users                      # Lister utilisateurs
POST /api/users                     # Créer utilisateur
GET /api/users/{id}                 # Voir utilisateur
PUT /api/users/{id}                 # Mettre à jour utilisateur
DELETE /api/users/{id}              # Supprimer utilisateur (soft delete)
POST /api/users/{id}/restore        # Restaurer utilisateur
DELETE /api/users/{id}/force-delete # Supprimer définitivement
```

### Profil Personnel
```http
GET /api/profile                    # Voir son profil
PUT /api/profile                    # Mettre à jour son profil
```

## Recherche et Pagination

**GET /api/users** accepte les paramètres :
- `search` (string) : Recherche par nom, email ou téléphone
- `sort_by` (string) : Champ de tri (name, email, telephone, created_at, updated_at)
- `sort_direction` (string) : Direction du tri (asc, desc)
- `per_page` (integer) : Nombre par page (défaut: 15, max: 100)

**Exemple :**
```bash
GET /api/users?search=John&sort_by=name&per_page=10
```

## Validation

### Création d'utilisateur :
- `name`: requis, max 255 caractères
- `email`: requis, email valide, unique
- `password`: requis, min 8 caractères, confirmed
- `telephone`: optionnel, max 20 caractères

### Mise à jour d'utilisateur :
- `name`: optionnel, max 255 caractères
- `email`: optionnel, email valide, unique (ignore current)
- `password`: optionnel, min 8 caractères, confirmed
- `telephone`: optionnel, max 20 caractères

## Codes d'erreur

- `200`: Succès
- `201`: Créé avec succès
- `400`: Requête invalide
- `401`: Non authentifié
- `403`: Non autorisé
- `404`: Ressource non trouvée
- `422`: Erreur de validation
- `500`: Erreur serveur interne

## Exemples d'utilisation

### Inscription et connexion
```bash
# Créer un compte
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Se connecter
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Utiliser les routes protégées
```bash
# Utiliser le token obtenu
TOKEN="1|abc123..."

# Voir profil
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer $TOKEN"

# Lister utilisateurs
curl -X GET http://localhost:8000/api/users \
  -H "Authorization: Bearer $TOKEN"

# Créer utilisateur
curl -X POST http://localhost:8000/api/users \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

## Sécurité

- ✅ Hashage automatique des mots de passe
- ✅ Tokens personnels Laravel Sanctum
- ✅ Révocation des tokens possible
- ✅ Validation stricte des inputs
- ✅ Soft delete pour les utilisateurs
- ✅ Gestion centralisée des erreurs

## Installation

```bash
# Installer dépendances
composer install
npm install

# Configurer environnement
cp .env.example .env
php artisan key:generate

# Exécuter migrations
php artisan migrate

# Démarrer serveur
php artisan serve
```

## Tests

```bash
# Exécuter les tests
php artisan test
```

## Technologies

- **Laravel 13** : Framework PHP
- **Laravel Sanctum** : Authentification API
- **MySQL** : Base de données
- **PHP 8.3** : Langage

---

API simple, sécurisée et prête pour la production.
