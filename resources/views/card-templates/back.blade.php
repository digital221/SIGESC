<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carte Consulaire - Verso</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        .card {
            width: 85.6mm;
            height: 53.98mm;
            background: {{ $colors['background'] }};
            border: 1px solid {{ $colors['border'] }};
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .security-strip {
            height: 8mm;
            background: linear-gradient(90deg, {{ $colors['accent'] }}, #fbbf24, {{ $colors['accent'] }});
            position: relative;
            overflow: hidden;
        }
        
        .security-strip::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 200%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: securitySweep 4s infinite;
        }
        
        @keyframes securitySweep {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .card-content {
            padding: 6mm 4mm;
            height: calc(100% - 8mm);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .consulate-info {
            text-align: center;
            margin-bottom: 4mm;
        }
        
        .consulate-title {
            font-size: 10px;
            font-weight: 700;
            color: {{ $colors['primary'] }};
            margin-bottom: 2mm;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .consulate-details {
            font-size: 7px;
            color: {{ $colors['text'] }};
            line-height: 1.4;
        }
        
        .services-section {
            flex: 1;
            display: flex;
            gap: 3mm;
        }
        
        .services-column {
            flex: 1;
        }
        
        .services-title {
            font-size: 8px;
            font-weight: 700;
            color: {{ $colors['primary'] }};
            margin-bottom: 2mm;
            text-transform: uppercase;
            border-bottom: 1px solid {{ $colors['border'] }};
            padding-bottom: 1mm;
        }
        
        .service-item {
            font-size: 6px;
            color: {{ $colors['text'] }};
            margin-bottom: 1mm;
            display: flex;
            align-items: flex-start;
            line-height: 1.3;
        }
        
        .service-bullet {
            color: {{ $colors['accent'] }};
            margin-right: 2mm;
            font-weight: 700;
        }
        
        .emergency-section {
            background: linear-gradient(135deg, #fee2e2, #fef3c7);
            border: 1px solid #fbbf24;
            border-radius: 4px;
            padding: 2mm;
            margin: 2mm 0;
        }
        
        .emergency-title {
            font-size: 7px;
            font-weight: 700;
            color: #dc2626;
            margin-bottom: 1mm;
            text-transform: uppercase;
        }
        
        .emergency-text {
            font-size: 6px;
            color: #7c2d12;
            line-height: 1.3;
        }
        
        .bottom-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 2mm;
        }
        
        .signature-area {
            width: 20mm;
            height: 12mm;
            border: 1px dashed {{ $colors['border'] }};
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5px;
            color: #9ca3af;
            text-align: center;
            background: linear-gradient(145deg, #f9fafb, #f3f4f6);
        }
        
        .security-info {
            text-align: right;
            font-size: 5px;
            color: #6b7280;
            line-height: 1.2;
        }
        
        .magnetic-strip {
            position: absolute;
            bottom: 8mm;
            left: 0;
            right: 0;
            height: 6mm;
            background: linear-gradient(90deg, #1f2937, #374151, #1f2937);
            border-top: 1px solid #4b5563;
            border-bottom: 1px solid #4b5563;
        }
        
        .magnetic-strip::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            height: 2px;
            background: repeating-linear-gradient(
                90deg,
                #6b7280 0px,
                #6b7280 2px,
                transparent 2px,
                transparent 4px
            );
        }
        
        .holographic-element {
            position: absolute;
            top: 2mm;
            right: 2mm;
            width: 8mm;
            height: 8mm;
            background: conic-gradient(from 0deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #ff6b6b);
            border-radius: 50%;
            opacity: 0.7;
            animation: rotate 8s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .microtext-security {
            position: absolute;
            bottom: 1mm;
            left: 50%;
            transform: translateX(-50%);
            font-size: 3px;
            color: rgba(220, 38, 38, 0.6);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
        }
        
        .watermark-back {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
            font-size: 20px;
            color: rgba(30, 58, 138, 0.03);
            font-weight: 900;
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <!-- Filigrane de sécurité -->
        <div class="watermark-back">CONSULAT</div>
        
        <!-- Élément holographique -->
        <div class="holographic-element"></div>
        
        <!-- Bande de sécurité supérieure -->
        <div class="security-strip"></div>
        
        <!-- Contenu principal -->
        <div class="card-content">
            <!-- Informations du consulat -->
            <div class="consulate-info">
                <div class="consulate-title">Consulat Général du Sénégal</div>
                <div class="consulate-details">
                    {{ config('app.consulate.address', 'Adresse du Consulat') }}<br>
                    Tél: {{ config('app.consulate.phone', '+1 (XXX) XXX-XXXX') }}<br>
                    Email: {{ config('app.consulate.email', 'contact@consulat-senegal.org') }}
                </div>
            </div>
            
            <!-- Section services -->
            <div class="services-section">
                <div class="services-column">
                    <div class="services-title">Services Consulaires</div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>Légalisation documents</span>
                    </div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>Certificats consulaires</span>
                    </div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>Passeports & visas</span>
                    </div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>État civil</span>
                    </div>
                </div>
                
                <div class="services-column">
                    <div class="services-title">Assistance</div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>Aide aux ressortissants</span>
                    </div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>Urgences consulaires</span>
                    </div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>Rapatriements</span>
                    </div>
                    <div class="service-item">
                        <span class="service-bullet">•</span>
                        <span>Protection juridique</span>
                    </div>
                </div>
            </div>
            
            <!-- Section urgence -->
            <div class="emergency-section">
                <div class="emergency-title">🚨 Numéro d'urgence</div>
                <div class="emergency-text">
                    En cas d'urgence consulaire, contactez le:<br>
                    <strong>{{ config('app.consulate.emergency', '+1 (XXX) XXX-XXXX') }}</strong> (24h/24)
                </div>
            </div>
        </div>
        
        <!-- Bande magnétique -->
        <div class="magnetic-strip"></div>
        
        <!-- Section inférieure -->
        <div class="bottom-section">
            <div class="signature-area">
                SIGNATURE<br>& CACHET
            </div>
            
            <div class="security-info">
                N° Série: {{ $card->serial_number ?? 'SN' . str_pad($card->id, 6, '0', STR_PAD_LEFT) }}<br>
                Version: {{ $card->version ?? '1.0' }}<br>
                Émise: {{ $card->issued_at?->format('d/m/Y') }}
            </div>
        </div>
        
        <!-- Micro-texte de sécurité -->
        <div class="microtext-security">
            Document officiel sécurisé - Reproduction interdite - République du Sénégal
        </div>
    </div>
</body>
</html>
