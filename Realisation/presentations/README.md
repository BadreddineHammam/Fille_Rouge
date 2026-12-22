# Présentations — réseau social professionnel

Les diaporamas Marp présentent un projet de réseau social professionnel
**destiné au grand public**, et non réservé aux anciens apprenants de Solicode.

## Fichiers

- `presentation.md` : présentation complète du produit, de son MVP, de ses
  méthodes de conception et de son état d'avancement.
- `presentation-blog.md` : page de garde courte du même projet.
- `asset/` : logos et illustrations méthodologiques utilisés par les slides.
  Les fichiers `*.mmd` contiennent les diagrammes Mermaid et leurs fichiers
  `*.svg` sont les rendus intégrés à Marp.

## Prévisualisation et export

Ouvrir un fichier `.md` avec l'extension Marp pour VS Code. Pour générer une
présentation HTML depuis la racine du dépôt :

```powershell
marp --html --output presentations\presentation.html presentations\presentation.md
```

Les chemins d'images sont relatifs au dossier `presentations/`.

Pour mettre à jour un diagramme Mermaid, modifier son fichier `.mmd`, générer
son SVG avec Mermaid CLI (`mmdc`), puis prévisualiser le diaporama Marp.