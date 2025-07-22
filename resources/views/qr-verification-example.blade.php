<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemple de Vérification QR Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }

        .qr-example {
            display: flex;
            gap: 30px;
            align-items: start;
            margin-bottom: 30px;
        }

        .qr-code {
            flex: 0 0 250px;
            text-align: center;
        }

        .qr-code img {
            width: 250px;
            height: 250px;
            border: 2px solid #ddd;
            padding: 10px;
            background: white;
        }

        .qr-content {
            flex: 1;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            white-space: pre-line;
            line-height: 1.6;
        }

        .verification-result {
            margin-top: 30px;
            padding: 20px;
            border-radius: 5px;
        }

        .valid {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .invalid {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .info-box {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .feature-list li:last-child {
            border-bottom: none;
        }

        .feature-list i {
            color: #28a745;
            margin-right: 10px;
        }

        @media (max-width: 768px) {
            .qr-example {
                flex-direction: column;
            }

            .qr-code {
                flex: none;
                margin: 0 auto;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>🇸🇳 Vérification de Carte Consulaire par QR Code</h1>

        <div class="info-box">
            <strong>ℹ️ Information :</strong> Cette solution permet de vérifier l'authenticité d'une carte consulaire
            en scannant simplement le QR code avec n'importe quel appareil photo (smartphone, tablette, etc.)
            sans nécessiter d'application spéciale.
        </div>

        <h2>Exemple de QR Code</h2>
        <div class="qr-example">
            <div class="qr-code">
                <img src="/assets/img/qr-example.png" alt="Exemple QR Code">
                <p><small>Scannez avec n'importe quel appareil</small></p>
            </div>

            <div class="qr-content">=== CARTE CONSULAIRE SÉNÉGAL ===

                NUMÉRO: CSCASA/1243/2025
                NOM: DUPONT Jean
                NÉ(E) LE: 15/01/1990
                À: Dakar
                SEXE: Masculin
                NATIONALITÉ: Sénégalaise
                PASSEPORT: A123456789
                DÉLIVRÉE LE: 01/01/2025
                EXPIRE LE: 01/01/2030
                PAR: Consulat du Sénégal à Casablanca

                CODE VÉRIF: A7B9-C3D5

                === FIN DONNÉES SÉCURISÉES ===</div>
        </div>

        <div class="verification-result valid">
            <h3>✅ Carte Valide</h3>
            <p>Les informations affichées correspondent à une carte consulaire authentique délivrée par le Consulat du
                Sénégal.</p>
            <ul>
                <li><strong>Validité :</strong> La carte est valide jusqu'au 01/01/2030</li>
                <li><strong>Code de vérification :</strong> A7B9-C3D5 (unique pour chaque carte)</li>
                <li><strong>Émetteur :</strong> Consulat du Sénégal à Casablanca</li>
            </ul>
        </div>

        <h2>Avantages de cette Solution</h2>
        <ul class="feature-list">
            <li>
                <i>✓</i> <strong>Aucune application requise :</strong>
                Fonctionne avec n'importe quel lecteur de QR code standard
            </li>
            <li>
                <i>✓</i> <strong>Vérification hors ligne :</strong>
                Toutes les données sont contenues dans le QR code
            </li>
            <li>
                <i>✓</i> <strong>Données lisibles :</strong>
                Format texte clair, pas de JSON complexe
            </li>
            <li>
                <i>✓</i> <strong>Code de vérification unique :</strong>
                Chaque carte a un code unique généré cryptographiquement
            </li>
            <li>
                <i>✓</i> <strong>Compatible universellement :</strong>
                Fonctionne sur iOS, Android, et tout appareil avec caméra
            </li>
            <li>
                <i>✓</i> <strong>Vérification instantanée :</strong>
                Résultat immédiat sans connexion internet
            </li>
        </ul>

        <h2>Comment Vérifier une Carte</h2>
        <ol>
            <li>Ouvrez l'appareil photo de votre téléphone</li>
            <li>Pointez vers le QR code sur la carte consulaire</li>
            <li>Les informations s'affichent automatiquement</li>
            <li>Vérifiez que les données correspondent à la carte physique</li>
            <li>Contrôlez la date d'expiration</li>
        </ol>

        <div class="info-box" style="margin-top: 30px;">
            <strong>🔒 Sécurité :</strong> Le code de vérification est généré à partir d'un algorithme cryptographique
            utilisant les données de la carte et une clé secrète du consulat. Il est impossible de falsifier ce code
            sans accès à la clé privée.
        </div>
    </div>
</body>

</html>
