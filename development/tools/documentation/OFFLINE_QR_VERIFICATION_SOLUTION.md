# Solutions de Vérification Offline des QR Codes

## Contexte
Actuellement, les QR codes des cartes consulaires contiennent une URL qui redirige vers l'application en ligne. Pour permettre une vérification hors ligne, voici plusieurs solutions possibles.

## Solution 1: QR Code avec Données Complètes (Recommandée)

### Principe
Encoder toutes les informations nécessaires directement dans le QR code avec une signature cryptographique.

### Structure des données
```json
{
  "v": 1,                              // Version du format
  "type": "CC",                        // Consular Card
  "card": "CSCASA/1243/2025",         // Numéro de carte
  "citizen": {
    "name": "Jean DUPONT",
    "dob": "1990-01-15",              // Date de naissance
    "passport": "A123456789",
    "photo_hash": "a7b9c3..."         // Hash de la photo
  },
  "validity": {
    "issued": "2025-01-01",
    "expires": "2030-01-01"
  },
  "signature": "RSA_signature_here"   // Signature numérique
}
```

### Avantages
- Vérification complètement offline
- Données tamponnées cryptographiquement
- Impossible à falsifier sans la clé privée

### Implémentation
1. Générer une paire de clés RSA pour le consulat
2. Signer les données avec la clé privée
3. Distribuer la clé publique aux vérificateurs

## Solution 2: Application Mobile de Vérification

### Fonctionnalités
1. **Mode Online**: Vérification en temps réel via API
2. **Mode Offline**: 
   - Base de données locale synchronisée
   - Vérification de la signature cryptographique
   - Cache des cartes récemment vérifiées

### Architecture
```
┌─────────────────┐     ┌──────────────────┐
│  QR Code Scan   │────▶│ Verification App │
└─────────────────┘     └──────────────────┘
                               │
                    ┌──────────┴──────────┐
                    │                     │
              ┌─────▼─────┐        ┌─────▼─────┐
              │  Online   │        │  Offline  │
              │   Mode    │        │   Mode    │
              └─────┬─────┘        └─────┬─────┘
                    │                     │
              ┌─────▼─────┐        ┌─────▼─────┐
              │    API    │        │Local DB & │
              │  Server   │        │Crypto Check│
              └───────────┘        └───────────┘
```

## Solution 3: Format de Données Hybride

### Structure QR Code
```
SENID://CC/CSCASA/1243/2025?
data=eyJuYW1lIjoiSmVhbiBEVVBPTlQi...&
sig=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8...&
url=https://senid.sn/v/c/CSCASA/1243/2025
```

### Composants
1. **Protocole**: `SENID://` pour identification
2. **Type**: `CC` (Carte Consulaire)
3. **Identifiant**: Numéro de carte
4. **Données**: Encodées en Base64
5. **Signature**: Signature RSA
6. **URL**: Lien de secours pour vérification online

## Solution 4: Blockchain Locale

### Concept
- Chaîne de blocs légère stockée localement
- Chaque carte est un bloc signé
- Synchronisation périodique avec le serveur

### Avantages
- Historique immuable
- Vérification de l'intégrité
- Fonctionne offline après sync initiale

## Implémentation Technique Recommandée

### 1. Modification du QRCodeService
```php
class SecureQRCodeService extends QRCodeService
{
    private $privateKey;
    private $publicKey;
    
    public function generateSecureQR($consularCard)
    {
        $data = [
            'v' => 1,
            'type' => 'CC',
            'card' => $consularCard->card_number,
            'citizen' => [
                'name' => $consularCard->citizen->full_name,
                'dob' => $consularCard->citizen->date_of_birth,
                'passport' => $consularCard->citizen->passport_number,
                'photo_hash' => hash('sha256', $consularCard->citizen->photo_path)
            ],
            'validity' => [
                'issued' => $consularCard->issue_date,
                'expires' => $consularCard->expiry_date
            ],
            'consulate' => [
                'code' => 'CSCASA',
                'name' => 'Consulat du Sénégal à Casablanca'
            ]
        ];
        
        // Signer les données
        $dataString = json_encode($data);
        openssl_sign($dataString, $signature, $this->privateKey, OPENSSL_ALGO_SHA256);
        
        $data['signature'] = base64_encode($signature);
        
        return $this->generate(json_encode($data));
    }
}
```

### 2. Application de Vérification (React Native)
```javascript
// VerificationApp.js
import CryptoJS from 'crypto-js';
import { RSA } from 'react-native-rsa';

class OfflineVerifier {
    constructor(publicKey) {
        this.publicKey = publicKey;
        this.rsa = new RSA();
    }
    
    async verifyCard(qrData) {
        try {
            const data = JSON.parse(qrData);
            const { signature, ...cardData } = data;
            
            // Vérifier la signature
            const isValid = await this.rsa.verify(
                JSON.stringify(cardData),
                signature,
                this.publicKey
            );
            
            if (!isValid) {
                return { valid: false, reason: 'Signature invalide' };
            }
            
            // Vérifier la validité
            const now = new Date();
            const expires = new Date(data.validity.expires);
            
            if (now > expires) {
                return { valid: false, reason: 'Carte expirée' };
            }
            
            return {
                valid: true,
                data: cardData,
                verifiedAt: now.toISOString()
            };
            
        } catch (error) {
            return { valid: false, reason: 'Format invalide' };
        }
    }
}
```

### 3. Format de Données Compact
Pour limiter la taille du QR code :
```
SN|CC|CSCASA/1243/2025|DUPONT,Jean|1990-01-15|A123456789|2025-01-01|2030-01-01|SHA256_SIGNATURE
```

## Sécurité

### Mesures de Protection
1. **Clés Asymétriques**: RSA 2048 bits minimum
2. **Rotation des Clés**: Renouvellement annuel
3. **Hash de Photo**: Permet de vérifier l'authenticité sans stocker l'image
4. **Horodatage**: Inclure la date/heure de génération
5. **Numéro de Série Unique**: Éviter les duplications

### Distribution des Clés Publiques
1. Application mobile officielle
2. Site web sécurisé (HTTPS)
3. Certificats X.509
4. API publique pour récupération

## Avantages de la Solution Offline

1. **Disponibilité**: Fonctionne sans connexion internet
2. **Rapidité**: Vérification instantanée
3. **Confidentialité**: Pas de transmission de données
4. **Résilience**: Fonctionne même si le serveur est down
5. **Économie**: Pas de coûts de données mobiles

## Cas d'Usage

### 1. Contrôle aux Frontières
- Scanner rapide sans connexion
- Vérification de l'authenticité
- Détection des documents expirés

### 2. Services Consulaires
- Vérification lors des rendez-vous
- Validation pour services administratifs

### 3. Forces de l'Ordre
- Contrôles d'identité
- Vérification sur le terrain

## Recommandations

1. **Phase 1**: Implémenter le QR code sécurisé avec signature
2. **Phase 2**: Développer l'application mobile de vérification
3. **Phase 3**: Former les utilisateurs (police, douanes, etc.)
4. **Phase 4**: Déployer progressivement avec période de transition

## Conclusion

La solution recommandée combine :
- QR codes auto-suffisants avec données signées
- Application mobile avec mode offline
- Possibilité de vérification online comme backup
- Format standardisé et évolutif

Cela garantit une vérification fiable et sécurisée, même dans les zones sans connexion internet. 
