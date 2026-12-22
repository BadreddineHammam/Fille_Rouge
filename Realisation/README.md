# Réseau social professionnel

Le projet est un réseau social professionnel destiné aux apprenants,
lauréats et recruteurs de la communauté Solicode. Son objectif est de rendre
les parcours professionnels visibles et de faciliter les échanges utiles
entre les membres.

## Sprint 0

Ce sprint prépare le produit et son socle technique : cadrage, vision, backlog,
recherche utilisateur à valider, parcours, UI Kit, maquette responsive et
application Laravel avec une route de vérification `/hello`.

### Livrables

- [Note de cadrage](docs/cadrage/note-cadrage.md)
- [Stack technique](docs/cadrage/stack-technique.md)
- [Vision produit](docs/produit/vision-produit.md)
- [Product Backlog](scrum/product-backlog.md)
- [Carte d'empathie](docs/analyse/empathie.md) et [personas](docs/analyse/personas.md)
- [User flow](docs/conception/user-flow.md), [UI Kit](docs/conception/ui-kit.md) et
  [maquette responsive](docs/conception/maquettes/index.html)
- [Revue du Sprint 0](sprints/pv-review-0.md) et
  [rétrospective](sprints/retrospective-0.md)

## Démarrage local

Prérequis : PHP 8.1+, Composer, MySQL et Node.js/npm si les assets Vite sont
nécessaires.

```powershell
cd src
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Créer les bases MySQL `resaux_social` et `resaux_social_test`, puis définir les identifiants
locaux dans `.env` et `.env.testing`. Ces fichiers restent locaux et ne doivent
pas être partagés.

```powershell
php artisan serve
```

Ouvrir `http://127.0.0.1:8000/hello` pour vérifier la page d'accueil technique.
La maquette produit est consultable directement dans le navigateur depuis
`docs/conception/maquettes/index.html`.

## Tests

Depuis `src/` :

```powershell
php artisan test
```

Le test de `/hello` ne nécessite aucune connexion à MySQL. Les tests qui
utilisent la base doivent utiliser la base dédiée `resaux_social_test`.

## Périmètre du MVP

Le MVP visera les profils professionnels, la consultation et la recherche de
membres, la publication d'actualités professionnelles et une modération de
base. La messagerie instantanée, les appels vidéo et les applications mobiles
natives ne font pas partie du périmètre initial.
