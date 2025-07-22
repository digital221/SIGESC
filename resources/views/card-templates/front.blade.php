<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carte Consulaire - Recto</title>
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
        
        .card-header {
            background: linear-gradient(135deg, {{ $colors['primary'] }} 0%, #1e40af 100%);
            color: white;
            padding: 8px 12px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M20 20c0-11.046-8.954-20-20-20s-20 8.954-20 20 8.954 20 20 20 20-8.954 20-20zm-30 0c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10-10-4.477-10-10z'/%3E%3C/g%3E%3C/svg%3E") repeat;
            z-index: 0;
        }
        
        .card-header h1 {
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 2px;
            position: relative;
            z-index: 1;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }
        
        .card-header h2 {
            font-size: 9px;
            font-weight: 600;
            position: relative;
            z-index: 1;
            opacity: 0.95;
        }
        
        .card-body {
            padding: 8px 10px;
            display: flex;
            gap: 8px;
            height: calc(100% - 45px);
        }
        
        .photo-section {
            width: 28mm;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .photo-placeholder {
            width: 25mm;
            height: 32mm;
            background: linear-gradient(145deg, #f8fafc, #e2e8f0);
            border: 2px solid {{ $colors['border'] }};
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 8px;
            font-weight: 500;
            text-align: center;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.06);
        }
        
        .info-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .personal-info {
            flex: 1;
        }
        
        .info-row {
            margin-bottom: 3px;
            display: flex;
            align-items: center;
        }
        
        .info-label {
            font-size: 7px;
            font-weight: 600;
            color: {{ $colors['primary'] }};
            min-width: 18mm;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .info-value {
            font-size: 8px;
            font-weight: 500;
            color: {{ $colors['text'] }};
            flex: 1;
        }
        
        .card-number {
            background: linear-gradient(90deg, {{ $colors['accent'] }}, #fbbf24);
            color: white;
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 7px;
            font-weight: 700;
            text-align: center;
            margin-top: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .security-features {
            position: absolute;
            bottom: 4px;
            right: 6px;
            display: flex;
            gap: 4px;
            align-items: center;
        }
        
        .qr-code {
            width: 12mm;
            height: 12mm;
            background: #000;
            border-radius: 2px;
            position: relative;
            overflow: hidden;
        }
        
        .qr-code::after {
            content: 'QR';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 6px;
            font-weight: 700;
        }
        
        .hologram {
            width: 8mm;
            height: 8mm;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
            border-radius: 50%;
            opacity: 0.8;
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }
        
        .validity-dates {
            position: absolute;
            bottom: 2px;
            left: 6px;
            font-size: 6px;
            color: #6b7280;
            line-height: 1.2;
        }
        
        .microtext {
            position: absolute;
            top: 2px;
            right: 4px;
            font-size: 4px;
            color: rgba(0, 0, 0, 0.3);
            transform: rotate(90deg);
            transform-origin: center;
        }
        
        /* Sécurité - Filigrane */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 24px;
            color: rgba(30, 58, 138, 0.05);
            font-weight: 900;
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <!-- Filigrane de sécurité -->
        <div class="watermark">SENEGAL</div>
        
        <!-- Micro-texte de sécurité -->
        <div class="microtext">SECURE•DOCUMENT•SENEGAL•CONSULAT</div>
        
        <!-- En-tête -->
        <div class="card-header">
            <h1>RÉPUBLIQUE DU SÉNÉGAL</h1>
            <h2>CARTE CONSULAIRE</h2>
        </div>
        
        <!-- Corps de la carte -->
        <div class="card-body">
            <!-- Section photo -->
            <div class="photo-section">
                <div class="photo-placeholder">
                    @if($citizen->photo_path)
                        <img src="{{ asset($citizen->photo_path) }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                    @else
                        PHOTO<br>OFFICIELLE
                    @endif
                </div>
            </div>
            
            <!-- Section informations -->
            <div class="info-section">
                <div class="personal-info">
                    <div class="info-row">
                        <span class="info-label">Nom:</span>
                        <span class="info-value">{{ strtoupper($citizen->last_name) }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Prénom:</span>
                        <span class="info-value">{{ $citizen->first_name }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Né(e) le:</span>
                        <span class="info-value">{{ $citizen->date_of_birth?->format('d/m/Y') }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">À:</span>
                        <span class="info-value">{{ $citizen->place_of_birth }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Nationalité:</span>
                        <span class="info-value">{{ $citizen->nationality ?? 'Sénégalaise' }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Sexe:</span>
                        <span class="info-value">{{ $citizen->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
                    </div>
                </div>
                
                <!-- Numéro de carte -->
                <div class="card-number">
                    N° {{ $card->card_number }}
                </div>
            </div>
        </div>
        
        <!-- Éléments de sécurité -->
        <div class="security-features">
            <div class="qr-code"></div>
            <div class="hologram"></div>
        </div>
        
        <!-- Dates de validité -->
        <div class="validity-dates">
            Émise: {{ $card->issued_at?->format('d/m/Y') }}<br>
            Expire: {{ $card->expires_at?->format('d/m/Y') }}
        </div>
    </div>
</body>
</html>
