# UI Kit — Réseau social professionnel

## Direction visuelle

Une interface éditoriale, claire et professionnelle : fond ivoire très léger,
texte bleu nuit, accent vert sarcelle et surfaces blanches. Éviter les effets
décoratifs qui nuisent à la lecture. La maquette HTML utilise CSS natif et ne
dépend d'aucune bibliothèque externe.

## Couleurs

| Rôle | Valeur | Usage |
|---|---|---|
| Encre | `#172B3A` | Titres et texte principal |
| Accent | `#147D75` | Actions, liens actifs et focus |
| Accent doux | `#E5F4F1` | Badges sélectionnés et surfaces informatives |
| Fond | `#F5F7F6` | Fond de page |
| Surface | `#FFFFFF` | Cartes, navigation et champs |
| Texte secondaire | `#52636D` | Descriptions et métadonnées |
| Bordure | `#DCE4E1` | Séparateurs et contours |
| Alerte | `#A33B36` | Erreurs et signalements |

Ne pas transmettre une information uniquement par la couleur. Vérifier le
contraste réel des combinaisons avant la mise en production.

## Typographie et mise en page

- Police système sans empattement, sans chargement externe.
- Titre de page : `clamp(2rem, 4vw, 3.5rem)`, graisse 700, hauteur de ligne
  proche de 1.1.
- Texte de lecture : 16 px minimum, hauteur de ligne autour de 1.6.
- Métadonnées : 13–14 px, contraste suffisant.
- Conteneur centré avec une largeur maximale d'environ 1180 px et des marges
  fluides.
- Grille bureau à trois zones : navigation secondaire, fil principal, panneau
  de découverte ; une seule colonne sur petit écran.

## Composants

| Composant | Règles |
|---|---|
| Bouton principal | Fond accent, texte blanc, libellé d'action explicite, focus visible. |
| Bouton secondaire | Surface blanche, bordure, texte encre. |
| Champ de formulaire | Label persistant, aide ou erreur associée, focus contrasté. |
| Carte de publication | Auteur et date, contenu lisible, actions nommées et séparées. |
| Carte de profil | Nom, rôle, compétences et action clairement identifiable. |
| Badge de compétence | Accent doux, libellé textuel court, forme arrondie. |
| Navigation | État actif identifiable au-delà de la couleur, liens clavier accessibles. |

## Responsive et accessibilité

- Construire mobile-first : navigation compacte et fil en une colonne sous
  760 px ; masquer les panneaux secondaires plutôt que compresser le contenu.
- Utiliser des cibles tactiles confortables et éviter le défilement horizontal
  de page.
- Respecter les niveaux de titres, associer labels et champs et préserver le
  focus clavier.
- Prévoir états vide, chargement, erreur et contenu indisponible.
- Respecter `prefers-reduced-motion` pour toute animation ajoutée.
- Tester le contraste et le zoom à 200 % avant la livraison.

## Fichiers associés

- [Maquette HTML](./maquettes/index.html)
- [Parcours utilisateur](./user-flow.md)
