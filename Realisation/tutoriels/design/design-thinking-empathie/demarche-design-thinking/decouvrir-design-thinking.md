# Découvrir le Design Thinking — Streamix

## 1. Les 5 étapes du Design Thinking

Le **Design Thinking** est une démarche centrée sur les utilisateurs. Elle permet de comprendre leurs besoins avant de concevoir et développer une solution.

```mermaid
flowchart LR
    U[Utilisateur] --> E[Écouter ses besoins]
    E --> D[Identifier ses difficultés]
    D --> I[Imaginer une solution utile]
    I --> P[Créer un prototype]
    P --> T[Tester avec l'utilisateur]
    T -->|Améliorer| I
```

### 1. Empathie — Comprendre les utilisateurs

On échange avec les utilisateurs et on observe leurs habitudes, leurs difficultés et leurs attentes, sans supposer connaître leurs besoins.

**Exemple Streamix :** échanger avec des personnes qui cherchent des films et avec l'administrateur du catalogue pour comprendre leurs difficultés. Les visiteurs peuvent, par exemple, avoir du mal à retrouver un film ou à choisir par genre.

```mermaid
flowchart TD
    OBS[Observer les utilisateurs] --> EC[Échanger avec eux]
    EC --> HB[Comprendre leurs habitudes]
    EC --> DIF[Repérer leurs difficultés]
    EC --> ATT[Recueillir leurs attentes]

    HB --> BESOIN[Besoin utilisateur]
    DIF --> BESOIN
    ATT --> BESOIN

    BESOIN --> SM[Exemple Streamix]
    SM --> RF[Retrouver facilement un film]
    SM --> CH[Choisir un film par genre]
```

### 2. Définition — Identifier le vrai problème

On analyse les informations recueillies pour formuler clairement le problème prioritaire à résoudre.

**Exemple Streamix :** définir le problème ainsi : « Les visiteurs ont besoin d'un moyen simple pour retrouver un film et consulter ses informations dans un catalogue organisé. »

```mermaid
flowchart LR
    INFO[Informations recueillies] --> ANAL[Analyser les observations]
    ANAL --> COMP[Comparer les difficultés]
    COMP --> PRI[Choisir le problème prioritaire]
    PRI --> PF[Formuler une phrase claire]

    PF --> EX[Exemple]
    EX --> PB[Les visiteurs veulent retrouver<br/>un film facilement]
    PB --> SOL[Base pour imaginer les solutions]
```

### 3. Idéation — Imaginer des solutions

On propose plusieurs idées de solutions, sans les juger immédiatement, puis on sélectionne celles qui répondent le mieux au problème.

**Exemple Streamix :** proposer une recherche par titre, un filtre par genre, une fiche détaillée pour chaque film et un espace de gestion pour l'administrateur.

```mermaid
flowchart TD
    PRO[Problème prioritaire] --> DIV[Imaginer plusieurs idées]

    DIV --> R[Recherche par titre]
    DIV --> F[Filtre par genre]
    DIV --> FI[Fiche détaillée du film]
    DIV --> ADM[Gestion pour l'administrateur]

    R --> TRI[Trier les idées]
    F --> TRI
    FI --> TRI
    ADM --> TRI

    TRI --> PR[Choisir les idées les plus utiles]
    PR --> IDE[Solution sélectionnée]
```

### 4. Prototypage — Créer une première version

On réalise une représentation simple de la solution (croquis, maquette ou prototype interactif) pour rendre l'idée concrète sans développer tout le produit.

**Exemple Streamix :** créer une maquette de la page d'accueil, de la liste des films, du formulaire de recherche et de la fiche d'un film.

```mermaid
flowchart LR
    IDEA[Idée sélectionnée] --> CRO[Créer un croquis]
    CRO --> MAQ[Créer une maquette]
    MAQ --> PP[Prototype interactif simple]

    PP --> ACC[Page d'accueil]
    PP --> LIST[Liste des films]
    PP --> SEARCH[Formulaire de recherche]
    PP --> FICHE[Fiche d'un film]

    ACC --> RESULT[Solution visible sans développer tout le produit]
    LIST --> RESULT
    SEARCH --> RESULT
    FICHE --> RESULT
```

### 5. Test — Recueillir les retours

On fait essayer le prototype à des utilisateurs pour observer ce qui fonctionne, repérer les difficultés et améliorer la solution.

**Exemple Streamix :** demander à des visiteurs de retrouver un film et de consulter sa fiche. Recueillir leurs remarques pour améliorer la navigation et la recherche.

```mermaid
flowchart TD
    PROTO[Prototype présenté] --> VIS[Visiteur essaie la solution]

    VIS --> T1[Trouver un film]
    VIS --> T2[Ouvrir sa fiche]
    VIS --> T3[Naviguer dans le catalogue]

    T1 --> OBS[Observer les difficultés]
    T2 --> OBS
    T3 --> OBS

    OBS --> REM[Recueillir les remarques]
    REM --> AMEL[Modifier la navigation ou la recherche]
    AMEL --> RETEST[Tester de nouveau]
```

## 2. Comprendre le Double Diamant

Le **Double Diamant** représente deux phases : comprendre le bon problème, puis développer la bonne solution. Chaque diamant alterne une phase de **divergence** et une phase de **convergence**.

```mermaid
flowchart LR
    START[Point de départ] --> C[Comprendre le problème]
    C --> C1[Découvrir]
    C1 --> C2[Définir]
    C2 --> S[Développer la solution]
    S --> S1[Développer]
    S1 --> S2[Livrer]
    S2 --> FIN[Solution améliorée]
```

- **Divergence :** on explore largement, on recueille plusieurs informations ou on imagine plusieurs idées.
- **Convergence :** on trie les informations, on les synthétise et on choisit une direction.

```mermaid
flowchart TD
    D[Divergence] --> D1[Explorer largement]
    D1 --> D2[Recueillir plusieurs informations]
    D2 --> D3[Imaginer plusieurs idées]

    D3 --> C[Convergence]
    C --> C1[Analyser les informations]
    C1 --> C2[Synthétiser les observations]
    C2 --> C3[Choisir une direction]

    C3 --> RESULT[Décision plus claire]
```

### Les deux diamants appliqués à Streamix

1. **Découvrir — Divergence :** recueillir les besoins et les difficultés de différents visiteurs et de l'administrateur.
2. **Définir — Convergence :** regrouper les observations et retenir le problème principal : retrouver facilement un film et consulter ses informations.
3. **Développer — Divergence :** imaginer plusieurs solutions possibles : recherche, filtres, classement par genre et fiches de films.
4. **Livrer — Convergence :** choisir les solutions prioritaires, réaliser un prototype, le tester et l'améliorer à partir des retours.

```mermaid
flowchart TD
    DC[Première phase : comprendre] --> DEC[Découvrir]
    DEC --> |Divergence| DEC1[Plusieurs besoins<br/>Plusieurs difficultés]
    DEC1 --> DEF[Définir]
    DEF --> |Convergence| DEF1[Un problème principal]

    SS[Deuxième phase : résoudre] --> DEV[Développer]
    DEF1 --> DEV
    DEV --> |Divergence| DEV1[Plusieurs solutions<br/>Recherche, filtres, fiches]
    DEV1 --> LIV[Livrer]
    LIV --> |Convergence| LIV1[Prototype prioritaire]
    LIV1 --> TEST[Test et améliorations]
```

### Schéma simple du Double Diamant

```text
COMPRENDRE LE PROBLÈME                 CRÉER LA SOLUTION

Découvrir          Définir             Développer          Livrer
   \                /                     \                /
    \              /                       \              /
     \            /                         \            /
      \          /                           \          /
       \        /                             \        /
        \      /                               \      /
         \    /                                 \    /
          \  /                                   \  /
       DIVERGENCE                            DIVERGENCE
       CONVERGENCE                           CONVERGENCE

Empathie          Définition          Idéation       Prototype + Test
```

```mermaid
flowchart LR
    subgraph P1[Premier diamant : comprendre]
        E[Empathie<br/>Découvrir] -->|Divergence| OBS[Observations nombreuses]
        OBS --> DEF[Définition<br/>Définir]
        DEF -->|Convergence| PB[Un problème clair]
    end

    subgraph P2[Second diamant : résoudre]
        IDE[Idéation<br/>Développer] -->|Divergence| SOL[Plusieurs solutions]
        SOL --> PRO[Prototype<br/>Livrer]
        PRO -->|Convergence| CHX[Solution prioritaire]
        CHX --> TEST[Test]
        TEST --> AMEL[Amélioration]
        AMEL --> IDE
    end

    PB --> IDE
```