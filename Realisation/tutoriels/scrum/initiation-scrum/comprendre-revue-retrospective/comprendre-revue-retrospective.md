# Comprendre la revue et la rétrospective d'un Sprint

## 1. À la fin d'un Sprint

À la fin d'un Sprint, l'équipe fait deux étapes importantes :

- la **Sprint Review** : on présente le travail terminé au Product Owner ;
- la **Sprint Retrospective** : l'équipe analyse sa façon de travailler pour progresser au prochain Sprint.

```mermaid
flowchart LR
    A[Fin du Sprint] --> B[Présentation du travail]
    B --> C[Sprint Review]
    C --> D{Décision du Product Owner}
    D -->|Go| E[Prochain Sprint]
    D -->|No-Go| F[Améliorer les fonctionnalités]
    A --> G[Discussion sur le travail]
    G --> H[Sprint Retrospective]
    H --> I[Plan d'amélioration]
```

---

## 2. Qu'est-ce que la Sprint Review ?

La **Sprint Review** est une réunion qui permet de montrer une application qui fonctionne.

Pendant cette réunion :

1. le développeur présente les fonctionnalités terminées ;
2. le Product Owner, souvent représenté par le formateur, teste le résultat ;
3. il donne son avis ;
4. il décide si les fonctionnalités peuvent être acceptées.

> La Sprint Review regarde **ce qui a été réalisé**.

### Décision Go / No-Go

Le Product Owner peut prendre une décision :

- **Go** : le travail est accepté et on peut passer au Sprint suivant ;
- **No-Go** : le travail doit être corrigé ou complété avant d'être accepté.

```mermaid
sequenceDiagram
    participant D as Développeur
    participant PO as Product Owner

    D->>PO: Présente les fonctionnalités terminées
    PO->>D: Teste et pose des questions
    PO->>D: Donne son avis
    alt Travail validé
        PO->>D: Go
    else Travail à corriger
        PO->>D: No-Go
    end
```

---

## 3. Qu'est-ce que la Sprint Retrospective ?

La **Sprint Retrospective** est une courte réunion pour améliorer la façon de travailler.

L'équipe répond à trois questions simples :

- Qu'est-ce qui a bien fonctionné ?
- Qu'est-ce qui a posé problème ?
- Que pouvons-nous améliorer au prochain Sprint ?

> La Sprint Retrospective regarde **comment nous avons travaillé**.

```mermaid
mindmap
  root((Rétrospective))
    Points positifs
      Travail bien organisé
      Bon travail d'équipe
      Objectifs atteints
    Difficultés
      Manque de temps
      Problème technique
      Informations incomplètes
    Améliorations
      Mieux planifier
      Communiquer davantage
      Faire des tests plus tôt
```

### Exemple d'action d'amélioration

Une difficulté peut devenir une amélioration.

**Problème :** plusieurs tâches ont été commencées en même temps.

**Action :** terminer une tâche avant d'en commencer une nouvelle.

**Résultat attendu :** avancer plus vite et mieux terminer les fonctionnalités.

```mermaid
flowchart LR
    A[Problème identifié] --> B[Proposer une action]
    B --> C[Tester au prochain Sprint]
    C --> D[Constater le résultat]
```

---

## 4. Différence entre Review et Retrospective

| Sprint Review | Sprint Retrospective |
|---|---|
| Présente le produit terminé | Analyse la méthode de travail |
| Montre les fonctionnalités | Cherche les points à améliorer |
| Utilise une démonstration | Utilise une discussion en équipe |
| Décision du Product Owner : Go / No-Go | Décision de l'équipe : action d'amélioration |
| Répond à « Qu'avons-nous livré ? » | Répond à « Comment pouvons-nous mieux travailler ? » |

```mermaid
flowchart TD
    A[Sprint terminé] --> B[Review]
    A --> C[Retrospective]
    B --> D[Montrer le produit]
    D --> E[Validation Go ou No-Go]
    C --> F[Analyser le travail]
    F --> G[Choisir une amélioration]
```

---

## 5. Application au projet : galerie d'art

### Objectif du Sprint

Permettre à un visiteur de consulter les œuvres d'une galerie et de filtrer les œuvres par catégorie.

### Sprint Review : démonstration

Le développeur montre au Product Owner une application **qui fonctionne** :

1. il ouvre la page principale de la galerie ;
2. il affiche la liste des œuvres avec leurs images ;
3. il clique sur une catégorie ;
4. il vérifie que seules les œuvres correspondantes sont affichées ;
5. il ouvre la fiche d'une œuvre pour lire sa description.

```mermaid
flowchart LR
    V[Visiteur] --> P[Page principale]
    P --> L[Liste des œuvres]
    L --> F[Filtres par catégorie]
    F --> R[Œuvres sélectionnées]
    R --> C[Fiche de l'œuvre]
```

### Questions possibles du Product Owner

- Les œuvres sont-elles faciles à trouver ?
- Les images sont-elles visibles ?
- Le filtre fonctionne-t-il correctement ?
- Peut-on consulter les informations de chaque œuvre ?

### Validation Go / No-Go

- **Go** : les œuvres s'affichent, le filtre fonctionne et les fiches sont lisibles.
- **No-Go** : les œuvres ne sont pas fiables, le filtre contient une erreur ou les images ne se chargent pas.

### Sprint Retrospective du projet

Après la démonstration, l'équipe analyse son travail.

| Élément | Exemple pour la galerie d'art |
|---|---|
| Point positif | La liste des œuvres a été terminée à temps. |
| Difficulté | La taille des images ralentissait l'affichage. |
| Cause | Les images utilisées étaient trop lourdes. |
| Action d'amélioration | Redimensionner les images avant de les ajouter au projet. |
| Résultat attendu | Un chargement plus rapide et une galerie plus agréable à utiliser. |

```mermaid
mindmap
  root((Galerie d'art))
    Point positif
      Liste des œuvres terminée
    Difficulté
      Images trop lourdes
    Amélioration
      Optimiser les images
      Tester le chargement
    Résultat
      Galerie plus rapide
```

---

## 6. le travaille


| Partie | Réponse |
|---|---|
| Fonctionnalité démontrée | Filtrer les œuvres par catégorie. |
| Question du Product Owner | Peut-on voir seulement les peintures ? |
| Décision | Go si le filtre fonctionne. |
| Difficulté | Les styles CSS se chevauchent sur mobile. |
| Action d'amélioration | Vérifier le responsive avec trois tailles d'écran. |

---

## 7. À retenir

- La **Sprint Review** montre le travail terminé au Product Owner.
- La décision peut être **Go** ou **No-Go**.
- La **Sprint Retrospective** améliore la méthode de travail de l'équipe.
- La Review regarde **le produit**.
- La Retrospective regarde **le fonctionnement de l'équipe**.

```mermaid
flowchart LR
    A[Sprint terminé] --> B{Deux réunions}
    B --> C[Sprint Review]
    B --> D[Sprint Retrospective]
    C --> E[Produit présenté]
    E --> F[Go ou No-Go]
    D --> G[Travail analysé]
    G --> H[Amélioration choisie]
```

## 8. Glossaire

- **Sprint :** période courte pendant laquelle une équipe réalise des fonctionnalités.
- **Sprint Review :** réunion pour présenter les fonctionnalités terminées au Product Owner.
- **Product Owner :** personne qui valide le produit et décide de son contenu.
- **Go / No-Go :** décision pour accepter ou corriger le travail.
- **Sprint Retrospective :** réunion pour identifier les difficultés et proposer des améliorations.
- **Action d'amélioration :** changement concret choisi pour mieux travailler au prochain Sprint.
