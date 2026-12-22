# Réalisation

## Stack technologique

Les technologies et outils suivants ont été sélectionnés pour garantir la performance, la maintenabilité et la rapidité du réseau social professionnel.

### Technologies backend

- **PHP et Laravel 13** : framework backend en architecture MVC, fournissant les routes, la validation, la gestion des erreurs et le rendu des gabarits Blade.
- **Architecture 3-tiers / MVC** : séparation entre la présentation, la logique métier et l’accès aux données, avec un **contrôleur mince** qui délègue le traitement à une **classe Service**.

### Technologies frontend

- **Gabarits Blade** : moteur de rendu natif de Laravel, utilisé pour structurer l’interface en composants réutilisables et responsives.
- **HTML5 et CSS3/Tailwind** : mise en page moderne, responsive et adaptée aux différents écrans.
- **JavaScript** : interactions légères côté navigateur (navigation, menus, confirmations).

### Base de données

- **MySQL** : système de gestion de base de données relationnelle fiable, utilisé pour stocker les comptes, les profils, les compétences, les expériences et les publications.

### Outils et utilitaires externes

- **Mermaid** : génération des diagrammes de contexte, de cas d’utilisation et de classes à partir d’une syntaxe textuelle.
- **Git et GitHub CLI (`gh`)** : gestion des versions, branches dédiées par sprint et publication du dépôt.
- **Agent IA (Antigravity / Copilot)** : assistance à la rédaction technique et au développement.
- **Markdown et Marp** : rédaction de la documentation et des diaporamas de restitution.
- **Node.js** : compilation automatique du rapport modulaire (`concat-chapitres.js`).

## Architecture du système

### Architecture MVC

Le modèle MVC répartit l'application en trois rôles :

- **Modèle** : représente les données et les règles liées aux utilisateurs, profils, compétences et publications.
- **Vue** : affiche les informations et reçoit les actions de l'utilisateur au moyen des gabarits Blade.
- **Contrôleur** : reçoit une action, sollicite la logique métier et transmet le résultat à la vue.

```mermaid
flowchart LR
    U[Utilisateur] -->|action| V[Vue Blade]
    V -->|requête HTTP| C[Contrôleur]
    C -->|appel| S[Classe Service]
    S -->|lecture ou modification| M[Modèle Eloquent]
    M -->|données| S
    S -->|résultat| C
    C -->|données à afficher| V
    V -->|affichage HTML| U
```

_Figure 1 — Échange MVC : le contrôleur coordonne la vue, le service et le modèle lors d’une requête._

Dans le projet, MVC est fourni par Laravel : les routes associent une URL à un contrôleur. Le contrôleur reste **mince** : il valide l’entrée, appelle une classe Service qui porte le traitement métier, puis retourne une vue Blade ou une réponse d’erreur. Les modèles Eloquent représentent les tables MySQL et les vues Blade produisent le HTML envoyé au navigateur.

### Architecture 3-tiers

Cette architecture sépare l’application en couches qui communiquent de proche en proche :

- **Présentation** : gabarits Blade responsifs (HTML5, CSS3/Tailwind, JavaScript) ; envoie les requêtes et affiche les réponses.
- **Logique métier** : contrôleurs minces et classes Service qui appliquent les règles du projet.
- **Accès aux données** : modèles Eloquent qui lisent et écrivent dans la base MySQL.

```mermaid
flowchart TB
    U[Utilisateur] --> P[Présentation<br/>Blade, HTML5, CSS3/Tailwind, JavaScript]
    P -->|requête HTTP| C[Contrôleur mince]
    C --> S[Logique métier<br/>Classe Service]
    S --> M[Accès aux données<br/>Modèles Eloquent]
    M <--> D[(Base MySQL)]
    M -->|résultat| S
    S -->|résultat| C
    C -->|vue Blade| P
    P -->|affichage| U
```

_Figure 2 — Les trois tiers séparent l’interface, le traitement des opérations et le stockage._

### Architecture globale

Le réseau social professionnel permet aux apprenants, aux lauréats et aux recruteurs de présenter leurs parcours professionnels, découvrir des membres et partager des actualités utiles. L’application est déployée en ligne et repose sur Laravel, Blade et MySQL.

```mermaid
flowchart LR
    U[Utilisateur<br/>membre ou recruteur] <-->|interface| UI[Navigateur<br/>gabarits Blade]
    UI -->|requête HTTP| R[Routes Laravel<br/>routes/web.php]
    R --> C[Contrôleur mince<br/>ProfileController]
    C --> S[Classe Service<br/>ProfileService]
    S --> M[Modèle Eloquent<br/>User, Profile, Competence]
    M <--> D[(Base MySQL)]
    S -->|résultat ou erreur 404| C
    C -->|vue Blade| UI
```

_Figure 3 — Architecture globale du réseau social professionnel._

Le parcours d’une requête est le suivant :

1. Le navigateur demande l’URL d’un profil professionnel (`/profiles/{id}`).
2. La route Laravel transmet la requête à `ProfileController`, qui reste mince et délègue le travail à `ProfileService`.
3. Le service lit le profil via les modèles Eloquent et vérifie les règles de visibilité.
4. Le contrôleur transmet les données autorisées à la vue Blade, qui renvoie la page HTML consultable.