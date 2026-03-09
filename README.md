# Pokédex Laravel

## Description

Application web Laravel de gestion de Pokédex avec système de decks personnalisés. Les utilisateurs peuvent consulter des Pokémon, les filtrer par type, et créer leurs propres collections.

## Technologies

- **Framework** : Laravel 12
- **Base de données** : SQLite
- **Authentification** : Laravel Breeze
- **CSS** : Tailwind CSS
- **PHP** : 8.5.1

## Fonctionnalités

### Utilisateurs non connectés
- Consulter la liste complète des Pokémon
- Filtrer les Pokémon par type
- Rechercher un Pokémon par nom
- Voir les détails d'un Pokémon

### Utilisateurs connectés
- Toutes les fonctionnalités publiques
- Créer, modifier et supprimer des Pokémon (CRUD)
- Gérer les types de Pokémon (CRUD)
- Créer et gérer plusieurs decks personnels
- Ajouter des Pokémon aux decks avec quantité
- Modifier la quantité d'un Pokémon dans un deck
- Retirer des Pokémon des decks
- Isolation complète : un utilisateur ne peut voir que ses propres decks

## Installation

### Prérequis
- PHP 8.5+
- Composer
- Node.js & npm

### Étapes

```bash
# 1. Cloner le projet
git clone <url-du-depot>
cd projet_pokemon

# 2. Installer les dépendances
composer install
npm install

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Base de données
touch database/database.sqlite
php artisan migrate:fresh --seed

# 5. Lancer l'application
npm run dev
php artisan serve
```

Accès : `http://localhost:8000`

## Structure du Projet

### Base de données

**Tables principales :**
- `users` : Utilisateurs de l'application
- `types` : Types de Pokémon (Feu, Eau, Plante, etc.)
- `pokemons` : Pokémon avec leurs statistiques
- `decks` : Decks personnels des utilisateurs
- `pokemon_type` : Table pivot Pokémon ↔ Types
- `deck_pokemon` : Table pivot Decks ↔ Pokémon (avec quantité)

### Routes principales

```
GET  /                          Page d'accueil (liste Pokémon)
GET  /pokemons                  Liste des Pokémon
GET  /pokemons/{id}             Détail d'un Pokémon

Routes authentifiées :
POST   /pokemons                Créer un Pokémon
PUT    /pokemons/{id}           Modifier un Pokémon
DELETE /pokemons/{id}           Supprimer un Pokémon

GET    /decks                   Mes decks
POST   /decks                   Créer un deck
GET    /decks/{id}              Voir un deck
PUT    /decks/{id}              Modifier un deck
DELETE /decks/{id}              Supprimer un deck

POST   /decks/{deck}/pokemons   Ajouter un Pokémon au deck
PATCH  /decks/{deck}/pokemons/{pokemon}  Modifier quantité
DELETE /decks/{deck}/pokemons/{pokemon}  Retirer du deck
```

## Données initiales

### Seeders

**TypeSeeder** : Importe 18 types officiels Pokémon avec leurs couleurs
- Normal, Fire, Water, Electric, Grass, Ice, Fighting, Poison, Ground, Flying, Psychic, Bug, Rock, Ghost, Dragon, Dark, Steel, Fairy

**PokemonSeeder** : Importe 800+ Pokémon depuis `database/data/pokemon.csv`
- Source : Repository GitLab du cours
- Statistiques complètes (HP, Attack, Defense, Speed, etc.)
- Types associés
- Images depuis PokeAPI

## Respect des Consignes

### Framework et Livraison
- Projet réalisé en solo
- Utilisation du framework Laravel
- Livraison via dépôt Git
- Respect des conventions de nommage Laravel

### Responsive Design
- Interface responsive avec Tailwind CSS
- Compatible mobile, tablette et desktop
- Utilisation de composants Blade réutilisables

### Nommage
- **Variables** : camelCase (`$pokemonId`, `$deckName`)
- **Méthodes** : camelCase (`createDeck()`, `updateQuantity()`)
- **Routes** : Ressources RESTful cohérentes
  - `pokemons.index`, `pokemons.show`, `pokemons.store`, etc.
  - `decks.index`, `decks.show`, `decks.store`, etc.
- **Composants** : kebab-case (`pokemon-card.blade.php`)

### Décomposition des Composants
- `pokemon-card` : Carte Pokémon réutilisable
- `application-logo` : Logo de l'application
- Composants Breeze pour l'authentification
- Layouts pour la structure globale

## Fonctionnalités Avancées

### Filtrage et Recherche
- Filtre par type avec dropdown
- Recherche textuelle par nom
- Pagination (20 Pokémon par page)
- Conservation des filtres lors de la pagination

### Gestion des Decks
- Création de decks nommés avec description
- Ajout de Pokémon avec quantité (1-99)
- Modification de quantité en temps réel
- Suppression de Pokémon du deck
- Compteur de Pokémon par deck
- Isolation totale par utilisateur (`user_id`)

### Administration
- CRUD complet sur les Pokémon
- CRUD complet sur les types
- Validation des formulaires
- Messages de confirmation
- Protection contre les accès non autorisés

## Graphisme et Assets

### Images Personnalisées
- `pokeball.png` : Logo de l'application
- `pokedex.png` : Icône Pokédex
- `deck.jpg` : Icône Decks
- `energie.png` : Icône Types
- `legendaire.webp` : Badge Pokémon légendaire

### Design
- Palette de couleurs cohérente
- Badges de types avec couleurs officielles
- Cartes Pokémon avec hover effects (sur le pokemon)
- Boutons sobres avec bordures

## Sécurité

### Authentification
- Laravel Breeze pour la gestion complète
- Inscription / Connexion / Déconnexion
- Réinitialisation de mot de passe
- Vérification d'email

### Autorisation
- Middleware `auth` pour les routes protégées
- Vérification `user_id` pour les decks
- `abort(403)` en cas d'accès non autorisé
- Isolation des données par utilisateur

## Commandes Utiles

```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Voir les routes
php artisan route:list

# Lancer le serveur
php artisan serve

# Compiler les assets
npm run dev
```

## Auteur

Projet réalisé dans le cadre du cours Laravel - B3 2025-2026