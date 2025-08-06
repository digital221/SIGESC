<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acte de Naissance Officiel - {{ $birth_record->prenom_enfant }} {{ $birth_record->nom_enfant }}</title>
    <style>
        @page {
            margin: 15mm;
            size: A4 portrait;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: url('{{ $background_path }}') no-repeat center center;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        
        .certificate-container {
            width: 100%;
            min-height: 100vh;
            position: relative;
            padding: 20px;
            box-sizing: border-box;
        }
        
        .security-border {
            position: absolute;
            top: 5mm;
            left: 5mm;
            right: 5mm;
            bottom: 5mm;
            border: 3px solid #1e3a8a;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.95);
        }
        
        .microtext {
            position: absolute;
            top: 8mm;
            left: 8mm;
            right: 8mm;
            font-size: 4px;
            color: #e5e7eb;
            line-height: 1;
            word-wrap: break-word;
            z-index: 1;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            z-index: 10;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
        }
        
        .country-name {
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 5px;
        }
        
        .ministry-name {
            font-size: 14px;
            color: #374151;
            margin-bottom: 20px;
        }
        
        .document-title {
            font-size: 24px;
            font-weight: bold;
            color: #dc2626;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 3px solid #dc2626;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .document-number {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 30px;
        }
        
        .content {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.9);
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            font-weight: bold;
            color: #374151;
            padding: 8px 15px 8px 0;
            width: 35%;
            vertical-align: top;
        }
        
        .info-value {
            display: table-cell;
            color: #000;
            padding: 8px 0;
            vertical-align: top;
        }
        
        .highlight {
            background: #fef3c7;
            padding: 2px 4px;
            border-radius: 3px;
        }
        
        .signature-section {
            margin-top: 40px;
            display: table;
            width: 100%;
        }
        
        .signature-left, .signature-right {
            display: table-cell;
            width: 45%;
            vertical-align: top;
            text-align: center;
        }
        
        .signature-space {
            height: 80px;
            border-bottom: 1px solid #000;
            margin-bottom: 10px;
        }
        
        .qr-section {
            position: absolute;
            bottom: 20mm;
            right: 20mm;
            text-align: center;
            z-index: 10;
        }
        
        .qr-code {
            width: 80px;
            height: 80px;
            margin-bottom: 5px;
        }
        
        .qr-text {
            font-size: 8px;
            color: #6b7280;
            line-height: 1.2;
        }
        
        .footer {
            position: absolute;
            bottom: 10mm;
            left: 20mm;
            right: 20mm;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
            z-index: 10;
        }
        
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72px;
            color: rgba(220, 38, 38, 0.1);
            font-weight: bold;
            z-index: 5;
            pointer-events: none;
        }
        
        .security-features {
            position: absolute;
            top: 15mm;
            right: 15mm;
            font-size: 6px;
            color: #d1d5db;
            z-index: 2;
        }
        
        @media print {
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <!-- Security Border -->
        <div class="security-border"></div>
        
        <!-- Microtext Security Feature -->
        <div class="microtext">{{ $security_features['microtext'] }}</div>
        
        <!-- Watermark -->
        <div class="watermark">{{ $watermark }}</div>
        
        <!-- Security Features -->
        <div class="security-features">
            REF: {{ $security_features['reference_code'] }}<br>
            GEN: {{ $generation_date->format('YmdHis') }}
        </div>
        
        <!-- Header -->
        <div class="header">
            @if(file_exists($logo_path))
                <img src="{{ $logo_path }}" alt="Logo Sénégal" class="logo">
            @endif
            
            <div class="country-name">RÉPUBLIQUE DU SÉNÉGAL</div>
            <div class="ministry-name">Ministère des Affaires Étrangères et des Sénégalais de l'Extérieur</div>
            <div class="document-title">Acte de Naissance</div>
            <div class="document-number">N° {{ $document_number }}</div>
        </div>
        
        <!-- Content -->
        <div class="content">
            <!-- Registry Information -->
            <div class="section">
                <div class="section-title">Informations du Registre</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Référence du Registre :</div>
                        <div class="info-value highlight">{{ $birth_record->registre_reference }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Année du Registre :</div>
                        <div class="info-value">{{ $birth_record->annee_registre }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Numéro du Registre :</div>
                        <div class="info-value">{{ $birth_record->numero_registre }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Child Information -->
            <div class="section">
                <div class="section-title">Identité de l'Enfant</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Prénom :</div>
                        <div class="info-value highlight">{{ strtoupper($birth_record->prenom_enfant) }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Nom :</div>
                        <div class="info-value highlight">{{ strtoupper($birth_record->nom_enfant) }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Date de Naissance :</div>
                        <div class="info-value">{{ $birth_record->date_naissance ? $birth_record->date_naissance->format('d/m/Y') : 'Non renseignée' }}</div>
                    </div>
                    @if($birth_record->heure_naissance)
                    <div class="info-row">
                        <div class="info-label">Heure de Naissance :</div>
                        <div class="info-value">{{ $birth_record->heure_naissance }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">Sexe :</div>
                        <div class="info-value">{{ ucfirst($birth_record->sexe ?? 'Non renseigné') }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Lieu de Naissance :</div>
                        <div class="info-value">{{ $birth_record->lieu_naissance ?? 'Non renseigné' }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Parents Information -->
            <div class="section">
                <div class="section-title">Filiation</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Mère :</div>
                        <div class="info-value">
                            @if($birth_record->prenom_mere && $birth_record->nom_mere)
                                {{ $birth_record->prenom_mere }} {{ strtoupper($birth_record->nom_mere) }}
                            @else
                                Non renseignée
                            @endif
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Père :</div>
                        <div class="info-value">
                            @if($birth_record->prenom_pere && $birth_record->nom_pere)
                                {{ $birth_record->prenom_pere }} {{ strtoupper($birth_record->nom_pere) }}
                            @else
                                Non renseigné
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Geographic Information -->
            @if($birth_record->centre || $birth_record->commune || $birth_record->ville || $birth_record->region)
            <div class="section">
                <div class="section-title">Informations Géographiques</div>
                <div class="info-grid">
                    @if($birth_record->centre)
                    <div class="info-row">
                        <div class="info-label">Centre d'État Civil :</div>
                        <div class="info-value">{{ $birth_record->centre }}</div>
                    </div>
                    @endif
                    @if($birth_record->commune)
                    <div class="info-row">
                        <div class="info-label">Commune :</div>
                        <div class="info-value">{{ $birth_record->commune }}</div>
                    </div>
                    @endif
                    @if($birth_record->ville)
                    <div class="info-row">
                        <div class="info-label">Ville :</div>
                        <div class="info-value">{{ $birth_record->ville }}</div>
                    </div>
                    @endif
                    @if($birth_record->region)
                    <div class="info-row">
                        <div class="info-label">Région :</div>
                        <div class="info-value">{{ $birth_record->region }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
            
            <!-- Validation Information -->
            <div class="section">
                <div class="section-title">Validation</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Statut :</div>
                        <div class="info-value highlight">{{ strtoupper($birth_record->statut) }}</div>
                    </div>
                    @if($birth_record->valide_le)
                    <div class="info-row">
                        <div class="info-label">Validé le :</div>
                        <div class="info-value">{{ $birth_record->valide_le->format('d/m/Y à H:i') }}</div>
                    </div>
                    @endif
                    @if($birth_record->validePar)
                    <div class="info-row">
                        <div class="info-label">Validé par :</div>
                        <div class="info-value">{{ $birth_record->validePar->name }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">Créé le :</div>
                        <div class="info-value">{{ $birth_record->created_at->format('d/m/Y à H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-left">
                <div>L'Officier d'État Civil</div>
                <div class="signature-space"></div>
                <div>Nom et Signature</div>
            </div>
            <div style="display: table-cell; width: 10%;"></div>
            <div class="signature-right">
                <div>Le {{ $generation_time }}</div>
                @if(file_exists($seal_path))
                    <img src="{{ $seal_path }}" alt="Sceau" style="width: 60px; height: 60px; margin: 10px 0;">
                @else
                    <div class="signature-space"></div>
                @endif
                <div>Cachet Officiel</div>
            </div>
        </div>
        
        <!-- QR Code Section -->
        <div class="qr-section">
            <img src="{{ $qr_code['base64'] }}" alt="QR Code" class="qr-code">
            <div class="qr-text">
                Vérification en ligne<br>
                {{ $qr_code['verification_url'] }}
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            {{ $footer_text }}<br>
            <strong>SIGESC</strong> - Système Intégré de Gestion des Services Consulaires<br>
            Document généré le {{ $generation_time }} - Référence: {{ $document_number }}
        </div>
    </div>
</body>
</html>
