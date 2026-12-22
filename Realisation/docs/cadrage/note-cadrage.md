# Note de cadrage — Réseau social professionnel

**Projet :** Réseau social professionnel
**Public cible :** grand public professionnel
**Équipe et Product Owner :** à confirmer par le groupe

## 1. Contexte

Les profils, compétences, réalisations et échanges professionnels sont
dispersés entre plusieurs services. Le projet vise à offrir un espace où toute
personne peut présenter son parcours, découvrir des professionnels et partager
des actualités liées au travail.

Les constats utilisateurs de ce document sont des hypothèses de cadrage. Ils
devront être validés par des entretiens et des tests avec les publics visés ;
aucune enquête terrain n'est revendiquée à ce stade.

## 2. Objectif

À la fin du projet, livrer une application web responsive ouverte au grand
public professionnel, permettant de créer un profil, de découvrir des
professionnels et de consulter ou publier des actualités avec des règles de
visibilité et de modération.

- **Spécifique :** centraliser les profils, les publications et la découverte
  de professionnels, quels que soient leur établissement ou leur parcours.
- **Mesurable :** vérifier chaque parcours et critère d'acceptation du backlog
  par des tests et une recette produit.
- **Atteignable :** livrer progressivement un MVP en sprints Scrum.
- **Réaliste :** s'appuyer sur Laravel, PHP, MySQL et des vues Blade.
- **Temporel :** le calendrier et la date de livraison seront fixés par le
  Product Owner ; ils ne sont pas définis dans ce cadrage.

## 3. Périmètre du MVP

### Inclus

- Inscription, connexion et gestion du profil professionnel.
- Consultation et recherche de profils publics.
- Fil d'actualités professionnelles et publication de contenu par un membre.
- Suivi de profils pour personnaliser les actualités consultées.
- Signalement et modération des contenus.
- Interface web responsive et accessible au clavier.

### Exclu de la première version

- Messagerie instantanée et appels audio/vidéo.
- Offres d'emploi, candidatures et gestion complète du recrutement.
- Application mobile native.
- Recommandations automatisées par intelligence artificielle.
- Synchronisation automatique avec des réseaux tiers.
- Monétisation, publicité et abonnements payants.

Tout ajout de périmètre est discuté et priorisé par le Product Owner avant
d'être intégré au backlog.

## 4. Parties prenantes

| Partie prenante | Attente / responsabilité |
|---|---|
| Personne en recherche d'emploi | Présenter ses compétences et découvrir des professionnels. |
| Professionnel / indépendant | Présenter son expérience et partager des actualités. |
| Recruteur / entreprise | Découvrir les profils publics et les compétences pertinentes. |
| Personne en formation ou reconversion | Découvrir des parcours, conseils et contacts professionnels. |
| Modérateur | Traiter les signalements et faire respecter les règles de publication. |
| Product Owner | Valider le périmètre, les priorités et les critères de recette. |
| Équipe de réalisation | Concevoir, développer, tester et documenter le produit. |

## 5. Contraintes et critères de réussite

- **Technique :** Laravel/PHP, MySQL, Blade, HTML, CSS et JavaScript selon le
  besoin ; configuration séparée pour développement et tests.
- **Données personnelles :** collecter le minimum utile, expliquer la visibilité
  du profil et appliquer les obligations de protection des données pertinentes,
  notamment la loi marocaine 09-08 lorsque celle-ci s'applique.
- **Accessibilité :** HTML sémantique, contrastes lisibles, navigation clavier,
  libellés de formulaires et adaptation mobile.
- **Réussite produit :** les utilisateurs comprennent les profils et le fil,
  savent contrôler les informations visibles et peuvent signaler un contenu.
- **Réussite technique :** les parcours prioritaires disposent de critères
  testables et les tests automatisés passent.

Les indicateurs chiffrés d'usage et de performance seront définis après la
validation du MVP ; aucune mesure de production n'existe en Sprint 0.

## 6. Risques et réponses

| Risque | Réponse prévue |
|---|---|
| Besoins supposés plutôt que validés | Réaliser des entretiens et tests de maquette. |
| Publication de contenu inapproprié | Définir les règles, le signalement et la modération. |
| Exposition involontaire de données | Rendre la visibilité compréhensible et appliquer des contrôles d'accès. |
| Trop de fonctionnalités pour le délai | Prioriser le MVP et reporter les options. |
| Faible adoption du grand public | Tester avec des personnes aux parcours professionnels variés. |