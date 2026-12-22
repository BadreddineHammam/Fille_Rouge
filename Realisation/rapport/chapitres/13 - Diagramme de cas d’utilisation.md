# Diagramme de cas d’utilisation

Le diagramme de cas d’utilisation présente les acteurs du réseau social professionnel et les actions qu’ils peuvent réaliser.

## Acteurs

- **Visiteur** : consulte les profils publics et découvre les actualités professionnelles.
- **Membre** : crée son profil, recherche des professionnels et publie des actualités.
- **Recruteur** : filtre les profils publics par secteur et compétence.
- **Modérateur** : consulte et traite les signalements de contenu.

## Diagramme

```mermaid
flowchart LR
    Visiteur["👤<br/><b>Visiteur</b>"]
    Membre["👤<br/><b>Membre</b>"]
    Recruteur["👤<br/><b>Recruteur</b>"]
    Moderateur["👤<br/><b>Modérateur</b>"]

    subgraph System ["Réseau social professionnel"]
        direction TB

        subgraph Profil ["Profil professionnel"]
            UC_Creer(["Créer un compte"])
            UC_Modifier(["Modifier son profil"])
            UC_Visibilite(["Gérer la visibilité"])
        end

        subgraph Decouverte ["Découverte"]
            UC_Rechercher(["Rechercher des profils"])
            UC_Filtrer(["Filtrer par secteur et compétence"])
            UC_Suivre(["Suivre un professionnel"])
        end

        subgraph Publications ["Publications"]
            UC_Publier(["Publier une actualité"])
            UC_Consulter(["Consulter le fil public"])
        end

        subgraph Moderation ["Confiance"]
            UC_Signaler(["Signaler un contenu"])
            UC_Traiter(["Traiter les signalements"])
        end
    end

    Visiteur --- UC_Creer
    Visiteur --- UC_Rechercher
    Visiteur --- UC_Consulter

    Membre --- UC_Modifier
    Membre --- UC_Visibilite
    Membre --- UC_Rechercher
    Membre --- UC_Suivre
    Membre --- UC_Publier
    Membre --- UC_Signaler

    Recruteur --- UC_Rechercher
    Recruteur --- UC_Filtrer

    Moderateur --- UC_Traiter

    UC_Suivre -.->|«include»| UC_Rechercher
    UC_Traiter -.->|«include»| UC_Signaler
```

_Figure : Cas d’utilisation du réseau social professionnel._

## Lecture du diagramme

- Les visiteurs peuvent consulter les profils publics et les actualités professionnelles sans compte.
- Les membres peuvent présenter leur parcours, publier des contenus et gérer la visibilité de leurs informations.
- Les recruteurs peuvent filtrer les profils publics par secteur et compétence.
- Les modérateurs traitent les signalements dans le respect des rôles autorisés.

Le premier sprint couvre les parcours essentiels décrits dans `sprints/sprints.md`.