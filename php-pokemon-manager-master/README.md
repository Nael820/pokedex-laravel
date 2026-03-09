# Objectifs : 
Implémentez une application permettant de lister des pokemons, les ajouter au sein d'un deck ( avec un nombre d'exemplaires). Voici les fonctionnalités attendues: 
 - Lister des pokemons
 - Gérer des decks de pokemons
 - Filter les pokemons par catégorie
 - Ajouter, Modifier, Supprimer des pokemons au sein d'un deck
 - Spécifier le nombre d'exemplaires d'un pokemon dans un deck
 - Gérer plusieurs decks
 
## Base de départ


Vous disposez:
 - `data/`: Un dossier contenant des fichiers CSV alimentant une base de données de départ (Source: Kaggle). 


## Consignes /Livraison

Voici les cas d'utilisation attendus

### Deux types d'utilisateurs

Il existe une formulaire permettant de créer un compte utilisateur. Un utilisateur doit pouvoir se connecter et se déconnecter.

```plantuml
@startuml
left to right direction
actor ":Visitor" as v
actor ":User" as u
rectangle "User can connect" {
  usecase "Connect" as UC1
  usecase "Suscribe" as UC3
  usecase "Disconnect" as UC2
  usecase "Unsuscribe" as UC4
}
v --> UC1
u --> UC2
v --> UC3
u --> UC4
@enduml
```

### La gestion des pokemons
Une liste de pokemons doit être fourni par les seeders de l'application . Tout utilisateur, connecté ou non, doit pouvoir lister tous les pokemons, filtrer les pokemons sur plusieurs critères. Au moins par type.

En visualisant un pokemon, il doit être possible de le rajouter à un deck existant.

```plantuml
@startuml
left to right direction
actor ":Visitor" as v
actor ":User" as u
rectangle "Users can view pokemons" {
  usecase "List all pokemons" as UC1
  usecase "Filter pokemons by type" as UC2
  usecase "View a pokemon in detail" as UC3
  usecase "Add to an existing deck" as UC4
}

u --|> v
u -- UC4
v -- UC1
v -- UC2
v -- UC3
UC4 .> UC3 : extends
@enduml
```

### L'administration des pokemons
Un utilisateur connecté peut administrer les pokemons (CRUD).
Un utilisateur connecté peut administrer les types de pokemons.  
```plantuml
@startuml
left to right direction
actor ":User" as u
rectangle "Users can edit pokemons" {
  usecase "Create a new pokemon" as UC1
  usecase "Edit a pokemon" as UC2
  usecase "Delete a pokemon" as UC3
  usecase "Create a new pokemon type" as UC4
  usecase "View a pokemon type" as UC5
  usecase "Edit a pokemon type" as UC6
  usecase "Delete a pokemon type" as UC7
  usecase "Validate pokemon attributes" as UC8
}

u -- UC1
UC8 <. UC1 : includes
UC8 <. UC2 : includes
u -- UC2
u -- UC3
u -- UC4
u -- UC5
u -- UC6
u -- UC7
@enduml
```

### La gestion des decks

Uniquement les utilisateurs connectés peuvent administrer des decks. Plus particulièrement, les decks sont propres aux compte utilisateur. Autrement dit, un deck ne peut être vu que par son propriétaire.

En voyant son deck, un utilisateur peut y ajouter , modifier, supprimer des pokemons.

```plantuml
@startuml
left to right direction
actor ":User" as u
rectangle "User can create a deck" {
  usecase "Create a deck" as UC1
  usecase "Remove a deck" as UC2
  usecase "Add a pokemon to the deck" as UC4
  usecase "Remove a pokemon from the deck" as UC3
  usecase "Validate all deck details" as UC6
  usecase "View a deck" as UC7
  usecase "Add a pokemon and specify number of occurences" as UC8
  usecase "Update pokemon occurences in deck" as UC9
  usecase "Remove pokemon from deck" as UC10
}
UC4 .> UC1 : extends 
UC1 .> UC6 : includes
u -- UC3
u -- UC1
u -- UC2
u -- UC7
u -- UC8
u -- UC9
u -- UC10
@enduml
```




#### Contraintes 
 - Ce projet doit être réalisé seul 
 - Ce projet doit être réalisé en utilisant le framework Laravel
 - Ce projet devra être livré via un dépôt git
 - Votre site devra être responsive
 - Attention aux nommages de variables et des méthodes. 
 - Attention aux nommages des routes, elles doivent être cohérentes
 - Attention à avoir une décomposition des composants cohérente

#### Adaptation du sujet pour les B3 2025-2026
Certains d'entre vous ont souhaité utiliser un autre dataset. Dans tous les cas vous aurez un modèle principal (disons ici que c'est un pokemon ) je souhaite : 
- Pouvoir lister tous les modèles ( ~ voir le pokedex )
- Filter les modèles ( ~ voir que les pokemon type Plante )
- Voir un modèle en détail ( ~ voir la fiche d'un pokemon )
- Créer un groupe de modèles , ce qui implique un autre modèle ( ~ faire un deck de pokemons )?
- Ajouter un modèle dans le groupe ( avec des données liées à l'association . Exemple : 3 pokemons Bulbizarre dans mon deck "BADASS" )
- Retirer un modèle du groupe ( ~ je retire le pokemon drakofeu du deck)
- Supprimer un groupe ( ~ Je supprime mon deck "BADASS" )
- Modifier un groupe ( ~  Je renomme mon deck "BADASS" en "OLD" )
- Supprimer un groupe  ( ~ Je ne veux plus mon deck "OLD" )
- Ne pas pouvoir voir les groupes d'un autre utilisateur ( Nolan ne peut pas voir la composition du mon deck "BADASS" ) . 

Si vous avez opté pour ce choix, merci d'informer l'intervenant afin de valider que l'ensemble des fonctionnalités seront présentes.

Une attention toute particulière est attendue pour le graphisme de votre site ainsi que de la mise en valeur des informations. N'hésitez par à utiliser des assets ou encore des frameworks CSS tels que bootstrap ou tailwind.
