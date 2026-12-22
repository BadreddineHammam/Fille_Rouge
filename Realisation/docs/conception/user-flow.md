# User flow — Réseau social professionnel

## Objectif et acteurs

- **Lina, en recherche d'emploi :** recherche des profils publics et suit des actualités.
- **Yassine, professionnel indépendant :** complète son profil et publie une actualité.
- **Salma, recruteuse :** consulte les profils publics et leurs compétences.
- **Modérateur :** traite les signalements.

## Parcours principal — découvrir un profil

```mermaid
flowchart TD
    A[Accueil / fil public] --> B[Rechercher un professionnel ou une compétence]
    B --> C{Des profils correspondent ?}
    C -->|Oui| D[Consulter une carte de profil]
    D --> E[Ouvrir le profil public]
    E --> F[Consulter expériences, compétences et projets]
    F --> G{Action souhaitée ?}
    G -->|Suivre| H[Se connecter puis suivre le profil]
    G -->|Voir un lien| I[Ouvrir le lien professionnel choisi]
    C -->|Non| J[Afficher un état vide et modifier la recherche]
```

## Parcours — publier une actualité

```mermaid
flowchart TD
    A[Se connecter] --> B[Ouvrir le formulaire de publication]
    B --> C[Saisir texte et vérifier la visibilité]
    C --> D{Contenu valide ?}
    D -->|Non| E[Afficher les erreurs près des champs]
    E --> B
    D -->|Oui| F[Publier]
    F --> G[Afficher la publication dans le fil]
    G --> H{Contenu signalé ?}
    H -->|Oui| I[Mettre en file de modération]
    H -->|Non| J[Conserver la publication visible]
```

## Étapes et règles d'interface

1. **Accueil :** expliquer la valeur du réseau et proposer de découvrir des
   membres ou de se connecter.
2. **Recherche :** accepter un nom ou une compétence ; conserver le terme
   recherché lors du retour aux résultats.
3. **Profil public :** présenter résumé, expérience, compétences et liens
   explicitement rendus publics.
4. **Connexion :** demander l'authentification uniquement pour les actions
   réservées, avec un retour clair après connexion.
5. **Publication :** afficher les règles de contenu et le réglage de visibilité
   avant confirmation.
6. **Modération :** confirmer la prise en compte d'un signalement sans exposer
   l'identité du déclarant à l'auteur.

## États à prévoir

- **Aucun résultat :** expliquer qu'aucun profil ne correspond et permettre de
  modifier ou effacer les filtres.
- **Erreur :** message explicite et action pour réessayer ou revenir à l'accueil.
- **Mobile :** navigation compacte, contenu en une colonne et commandes
  utilisables au toucher.
- **Accessibilité :** titres hiérarchisés, labels visibles, focus clavier et
  annonces textuelles pour les erreurs.

Le réseau s'adresse à tous les professionnels, sans rattachement obligatoire à
une école ou à une communauté particulière.

La maquette du Sprint 0 illustre la découverte des profils et du fil ; les
formulaires et liens de démonstration ne sont pas encore connectés à Laravel.
