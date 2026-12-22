# User Flow — Réseau Social Professionnel

## 1. Objectif du parcours

Ce User Flow décrit le parcours principal d'un visiteur qui rejoint le réseau social professionnel, crée son profil et découvre d'autres professionnels. Il prévoit aussi les cas où le formulaire est incomplet ou où l'adresse e-mail est déjà utilisée.

## 2. Scénario principal

1. Le visiteur arrive sur la page d'accueil du réseau social professionnel.
2. Il choisit de créer un compte.
3. Il saisit son nom, son adresse e-mail et son mot de passe.
4. Le site vérifie les informations saisies.
5. Si elles sont valides et que l'adresse e-mail n'est pas déjà utilisée, le compte est créé.
6. L'utilisateur complète son profil avec un titre professionnel, une description, ses compétences, sa formation ou son expérience.
7. Il enregistre son profil et accède à l'annuaire des professionnels.
8. Il recherche un professionnel par son nom ou son domaine, puis consulte son profil.
9. Si aucun professionnel ne correspond, il peut modifier sa recherche ou revenir à l'annuaire.

## 3. Diagramme Mermaid

```mermaid
flowchart TD
    A([Début]) --> B[Ouvrir l'accueil du réseau professionnel]
    B --> C[Choisir « Créer un compte »]
    C --> D[Saisir nom, e-mail et mot de passe]
    D --> E{Formulaire complet et valide ?}
    E -->|Non| F[Afficher les erreurs à corriger]
    F --> D
    E -->|Oui| G{E-mail déjà utilisé ?}
    G -->|Oui| H[Afficher un message et proposer la connexion]
    H --> I{Choix de la personne}
    I -->|Réessayer avec un autre e-mail| D
    I -->|Se connecter| J[Se connecter au compte]
    G -->|Non| K[Créer le compte]
    K --> L[Compléter le profil professionnel]
    L --> L1[Ajouter titre et description]
    L1 --> L2[Ajouter compétences, formation ou expérience]
    L2 --> M[Enregistrer le profil]
    J --> N[Accéder à l'annuaire]
    M --> N
    N --> O[Rechercher par nom ou domaine professionnel]
    O --> P{Professionnel trouvé ?}
    P -->|Oui| Q[Consulter le profil professionnel]
    Q --> R([Fin : découvrir un parcours professionnel])
    P -->|Non| S[Afficher « Aucun professionnel trouvé »]
    S --> T{Que souhaite faire l'utilisateur ?}
    T -->|Modifier la recherche| O
    T -->|Revenir à l'annuaire| N
```