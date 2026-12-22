---
marp: true
theme: default
size: 16:9
paginate: true
style: |
  section {
    box-sizing: border-box;
    justify-content: flex-start;
    padding: 38px 58px;
    background: #f5f7f6;
    color: #172b3a;
    font-family: "Aptos", "Segoe UI", sans-serif;
  }
  h1, h2 { color: #147d75; }
  h1 { margin: 0 0 0.35em; font-size: 2.15em; line-height: 1.12; }
  h2 { margin: 0 0 0.45em; font-size: 1.55em; line-height: 1.18; }
  h3 { margin: 0.35em 0; font-size: 1.08em; }
  p, li { font-size: 0.96em; line-height: 1.42; }
  p { margin: 0.45em 0; }
  ul, ol { margin: 0.35em 0; }
  strong { color: #0c625c; }
  table { width: 100%; font-size: 0.82em; }
  th { background: #e5f4f1; }
  td, th { padding: 0.4em 0.55em; }
  section.title-slide {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 28px 48px;
    text-align: center;
  }
  section.title-slide h1 { max-width: 900px; font-size: 2.6em; }
  .brand-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 26px;
    margin: 4px 0 12px;
  }
  .brand-row img { width: auto; max-width: 170px; max-height: 76px; object-fit: contain; }
  .cover-subtitle { font-size: 1.2em; }
  .cover-meta { margin-top: 12px; font-size: 0.88em; line-height: 1.55; }
  section.visual-slide { padding-top: 30px; }
  section.visual-slide img {
    display: block;
    max-width: 100%;
    max-height: 54vh;
    width: auto;
    height: auto;
    margin: 10px auto 0;
    object-fit: contain;
  }
  section.visual-slide img[src$=".svg"] {
    width: min(100%, 980px);
    height: 50vh;
  }
  section.visual-slide p { margin-top: 0.25em; }
  section.closing { justify-content: center; text-align: center; }
  @media (max-width: 720px) {
    section { padding: 28px 34px; }
    section.title-slide { padding: 22px 30px; }
  }
---

<!-- _class: title-slide -->

# Réseau social professionnel

<div class="brand-row">
  <img src="./asset/offppt.png" alt="Logo OFPPT" />
  <img src="./asset/solicode.png" alt="Logo Solicode" />
</div>

<p class="cover-subtitle">Un espace ouvert pour construire des relations professionnelles utiles</p>

<div class="cover-meta">
  Badreddine Hammam · Développement Web<br />
  Encadrant : ESSARRAJ Fouad · Solicode Tanger<br />
  Sprint 0 — 18 novembre 2026
</div>

---

## Le constat

- Les profils, compétences et réalisations sont dispersés sur plusieurs services.
- Il est difficile de découvrir des professionnels au-delà de son réseau immédiat.
- Les flux généralistes mélangent actualités personnelles, publicité et échanges professionnels.
- Les membres ont besoin de maîtriser les informations personnelles qu'ils rendent visibles.

**Enjeu :** faciliter la découverte et les échanges professionnels sans imposer une communauté ou une école particulière.

---

## Pour qui ?

Une plateforme ouverte à tous les professionnels.

![Réseau social professionnel ouvert à tous : membres, recruteurs, contacts et opportunités](./asset/public-audience.svg)

---

## La proposition

Un réseau web où chacun peut :

- créer un profil professionnel et présenter ses compétences, son expérience et ses projets ;
- rechercher des personnes selon leur domaine ou leurs compétences ;
- publier et consulter des actualités liées au travail ;
- suivre des profils et développer son réseau ;
- choisir les informations visibles et signaler un contenu inapproprié.

---

## Périmètre du MVP

### Inclus en priorité

- Inscription, connexion et gestion du profil.
- Consultation et recherche de profils publics.
- Fil d'actualités professionnelles et publication de contenu.
- Signalement des publications et modération de base.

### Reporté

- Messagerie instantanée, appels vidéo et application mobile native.
- Offres d'emploi et gestion complète des candidatures.
- Recommandations automatisées et synchronisation avec des plateformes externes.

---

## Parcours principal

1. La personne découvre la plateforme et consulte les profils publics.
2. Elle s'inscrit pour créer son profil et choisir ce qu'elle souhaite rendre visible.
3. Elle recherche des professionnels par nom ou compétence.
4. Elle suit des profils et consulte leur contenu professionnel.
5. Elle publie une actualité ou signale un contenu qui nécessite une vérification.

**Point de contrôle :** les coordonnées privées ne sont pas exposées sans choix explicite de leur propriétaire.

---

<!-- _class: visual-slide -->

## Design Thinking — comprendre avant de construire

![Cycle itératif Design Thinking : empathie, définition, idéation, prototype et test](./asset/design_thinking.png)

Les besoins évoqués dans le cadrage sont des hypothèses. Des entretiens et tests de maquette avec des profils variés sont nécessaires pour les valider.

---

<!-- _class: visual-slide -->

## Méthode 2TUP — besoins et conception technique

![Processus 2TUP : branches fonctionnelle et technique vers la conception, le codage et la recette](./asset/2TUP.png)

Les deux branches convergent vers une conception commune, puis vers le développement et la recette.

---

<!-- _class: visual-slide -->

## Scrum — livrer progressivement

![Cycle Scrum, du backlog au travail terminé](./asset/scrum.png)

Le backlog ordonne les besoins. Chaque sprint vise un incrément testable, présenté en revue puis amélioré en rétrospective.

---

## Sécurité et confiance

- Collecter uniquement les données nécessaires au profil et aux fonctions choisies.
- Expliquer clairement la visibilité de chaque information.
- Protéger les actions réservées avec authentification, autorisation et validation serveur.
- Permettre le signalement et traiter les contenus selon des règles de modération.
- Ne pas utiliser les données de profils pour de la publicité ciblée dans le MVP.

---

## Conception fonctionnelle

![Compte, profil, compétences, publications, suivis, signalement, modération et visibilité](./asset/functional-overview.svg)

---

## Socle technique

- **Serveur :** PHP et Laravel.
- **Données :** MySQL, avec bases séparées pour développement et tests.
- **Interface :** Blade, HTML sémantique et CSS responsive.
- **Qualité :** PHPUnit et tests des parcours HTTP.
- **Versionnement :** Git.

Le socle `/hello` vérifie le routage Laravel, le contrôleur et le rendu Blade. Il ne représente pas encore une fonctionnalité du réseau.

---

## Maquette et état du projet

- Maquette responsive du fil professionnel et de la découverte de membres.
- Affichage contrôlé sur téléphone, tablette et ordinateur.
- Les profils et publications de la maquette sont fictifs.
- Le prototype n'est pas encore connecté à une base ni à l'authentification.
- Les profils, publications, suivis et outils de modération restent à développer.

---

## Prochaines étapes

1. Interroger des personnes en recherche d'emploi, des professionnels et des recruteurs.
2. Tester le parcours de création du profil et les réglages de visibilité.
3. Valider le backlog MVP et ses critères d'acceptation.
4. Développer le compte, le profil public et la recherche.
5. Vérifier la sécurité, l'accessibilité et le traitement des signalements.

---

<!-- _class: title-slide closing -->

## Un réseau professionnel ouvert, utile et maîtrisé par ses membres

**Merci — questions et retours**
