# Diagramme de classes

Le diagramme de classes décrit les entités principales du réseau social professionnel : les membres, leurs profils professionnels, leurs compétences et les actualités publiées.

```mermaid
classDiagram
    direction TB

    class User {
        -int id
        -string nom
        -string email
        -string motDePasse
        -string role
        -datetime createdAt
        +getNomComplet() string
        +getProfile() Profile
    }

    class Profile {
        -int id
        -int userId
        -string titreProfessionnel
        -text resume
        -string secteur
        -string visibilite
        +getExperiences() List~Experience~
        +getCompetences() List~Competence~
    }

    class Experience {
        -int id
        -int profileId
        -string poste
        -string entreprise
        -date debut
        -date fin
    }

    class Competence {
        -int id
        -string nom
        -string niveau
    }

    class Publication {
        -int id
        -int auteurId
        -text contenu
        -string statut
        -datetime publieLe
        +getAuteur() User
        +publier() void
        +depublier() void
    }

    User "1" --> "1" Profile : possède
    Profile "1" --> "0..*" Experience : présente
    Profile "1" --> "0..*" Competence : possède
    User "1" --> "0..*" Publication : publie
```

## Description des classes

- **User** : compte identifié par un nom, une adresse électronique, un mot de passe et un rôle.
- **Profile** : présentation professionnelle d’un utilisateur, contenant un titre, un résumé, un secteur et une règle de visibilité.
- **Experience** : parcours professionnel avec un poste, une entreprise et une période.
- **Competence** : savoir-faire associé à un profil professionnel.
- **Publication** : actualité professionnelle avec un auteur, un contenu, un statut et une date de publication.

## Relations

- Un utilisateur possède exactement un profil professionnel.
- Un profil peut contenir plusieurs expériences et plusieurs compétences.
- Un utilisateur peut publier plusieurs actualités professionnelles.

Ces classes correspondent aux modèles Eloquent manipulés par les classes Service de l’application.