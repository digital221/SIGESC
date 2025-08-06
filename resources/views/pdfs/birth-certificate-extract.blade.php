<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extrait d'Acte de Naissance - {{ $birth_record->prenom_enfant }} {{ $birth_record->nom_enfant }}</title>
    <style>
        @page {
            margin: 20mm;
            size: A4 portrait;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        
        .extract-container {
            width: 100%;
            min-height: 100vh;
            position: relative;
            padding: 15px;
            box-sizing: border-box;
            border: 2px solid #1e3a8a;
            border-radius: 8px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 10px;
        }
        
        .country-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 3px;
        }
        
        .ministry-name {
            font-size: 12px;
            color: #374151;
            margin-bottom: 15px;
        }
        
        .document-title {
            font-size: 20px;
            font-weight: bold;
            color: #dc2626;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .document-subtitle {
            font-size: 14px;
            color: #6b7280;
            font-style: italic;
        }
        
        .document-number {
            font-size: 10px;
            color: #9ca3af;
            margin-top: 10px;
        }
        
        .content {
            background: #fafafa;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            border-left: 4px solid #1e3a8a;
        }
        
        .extract-text {
            font-size: 13px;
            line-height: 1.6;
            text-align: justify;
            margin-bottom: 20px;
        }
        
        .highlight {
            background: #fef3c7;
            padding: 1px 3px;
            border-radius: 2px;
            font-weight: bold;
        }
        
        .details-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .details-row {
            display: table-row;
        }
        
        .details-label {
            display: table-cell;
            font-weight: bold;
            color: #374151;
            padding: 5px 10px 5px 0;
            width: 30%;
            vertical-align: top;
        }
        
        .details-value {
            display: table-cell;
            color: #000;
            padding: 5px 0;
            vertical-align: top;
        }
        
        .copy-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .copy-number {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .copy-date {
            font-size: 11px;
            color: #6b7280;
        }
        
        .verification-section {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .verification-title {
            font-size: 12px;
            font-weight: bold;
            color: #166534;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .qr-container {
            display: table;
            width: 100%;
        }
        
        .qr-left {
            display: table-cell;
            width: 70%;
            vertical-align: middle;
            padding-right: 15px;
        }
        
        .qr-right {
            display: table-cell;
            width: 30%;
            text-align: center;
            vertical-align: middle;
        }
        
        .qr-code {
            width: 70px;
            height: 70px;
            margin-bottom: 5px;
        }
        
        .qr-text {
            font-size: 8px;
            color: #6b7280;
            line-height: 1.2;
        }
        
        .verification-instructions {
            font-size: 10px;
            color: #374151;
            line-height: 1.4;
        }
        
        .footer-section {
            margin-top: 30px;
            display: table;
            width: 100%;
        }
        
        .footer-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }
        
        .footer-right {
            display: table-cell;
            width: 40%;
            text-align: center;
            vertical-align: top;
        }
        
        .signature-area {
            border-bottom: 1px solid #000;
            height: 60px;
            margin-bottom: 8px;
        }
        
        .signature-label {
            font-size: 10px;
            color: #6b7280;
            text-align: center;
        }
        
        .footer {
            position: absolute;
            bottom: 15mm;
            left: 20mm;
            right: 20mm;
            text-align: center;
            font-size: 9px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
        }
        
        .security-line {
            position: absolute;
            bottom: 5mm;
            left: 20mm;
            right: 20mm;
            height: 1px;
            background: repeating-linear-gradient(
                90deg,
                #1e3a8a 0px,
                #1e3a8a 2px,
                transparent 2px,
                transparent 4px
            );
        }
        
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 48px;
            color: rgba(220, 38, 38, 0.08);
            font-weight: bold;
            z-index: 1;
            pointer-events: none;
        }
        
        @media print {
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="extract-container">
        <!-- Watermark -->
        <div class="watermark">EXTRAIT</div>
        
        <!-- Header -->
        <div class="header">
            @if(file_exists($logo_path))
                <img src="{{ $logo_path }}" alt="Logo Sénégal" class="logo">
            @endif
            
            <div class="country-name">RÉPUBLIQUE DU SÉNÉGAL</div>
            <div class="ministry-name">Ministère des Affaires Étrangères et des Sénégalais de l'Extérieur</div>
            <div class="document-title">Extrait d'Acte de Naissance</div>
            <div class="document-subtitle">Copie conforme à l'original</div>
            <div class="document-number">N° {{ $document_number }}</div>
        </div>
        
        <!-- Copy Information -->
        <div class="copy-info">
            <div class="copy-number">COPIE N° {{ $copy_number ?? 1 }}</div>
            <div class="copy-date">Délivrée le {{ $generation_time }}</div>
        </div>
        
        <!-- Content -->
        <div class="content">
            <div class="extract-text">
                L'an <span class="highlight">{{ $birth_record->annee_registre }}</span>, 
                le <span class="highlight">{{ $birth_record->date_naissance ? $birth_record->date_naissance->format('d/m/Y') : '[DATE]' }}</span>
                @if($birth_record->heure_naissance)
                    à <span class="highlight">{{ $birth_record->heure_naissance }}</span>
                @endif
                , est né(e) à <span class="highlight">{{ $birth_record->lieu_naissance ?? '[LIEU]' }}</span>
                
                @if($birth_record->sexe)
                    un {{ $birth_record->sexe === 'masculin' ? 'enfant de sexe masculin' : 'enfant de sexe féminin' }}
                @else
                    un enfant
                @endif
                
                qui a reçu le(s) prénom(s) <span class="highlight">{{ strtoupper($birth_record->prenom_enfant) }}</span>
                et le nom <span class="highlight">{{ strtoupper($birth_record->nom_enfant) }}</span>.
            </div>
            
            <div class="extract-text">
                @if($birth_record->prenom_mere && $birth_record->nom_mere)
                    De <span class="highlight">{{ $birth_record->prenom_mere }} {{ strtoupper($birth_record->nom_mere) }}</span>
                @else
                    De mère non déclarée
                @endif
                
                @if($birth_record->prenom_pere && $birth_record->nom_pere)
                    et de <span class="highlight">{{ $birth_record->prenom_pere }} {{ strtoupper($birth_record->nom_pere) }}</span>.
                @else
                    et de père non déclaré.
                @endif
            </div>
            
            <!-- Additional Details -->
            <div class="details-grid">
                <div class="details-row">
                    <div class="details-label">Registre :</div>
                    <div class="details-value">{{ $birth_record->registre_reference }}</div>
                </div>
                <div class="details-row">
                    <div class="details-label">Numéro :</div>
                    <div class="details-value">{{ $birth_record->numero_registre }}</div>
                </div>
                @if($birth_record->centre)
                <div class="details-row">
                    <div class="details-label">Centre :</div>
                    <div class="details-value">{{ $birth_record->centre }}</div>
                </div>
                @endif
                @if($birth_record->commune)
                <div class="details-row">
                    <div class="details-label">Commune :</div>
                    <div class="details-value">{{ $birth_record->commune }}</div>
                </div>
                @endif
                @if($birth_record->ville)
                <div class="details-row">
                    <div class="details-label">Ville :</div>
                    <div class="details-value">{{ $birth_record->ville }}</div>
                </div>
                @endif
                @if($birth_record->region)
                <div class="details-row">
                    <div class="details-label">Région :</div>
                    <div class="details-value">{{ $birth_record->region }}</div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Verification Section -->
        <div class="verification-section">
            <div class="verification-title">VÉRIFICATION ÉLECTRONIQUE</div>
            <div class="qr-container">
                <div class="qr-left">
                    <div class="verification-instructions">
                        Cet extrait peut être vérifié en ligne en scannant le QR code ci-contre 
                        ou en visitant l'adresse :<br>
                        <strong>{{ $qr_code['verification_url'] }}</strong><br><br>
                        
                        La vérification permet de confirmer l'authenticité de ce document 
                        et d'accéder aux informations officielles de l'acte de naissance.
                    </div>
                </div>
                <div class="qr-right">
                    <img src="{{ $qr_code['base64'] }}" alt="QR Code" class="qr-code">
                    <div class="qr-text">
                        Scanner pour<br>vérifier en ligne
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Section -->
        <div class="footer-section">
            <div class="footer-left">
                <div style="font-size: 11px; margin-bottom: 10px;">
                    <strong>Mentions légales :</strong><br>
                    Cet extrait est conforme à l'acte original conservé dans les registres officiels.
                    Il a la même valeur juridique que l'original pour tous usages administratifs.
                </div>
                
                <div style="font-size: 10px; color: #6b7280;">
                    Statut : <strong>{{ strtoupper($birth_record->statut) }}</strong><br>
                    @if($birth_record->valide_le)
                        Validé le : {{ $birth_record->valide_le->format('d/m/Y') }}<br>
                    @endif
                    Généré le : {{ $generation_time }}
                </div>
            </div>
            
            <div class="footer-right">
                <div style="font-size: 11px; margin-bottom: 10px;">
                    L'Officier d'État Civil
                </div>
                <div class="signature-area"></div>
                <div class="signature-label">Signature et Cachet</div>
                
                @if(file_exists($seal_path))
                    <img src="{{ $seal_path }}" alt="Sceau" style="width: 40px; height: 40px; margin-top: 10px;">
                @endif
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            {{ $footer_text }}<br>
            <strong>SIGESC</strong> - Document généré électroniquement - Référence: {{ $document_number }}
        </div>
        
        <!-- Security Line -->
        <div class="security-line"></div>
    </div>
</body>
</html>
