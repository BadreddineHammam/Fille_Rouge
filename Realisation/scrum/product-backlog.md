# Product Backlog initial — Réseau social professionnel

## Cadre

Le backlog transforme la vision du réseau social professionnel ouvert au grand
public en éléments discutables et testables. Les priorités, estimations et
critères ci-dessous sont des propositions à valider avec le Product Owner et
des personnes aux parcours professionnels variés.

- **User Story :** « En tant que…, je veux…, afin de… »
- **Priorisation :** MoSCoW.
- **Estimation :** points Fibonacci (1, 2, 3, 5, 8), estimation relative.
- **Definition of Done :** critères d'acceptation satisfaits, tests pertinents
  passants, interface utilisable au clavier et documentation mise à jour.

## Epics

1. **Profils et identité** — compte, profil, visibilité.
2. **Découverte du réseau** — recherche, compétences, profils.
3. **Publications** — création, consultation et interactions simples.
4. **Confiance et modération** — signalements, règles et traitement.
5. **Socle technique** — configuration, qualité et tests.

## Must Have — périmètre MVP

| ID | User Story | Critères d'acceptation résumés | Epic | SP |
|---|---|---|---|---:|
| US-01 | En tant que visiteur, je veux consulter l'accueil afin de comprendre le réseau professionnel et ses règles. | La page présente la proposition de valeur, les actions principales et un affichage responsive. | Découverte | 2 |
| US-02 | En tant que membre, je veux créer un compte et me connecter afin d'accéder aux actions réservées. | Entrées validées ; erreurs expliquées ; les pages protégées exigent une session. | Profils | 5 |
| US-03 | En tant que membre, je veux compléter et modifier mon profil afin de présenter mon parcours. | Nom, résumé, expériences et compétences modifiables ; entrées validées côté serveur. | Profils | 5 |
| US-04 | En tant que membre, je veux choisir la visibilité de mes informations afin de contrôler ce qui est public. | Le profil indique les champs visibles ; les champs privés ne sont pas rendus aux visiteurs. | Profils | 5 |
| US-05 | En tant que visiteur, je veux rechercher les profils publics par nom ou compétence afin de découvrir des personnes pertinentes. | Résultats limités aux profils publics ; recherche sans résultat accompagnée d'une action de correction. | Découverte | 5 |
| US-06 | En tant que membre, je veux publier une actualité professionnelle afin de partager une réalisation ou une ressource. | Publication validée ; auteur et date visibles ; auteur peut modifier ou retirer son contenu. | Publications | 5 |
| US-07 | En tant que visiteur, je veux consulter le fil afin de découvrir les actualités publiques récentes. | Seuls les contenus publiables et publics apparaissent ; ordre du plus récent au plus ancien. | Publications | 3 |
| US-08 | En tant qu'utilisateur, je veux signaler un contenu afin de demander une vérification. | Motif requis ; confirmation affichée ; un signalement ne divulgue pas l'identité du déclarant. | Confiance | 3 |
| US-09 | En tant que modérateur, je veux consulter et traiter les signalements afin de protéger les membres. | Action réservée au rôle autorisé ; décision et statut sont traçables. | Confiance | 5 |

## Should Have — après les parcours essentiels

| ID | User Story | Critères d'acceptation résumés | Epic | SP |
|---|---|---|---|---:|
| US-10 | En tant que membre, je veux suivre un professionnel afin de retrouver ses actualités. | Ajout et retrait du suivi ; aucune duplication de relation. | Découverte | 3 |
| US-11 | En tant que membre, je veux recevoir une notification lorsqu'une action importante me concerne. | Notification liée à un événement défini et marquée comme lue. | Publications | 5 |
| US-12 | En tant que recruteur, je veux filtrer les profils publics par secteur et compétence afin de réduire le nombre de résultats. | Filtres combinables et réinitialisables ; aucune donnée privée utilisée. | Découverte | 3 |

## Could Have — si la capacité le permet

| ID | User Story | Valeur attendue | SP |
|---|---|---|---:|
| US-13 | En tant que membre, je veux joindre un lien de projet à une publication afin d'illustrer mon travail. | Partage d'une ressource pertinente. | 2 |
| US-14 | En tant que membre, je veux ajouter une photo de profil afin de personnaliser ma présence. | Repérage plus facile des membres, après définition des règles de stockage. | 3 |

## Won't Have — pas dans la première version

- Messagerie instantanée, appels audio/vidéo et groupes de discussion.
- Offres d'emploi, candidatures et gestion complète du recrutement.
- Applications mobiles natives, recommandations IA et intégration automatique
  à des réseaux tiers.
- Monétisation, publicité ciblée et classement payant de profils.

## Préparation du Sprint 0

Le Sprint 0 prépare les livrables et le socle, sans prétendre livrer le MVP :

- cadrage, vision, analyse et priorisation initiale ;
- user flow, UI Kit et maquette HTML responsive ;
- configuration Laravel/MySQL avec une base distincte pour les tests ;
- route de contrôle `/hello` et test PHPUnit ;
- revue des livrables et bilan rétrospectif.

Le planning, la capacité de l'équipe et le volume de points du premier sprint
fonctionnel restent à décider en Sprint Planning.
