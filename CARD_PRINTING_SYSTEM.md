# 🖨️ Système d'Impression de Cartes Consulaires SENID

## Vue d'ensemble

Le système d'impression de cartes consulaires SENID permet de générer des cartes PVC au format standard (86mm x 54mm) avec un design professionnel recto-verso conforme aux standards consulaires sénégalais.

## Fonctionnalités

### ✅ Design de Carte Professionnel
- **Format standard**: 86mm x 54mm (format carte de crédit)
- **Recto**: Informations complètes du citoyen avec photo
- **Verso**: Texte légal et zone MRZ (Machine Readable Zone)
- **Éléments de sécurité**: Filigrane, ligne de sécurité, codes QR

### ✅ Intégration Complète
- **Route dédiée**: `/consular-cards/{id}/print-card`
- **Contrôleur**: `ConsularCardController@printCard`
- **Vue optimisée**: `print-card.blade.php`
- **CSS d'impression**: Optimisé pour l'impression physique

## Utilisation

### 1. Accès à l'Impression

L'impression est accessible depuis plusieurs endroits :

#### Via la Vue Détaillée
```
/consular-cards/{id} → Bouton "Imprimer la carte"
```

#### Via la File d'Impression
```
/consular-cards/print/queue → Bouton "Imprimer" pour chaque carte
```

### 2. Conditions d'Accès

Le bouton d'impression n'apparaît que pour les cartes avec les statuts :
- ✅ `approved` (Approuvée)
- ✅ `printed` (Imprimée)
- ✅ `delivered` (Livrée)

### 3. Processus d'Impression

1. **Clic sur "Imprimer la carte"**
2. **Ouverture dans un nouvel onglet**
3. **Prévisualisation recto-verso**
4. **Contrôles d'impression intégrés**
5. **Impression physique**

## Structure de la Carte

### 🎨 RECTO

```
┌─────────────────────────────────────────────────────────────┐
│ 🇸🇳    RÉPUBLIQUE DU SÉNÉGAL           CONSULAT GÉNÉRAL    │
│      UN PEUPLE - UN BUT - UNE FOI      DU SÉNÉGAL         │
│      CARTE CONSULAIRE D'IDENTITÉ       N° PAR/0081/2025   │
├─────────────────────────────────────────────────────────────┤
│ [PHOTO]  Prénom: DAOUDA                                    │
│          Nom: FALL                                         │
│          Naissance: 09/08/1990 à DAKAR                    │
│          Nationalité: Sénégalaise                         │
│          Profession: Développeur                          │
│          Adresse: 123 Rue Example                         │
│          Délivrée le: 27/05/2025                          │
│          Expire le: 27/05/2030                            │
├─────────────────────────────────────────────────────────────┤
│ [QR CODE]                              [SCEAU CONSULAT]    │
└─────────────────────────────────────────────────────────────┘
```

### 🎨 VERSO

```
┌─────────────────────────────────────────────────────────────┐
│ Cette carte consulaire est délivrée exclusivement aux      │
│ Sénégalais établis ou séjournant à l'étranger. Son        │
│ titulaire est tenu de signaler au Consulat tout           │
│ changement d'adresse ou de résidence. En cas de perte     │
│ ou de vol, le titulaire est invité à en faire             │
│ immédiatement déclaration aux autorités de police         │
│ locales. Cette carte est valable uniquement avec une      │
│ pièce d'identité officielle.                              │
├─────────────────────────────────────────────────────────────┤
│ ┌─────────────────────────────────────────────────────────┐ │
│ │ P<SEN000000077PAR00812025250527250528370               │ │
│ │ PAR/0081/2025<<<<<<<<<<<<<<<<<<<<<                     │ │
│ └─────────────────────────────────────────────────────────┘ │
│                                            SNPAR0081       │
└─────────────────────────────────────────────────────────────┘
```

## Éléments Techniques

### 🔧 CSS d'Impression

```css
@page {
    size: A4;
    margin: 10mm;
}

.carte-recto, .carte-verso {
    width: 86mm;
    height: 54mm;
    /* Styles optimisés pour impression */
}
```

### 🔧 Éléments de Sécurité

1. **Filigrane**: "RÉPUBLIQUE DU SÉNÉGAL" en arrière-plan
2. **Ligne de sécurité**: Gradient aux couleurs nationales
3. **QR Code**: Données de vérification encodées
4. **MRZ**: Zone de lecture machine standardisée

### 🔧 Gestion des Images

- **Photo citoyen**: Redimensionnée automatiquement (20mm x 16mm)
- **Drapeau**: `/assets/img/icons/misc/senegal-flag.png`
- **Sceau**: `/assets/img/logosn.png`
- **QR Code**: Généré dynamiquement si disponible

## Configuration

### Variables Dynamiques

```php
// Données injectées dans la vue
$consularCard->card_number        // Numéro de carte
$consularCard->citizen->*         // Informations citoyen
$consularCard->issue_date         // Date d'émission
$consularCard->expiry_date        // Date d'expiration
$consularCard->mrz_data          // Données MRZ
$qrData                          // Données QR encodées
```

### Personnalisation

Pour personnaliser le design :

1. **Modifier** `resources/views/consular-cards/print-card.blade.php`
2. **Ajuster** les styles CSS dans la section `<style>`
3. **Tester** l'impression avec différents navigateurs

## Compatibilité

### ✅ Navigateurs Supportés
- Chrome/Chromium (Recommandé)
- Firefox
- Safari
- Edge

### ✅ Formats d'Impression
- **A4**: Recommandé pour prévisualisation
- **Cartes PVC**: 86mm x 54mm
- **PDF**: Export possible via navigateur

## Workflow d'Impression

```mermaid
graph TD
    A[Carte Approuvée] --> B[Accès Impression]
    B --> C[Génération Vue]
    C --> D[Prévisualisation]
    D --> E[Impression Physique]
    E --> F[Marquage 'Imprimée']
```

## Sécurité

### 🔒 Contrôles d'Accès
- Seules les cartes approuvées peuvent être imprimées
- Authentification utilisateur requise
- Logs d'impression automatiques

### 🔒 Intégrité des Données
- Validation des données avant impression
- Gestion des images manquantes
- Fallbacks pour les champs vides

## Maintenance

### 📋 Vérifications Régulières
1. **Images**: Vérifier la disponibilité des assets
2. **Fonts**: S'assurer de la compatibilité des polices
3. **Impression**: Tester sur différentes imprimantes
4. **Qualité**: Contrôler la résolution et les couleurs

### 📋 Dépannage

| Problème | Solution |
|----------|----------|
| Image manquante | Vérifier le chemin dans `/public/assets/img/` |
| Mise en page cassée | Vérifier les styles CSS d'impression |
| QR Code absent | Vérifier la génération dans le contrôleur |
| Texte coupé | Ajuster les tailles de police |

## Améliorations Futures

### 🚀 Fonctionnalités Prévues
- [ ] Export PDF automatique
- [ ] Impression par lot
- [ ] Templates personnalisables
- [ ] Intégration imprimante directe
- [ ] Codes-barres additionnels
- [ ] Signatures numériques

---

**Développé pour SENID - Système de Gestion Consulaire Sénégalaise**  
*Version 1.0 - Mai 2025* 
