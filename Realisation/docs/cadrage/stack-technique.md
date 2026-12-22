# Stack technique — Réseau social professionnel

## Choix retenus pour le socle

| Couche | Technologie | Rôle |
|---|---|---|
| Serveur | PHP 8.1+ et Laravel 10 | Routes, contrôleurs, validation, authentification et règles métier. |
| Données | MySQL | Stockage relationnel des comptes, profils, publications et signalements. |
| Présentation | Blade, HTML sémantique et CSS responsive | Pages rendues côté serveur et interface accessible. |
| Tests | PHPUnit via `php artisan test` | Tests unitaires et tests de fonctionnalités HTTP. |
| Assets | Vite (déjà présent dans le projet) | Compilation des fichiers CSS/JavaScript lorsqu'ils seront utilisés. |
| Versionnement | Git | Historique des changements et collaboration. |

Laravel et Blade suffisent au MVP : aucune SPA ni dépendance d'interface
supplémentaire n'est requise pour le Sprint 0. La maquette HTML est autonome et
ne dépend d'aucun CDN.

## Organisation applicative

- Les routes web déclarent les URL et délèguent le traitement aux contrôleurs.
- Les contrôleurs valident les entrées et utilisent les modèles Eloquent.
- Blade affiche les données échappées par défaut ; les formulaires utilisent
  les protections CSRF de Laravel.
- Les règles d'autorisation protègent les profils privés et les actions de
  modération.
- Les tests de fonctionnalités vérifient les réponses HTTP et les règles
  d'accès sans dépendre de l'interface visuelle.

## Bases de données

Deux bases distinctes sont prévues pour empêcher les tests de modifier les
données locales :

| Usage | Nom de base | Fichier de configuration |
|---|---|---|
| Développement | `resaux_social` | `src/.env` |
| Tests | `resaux_social_test` | `src/.env.testing` |

Les deux fichiers locaux doivent utiliser `DB_CONNECTION=mysql` et les
paramètres MySQL de la machine. Les identifiants ne doivent jamais être ajoutés
au dépôt. Copier `src/.env.example` vers `src/.env`, générer une clé avec
`php artisan key:generate`, puis créer les deux bases avant les migrations.
`.env.testing` doit contenir une clé d'application valide et des identifiants
de test distincts de la production.

## Qualité et sécurité

- Exécuter `php artisan test` avant intégration.
- Valider les données côté serveur et appliquer les autorisations sur chaque
  action non publique.
- Limiter les données personnelles collectées et expliquer la visibilité du
  profil.
- Éviter les secrets dans Git ; réserver les fichiers `.env` à l'environnement
  local.
- Tester les vues sur mobile, au clavier et avec des contrastes suffisants.

## Évolutions non retenues en Sprint 0

Pas de NativePHP, application mobile, moteur de recommandation ou service
externe : ces choix ajoutent de la maintenance sans être nécessaires pour
valider le MVP web.
