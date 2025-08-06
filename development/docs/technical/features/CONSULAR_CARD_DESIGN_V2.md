# 🎫 Design de la Carte Consulaire SENID V2.2

## Vue d'ensemble

La nouvelle carte consulaire SENID a été redesignée pour ressembler à une carte d'identité moderne et sécurisée, avec des éléments de sécurité visuels sophistiqués, une organisation optimale des informations et la signature officielle du Consul Général.

## 📐 Spécifications Techniques

### Dimensions
- **Format**: Carte de crédit standard (ISO/IEC 7810 ID-1)
- **Largeur**: 86mm
- **Hauteur**: 54mm
- **Coins arrondis**: 4mm de rayon

## 🎨 Design du Recto

### 1. Éléments de Sécurité
- **Motif de sécurité**: Lignes diagonales croisées aux couleurs nationales (vert et rouge)
- **Guilloche**: Motifs elliptiques subtils pour anti-contrefaçon
- **Microtexte**: "REPUBLIQUE DU SENEGAL • UN PEUPLE UN BUT UNE FOI" répété
- **Filigrane**: "SENEGAL" en arrière-plan transparent

### 2. Bande d'En-tête
- **Couleur**: Dégradé vert (#2c5530 → #3a6b3e)
- **Contenu**:
  - Emblème du Sénégal dans un cercle blanc
  - "République du Sénégal" en majuscules
  - "CARTE CONSULAIRE D'IDENTITÉ" en sous-titre

### 3. Numéro de Carte
- **Position**: Coin supérieur droit (2mm du haut, 3mm du bord)
- **Style**: Badge rouge (#c41e3a) avec texte blanc
- **Format**: N° XXX/XXXX/XXXX
- **Z-index**: 10 (pour rester au-dessus des autres éléments)

### 4. Zone Photo
- **Dimensions**: 20mm × 25mm
- **Cadre**: Bordure grise avec ombre intérieure
- **Overlay**: Dégradé sombre en bas pour effet de profondeur

### 5. Informations Personnelles
- **Organisation**: Étiquettes alignées à gauche
- **Champs**:
  - Nom (en majuscules)
  - Prénom(s)
  - Né(e) le
  - À (lieu de naissance)
  - Nationalité
  - Délivrée le
  - Expire le

### 6. Zone Inférieure
- **Signature du Consul Général**:
  - Position: Centrée à gauche
  - Largeur: 30mm
  - Hauteur ligne: 5mm
  - Taille signature: max 4mm de hauteur
  - Label: "Le Consul Général" (3pt)
- **Éléments de sécurité** (à droite):
  - QR Code (7mm × 7mm) - Vérification numérique
  - Hologramme avec drapeau du Sénégal et effet shimmer
- **Numéro de série**: En bas à gauche (SN00000001)

## 🔄 Design du Verso

### 1. En-tête
- **Couleur**: Dégradé rouge (#c41e3a → #d63447)
- **Texte**: "Consulat Général du Sénégal"

### 2. Instructions Importantes
- Cadre gris clair avec instructions d'utilisation
- Police de 4pt pour une lisibilité optimale

### 3. Informations d'Urgence
- **Bloc 1**: Numéros de contact
  - Consulat: +221 33 XXX XX XX
  - Urgences 24/7: +221 77 XXX XX XX
- **Bloc 2**: Informations médicales
  - Code Citoyen
  - Groupe sanguin

### 4. Zone MRZ (Machine Readable Zone)
- **Format**: Standard ICAO Doc 9303
- **Lignes**: 2 lignes de caractères OCR-B
- **Contenu**: Données encodées pour lecture automatique

### 5. Bande de Sécurité
- **Position**: Bas de la carte
- **Motif**: Alternance vert/rouge (2mm chacun)

## 🔐 Éléments de Sécurité

1. **Visuels**
   - Motifs guillochés complexes
   - Microtexte répétitif
   - Filigrane transparent
   - Hologramme avec drapeau national animé
   - Signature officielle du Consul

2. **Physiques**
   - QR Code pour vérification (avec gestion multi-chemins)
   - Numéro de série unique
   - Zone MRZ standardisée

3. **Impression**
   - Optimisé pour impression haute résolution
   - Couleurs calibrées pour reproduction fidèle

## 🖨️ Instructions d'Impression

### Paramètres Recommandés
- **Résolution**: 300 DPI minimum
- **Papier**: Cartonné 280g/m² ou PVC
- **Finition**: Laminage mat ou brillant recommandé

### Panneau de Contrôle
Le panneau de contrôle d'impression affiche:
- Numéro de carte
- Nom du titulaire
- Statut de la carte
- Temps restant avant expiration

## 📱 Compatibilité

- **Navigateurs**: Chrome, Firefox, Safari, Edge
- **Impression**: Compatible avec toutes les imprimantes modernes
- **Format**: A4 avec marges de 10mm

## 🔄 Améliorations V2.2

1. **Numéro de carte repositionné** en haut à droite (2mm du haut)
2. **Signature optimisée** pour ne pas dépasser:
   - Largeur réduite à 30mm
   - Hauteur maximale: 4mm
   - Overflow: hidden pour éviter les débordements
3. **Dates de validité intégrées** dans les informations personnelles
4. **Layout équilibré** avec signature en bas et sécurité à droite

## 🛡️ Sécurité et Conformité

La carte respecte les standards internationaux:
- ISO/IEC 7810 pour les dimensions
- ICAO Doc 9303 pour la zone MRZ
- Éléments anti-contrefaçon multiples
- Signature officielle pour validation

---

*Document mis à jour le {{ date('d/m/Y') }} - SENID V2.2* 
