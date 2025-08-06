# Fonctionnalité de Popup pour les Documents

## Description
Une nouvelle fonctionnalité a été ajoutée pour afficher les documents scannés (passeports) et les photos des citoyens dans une popup modale au lieu de les ouvrir dans un nouvel onglet.

## Changements effectués

### 1. Vue `resources/views/citizens/show.blade.php`

#### Section Document scanné
- Remplacé le lien direct par un bouton qui ouvre une modal
- Ajouté la détection automatique du type de fichier (PDF ou image)
- Ajouté un bouton de téléchargement séparé
- Icône dynamique selon le type de fichier (PDF ou image)

#### Photo du citoyen
- Rendu la photo cliquable pour l'agrandir dans la modal
- Ajouté un curseur pointer et un titre au survol

#### Modal Bootstrap
- Ajouté une modal responsive (modal-xl) pour afficher les documents
- Support des PDF via iframe
- Support des images avec préchargement et gestion d'erreurs
- Bouton de téléchargement intégré dans la modal

#### JavaScript
- Fonction `showDocument(url, isPdf)` pour gérer l'affichage
- Détection automatique du type de contenu
- Spinner de chargement pendant le téléchargement
- Gestion des erreurs de chargement
- Pour les images : clic pour ouvrir dans un nouvel onglet

## Utilisation

### Pour les documents scannés
```html
<button onclick="showDocument('url_du_document', true)">Voir PDF</button>
<button onclick="showDocument('url_du_document', false)">Voir Image</button>
```

### Types de fichiers supportés
- **PDF** : Affichés dans un iframe intégré
- **Images** (JPG, JPEG, PNG) : Affichées avec possibilité de zoom

## Avantages
1. **Meilleure UX** : Les utilisateurs restent sur la même page
2. **Prévisualisation rapide** : Pas besoin d'ouvrir un nouvel onglet
3. **Téléchargement facile** : Bouton dédié pour télécharger
4. **Responsive** : S'adapte à toutes les tailles d'écran
5. **Gestion d'erreurs** : Messages clairs si le document ne peut pas être chargé

## Compatibilité
- Fonctionne avec tous les navigateurs modernes
- Fallback pour les navigateurs qui ne supportent pas l'affichage PDF inline
- Images optimisées pour ne pas dépasser la hauteur de l'écran 
