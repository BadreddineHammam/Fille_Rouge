# Rapport de Projet : Réseau social professionnel

> Document consolidé généré automatiquement.

> Date de génération : 2026-12-22

---

1 : Introduction

---

Table des matières

- Introduction
- Introduction
- Contexte du projet
- Cahier des charges
- Méthodologie de travail
- Méthode SCRUM
- Design thinking
- Planification
- Empathie
- Définition du problème
- Idéation
- Diagramme de cas d’utilisation
- Conception
- Diagramme de classes
- Maquettes
- Réalisation
- Interfaces
- Conclusion

---

2 : Introduction

---

3 : Contexte du projet

---

4 : Cahier des charges

---

5 : Méthodologie de travail

---

6 : Méthode SCRUM

## La méthode SCRUM

La méthodologie Scrum est une méthodologie agile qui permet de gérer un projet de manière flexible et collaborative, en favorisant la livraison progressive de fonctionnalités. Elle repose sur l’itération, la priorisation des tâches et la communication régulière entre les membres de l’équipe. Dans le cadre du projet « Réseau social professionnel », nous avons organisé le travail selon les principes de Scrum afin de mieux planifier, suivre et livrer les fonctionnalités utiles aux membres.

![Méthodologie Scrum](assets/scrum.png)

*Figure : La méthode SCRUM*

**Principe Scrum :**

- **Transparence** : visibilité complète sur les tâches, les objectifs et l’avancement du projet pour toute l’équipe.
- **Inspection** : évaluation régulière à la fin de chaque sprint afin d’identifier les erreurs, les blocages et les axes d’amélioration.
- **Adaptation** : ajustement du plan de travail en fonction des retours des utilisateurs et des résultats obtenus lors des sprints.

**Organisation du projet en sprints :**

### Sprint 1 : Initialisation, cadrage et première fonctionnalité Laravel

- **Statut** : actif.
- **Objectif** : initialiser le dépôt distant avec GitHub CLI, outiller l’environnement avec un Agent IA, cadrer le projet sous gouvernance Scrum, modéliser les profils professionnels et les cas d’utilisation avec Mermaid, structurer le Product Backlog dans `issues/`, puis développer sous Laravel la consultation d’un profil professionnel.
- **Travaux réalisés** : mise en place du dépôt et des dossiers du projet, formalisation du flux de travail, planification du sprint, modélisation fonctionnelle et première implémentation de la consultation d’un profil professionnel avec un gabarit Blade responsive.

Les sprints suivants seront ajoutés au fil des sessions de planification, conformément au suivi tenu dans le dossier `sprints/`.

---

7 : Design thinking

L’adoption de la méthode Scrum a permis d’assurer une organisation efficace du travail et une meilleure gestion du projet. Elle a contribué à améliorer la qualité des fonctionnalités développées et à garantir un déroulement structuré du réseau social professionnel.

## Design thinking

Le Design Thinking est une approche de résolution de problèmes centrée sur l’humain. Elle vise à comprendre en profondeur les besoins réels des utilisateurs afin de concevoir des solutions innovantes, utiles et adaptées. Cette méthode est largement utilisée dans les domaines du design, de la technologie, de l’éducation et de l’innovation pour répondre à des problématiques complexes.

![Design Thinking](assets/design_thinking.jpeg)

*Figure : Méthodologie Design Thinking*

Le Design Thinking est particulièrement utilisé pour :

- Encourager la créativité et l’innovation dans la conception de solutions ;
- Proposer des réponses réellement adaptées aux besoins des utilisateurs ;
- Favoriser la collaboration entre les apprenants, les lauréats et les recruteurs ;
- Résoudre des problèmes complexes ou mal définis de manière structurée.

## Les étapes du Design Thinking

Le processus du Design Thinking se compose de plusieurs étapes essentielles :

- **Empathie (Empathize)** : cette étape consiste à comprendre l’utilisateur en l’observant, en l’interrogeant et en analysant son comportement. L’objectif est d’identifier ses besoins, ses attentes et ses difficultés réelles.
- **Définition du problème (Define)** : elle permet de regrouper les informations collectées afin de formuler un problème clair et centré sur l’utilisateur, souvent exprimé sous forme de question comme : « Comment pourrions-nous améliorer… ? »
- **Idéation (Ideate)** : cette phase consiste à générer un maximum d’idées possibles sans jugement, en utilisant des techniques comme le brainstorming ou le mind mapping afin de stimuler la créativité.
- **Prototype** : elle consiste à créer une version simplifiée de la solution proposée (maquette, interface ou modèle) afin de tester rapidement les idées.
- **Test** : cette dernière étape permet de tester le prototype auprès des utilisateurs, de recueillir leurs retours et d’améliorer la solution en fonction des résultats obtenus.

Le Design Thinking est donc une méthode structurée et flexible qui permet de transformer une idée en solution concrète en mettant toujours l’utilisateur au centre du processus. Appliqué au réseau social professionnel, il aide à concevoir des profils professionnels lisibles, une découverte pertinente des membres et des échanges utiles pour la communauté.

---

8 : Planification

---

9 : Empathie

## Persona

---

10 : Définition du problème

---

11 : Idéation

---

12 : Diagramme de cas d’utilisation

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

---

13 : Conception

---

14 : Diagramme de classes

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

---

15 : Maquettes

---

16 : Réalisation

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

---

17 : Interfaces

---

18 : Conclusion

---

