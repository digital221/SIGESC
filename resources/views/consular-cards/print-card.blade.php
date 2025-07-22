<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression Carte Consulaire - {{ $consularCard->card_number }}</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }

        .print-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center;
        }

        .carte-recto,
        .carte-verso {
            width: 86mm;
            height: 54mm;
            box-sizing: border-box;
            background: #fff;
            border-radius: 4mm;
            font-family: 'Arial', sans-serif;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }

        /* RECTO STYLES - Modern Security Design */
        .carte-recto {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            position: relative;
        }

        /* Security Pattern Background */
        .security-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(44, 85, 48, 0.03) 10px, rgba(44, 85, 48, 0.03) 20px),
                repeating-linear-gradient(-45deg, transparent, transparent 10px, rgba(196, 30, 58, 0.03) 10px, rgba(196, 30, 58, 0.03) 20px);
            pointer-events: none;
        }

        /* Microtext Security */
        .microtext {
            position: absolute;
            top: 2mm;
            left: 3mm;
            right: 3mm;
            font-size: 1.5pt;
            color: rgba(44, 85, 48, 0.15);
            letter-spacing: 0.5mm;
            overflow: hidden;
            white-space: nowrap;
        }

        /* Guilloche Pattern */
        .guilloche {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(ellipse at top left, transparent 40%, rgba(196, 30, 58, 0.02) 70%),
                radial-gradient(ellipse at bottom right, transparent 40%, rgba(44, 85, 48, 0.02) 70%);
            pointer-events: none;
        }

        /* Header Band */
        .header-band {
            background: linear-gradient(90deg, #2c5530 0%, #3a6b3e 50%, #2c5530 100%);
            height: 15mm;
            position: relative;
            display: flex;
            align-items: center;
            padding: 0 3mm;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            align-items: center;
            width: 100%;
            gap: 3mm;
        }

        .emblem {
            width: 10mm;
            height: 10mm;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .emblem img {
            width: 8mm;
            height: 8mm;
            object-fit: contain;
        }

        .header-text {
            flex: 1;
            color: white;
        }

        .header-text h1 {
            font-size: 7pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5mm;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .header-text p {
            font-size: 4pt;
            margin: 1mm 0 0 0;
            opacity: 0.9;
            letter-spacing: 0.2mm;
        }

        .header-text p:first-of-type {
            font-size: 3.5pt;
            margin: 0.5mm 0;
            font-style: italic;
            opacity: 0.95;
            letter-spacing: 0.3mm;
        }

        /* Main Content Area */
        .content-area {
            padding: 3mm 4mm;
            display: flex;
            gap: 4mm;
            height: 28mm;
            position: relative;
        }

        /* Photo Section */
        .photo-section {
            flex-shrink: 0;
            position: relative;
        }

        .photo-frame {
            width: 22mm;
            height: 26mm;
            background: linear-gradient(135deg, #f0f0f0 0%, #e0e0e0 100%);
            border: 1px solid #ddd;
            border-radius: 2mm;
            overflow: hidden;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 5mm;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.3), transparent);
        }

        /* Info Section */
        .info-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.5mm;
            padding-left: 2mm;
        }

        .info-row {
            display: flex;
            align-items: baseline;
            font-size: 5.5pt;
            line-height: 1.2;
        }

        .info-label {
            font-weight: bold;
            color: #2c5530;
            min-width: 20mm;
            font-size: 5pt;
            text-transform: uppercase;
        }

        .info-value {
            color: #333;
            font-weight: 500;
            flex: 1;
        }

        /* Card Number */
        .card-number {
            position: absolute;
            top: 27mm;
            right: -8mm;
            transform: rotate(90deg);
            transform-origin: center;
            background: linear-gradient(135deg, #c41e3a 0%, #d63447 100%);
            color: white;
            padding: 0.5mm 1.5mm;
            border-radius: 1.5mm;
            font-size: 4.5pt;
            font-weight: bold;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            z-index: 10;
            letter-spacing: 0.1mm;
            white-space: nowrap;
        }

        /* Bottom Section */
        .bottom-section {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 11mm;
            background: linear-gradient(to bottom, rgba(248, 249, 250, 0), rgba(248, 249, 250, 1));
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4mm;
        }

        .signature-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 25mm;
        }

        .signature-line {
            border-bottom: 0.5mm solid #ccc;
            margin-bottom: 0.5mm;
            height: 5mm;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .signature-img {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            max-width: 90%;
            max-height: 4mm;
            opacity: 0.8;
        }

        .signature-label {
            font-size: 3pt;
            color: #2c5530;
            text-transform: uppercase;
            font-weight: 500;
        }

        .security-features {
            display: flex;
            align-items: center;
            gap: 3mm;
        }

        .qr-code {
            width: 8mm;
            height: 8mm;
            background: white;
            border: 0.5mm solid #ddd;
            border-radius: 1mm;
            padding: 0.5mm;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
        }

        /* VERSO STYLES */
        .carte-verso {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 3mm;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .verso-header {
            background: linear-gradient(90deg, #c41e3a 0%, #d63447 100%);
            margin: -3mm -3mm 3mm -3mm;
            padding: 2mm 3mm;
            color: white;
            font-size: 5pt;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.5mm;
        }

        .instructions {
            background: rgba(248, 249, 250, 0.8);
            border: 1px solid #e9ecef;
            border-radius: 2mm;
            padding: 2mm;
            margin-bottom: 2mm;
        }

        .instructions h3 {
            font-size: 5pt;
            color: #2c5530;
            margin: 0 0 1mm 0;
            text-transform: uppercase;
        }

        .instructions p {
            font-size: 4pt;
            line-height: 1.4;
            color: #495057;
            margin: 0;
            text-align: justify;
        }

        .emergency-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2mm;
            margin-bottom: 2mm;
        }

        .emergency-block {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 1mm;
            padding: 1.5mm;
        }

        .emergency-block h4 {
            font-size: 4pt;
            color: #c41e3a;
            margin: 0 0 0.5mm 0;
            text-transform: uppercase;
        }

        .emergency-block p {
            font-size: 3.5pt;
            color: #333;
            margin: 0;
            line-height: 1.3;
        }

        .mrz-section {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 1mm;
            padding: 1.5mm;
            font-family: 'OCR-B', 'Courier New', monospace;
            font-size: 5pt;
            line-height: 1.3;
            letter-spacing: 0.5mm;
            margin-bottom: 5mm;
        }

        .security-strip {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3mm;
            background: repeating-linear-gradient(90deg,
                    #2c5530,
                    #2c5530 2mm,
                    #c41e3a 2mm,
                    #c41e3a 4mm);
        }

        /* Watermarks */
        .watermark-pattern {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 20pt;
            color: rgba(44, 85, 48, 0.05);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2mm;
            pointer-events: none;
            white-space: nowrap;
        }

        /* Print styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-container {
                gap: 10mm;
            }

            .no-print {
                display: none;
            }

            @page {
                margin: 10mm;
            }
        }

        /* Control Panel */
        .control-panel {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .control-panel h3 {
            margin: 0 0 15px 0;
            color: #2c5530;
        }

        .control-panel .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .control-panel .info-item {
            display: flex;
            align-items: baseline;
            gap: 10px;
        }

        .control-panel .info-label {
            font-weight: bold;
            color: #666;
        }

        .control-panel .buttons {
            display: flex;
            gap: 10px;
        }

        .control-panel button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-print {
            background: #2c5530;
            color: white;
        }

        .btn-print:hover {
            background: #3a6b3e;
        }

        .btn-close {
            background: #6c757d;
            color: white;
        }

        .btn-close:hover {
            background: #5a6268;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%) translateY(-100%) rotate(45deg);
            }

            100% {
                transform: translateX(100%) translateY(100%) rotate(45deg);
            }
        }

        /* Hologram with flag */
        .hologram {
            width: 10mm;
            height: 10mm;
            background: radial-gradient(circle, rgba(196, 30, 58, 0.2) 0%, rgba(44, 85, 48, 0.2) 100%);
            border-radius: 50%;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0.5mm solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
        }

        .hologram::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.3) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        .hologram-flag {
            width: 6mm;
            height: 6mm;
            z-index: 1;
            opacity: 0.8;
            filter: drop-shadow(0 0 2px rgba(0, 0, 0, 0.5));
        }

        /* Serial Number */
        .serial-number {
            position: absolute;
            bottom: 2mm;
            left: 4mm;
            font-size: 3.5pt;
            color: #666;
            font-family: 'Courier New', monospace;
            letter-spacing: 0.3mm;
            font-weight: 500;
        }

        .serial-number-vertical {
            position: absolute;
            left: -2mm;
            top: 18mm;
            bottom: 18mm;
            width: 6mm;
            display: flex;
            align-items: center;
            justify-content: center;
            writing-mode: vertical-rl;
            text-orientation: mixed;
            font-size: 4pt;
            color: #111;
            font-weight: bold;
            letter-spacing: 1mm;
            background: rgba(44, 85, 48, 0.03);
            border-radius: 2mm;
            z-index: 10;
            box-shadow: 0 1px 3px rgba(44, 85, 48, 0.04);
        }
    </style>
</head>

<body>
    <div class="print-container">
        <!-- Print Controls -->
        <div class="control-panel no-print">
            <h3>🎫 Impression Carte Consulaire</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">N° Carte:</span>
                    <span>{{ $consularCard->card_number }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Titulaire:</span>
                    <span>{{ $consularCard->citizen->first_name }} {{ $consularCard->citizen->last_name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Statut:</span>
                    <span style="color: {{ $consularCard->status === 'active' ? '#28a745' : '#dc3545' }}">
                        {{ ucfirst($consularCard->status) }}
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Validité:</span>
                    <span>{{ \Carbon\Carbon::parse($consularCard->expiry_date)->diffForHumans() }}</span>
                </div>
            </div>
            <div class="buttons">
                <button onclick="window.print()" class="btn-print">
                    🖨️ Imprimer la carte
                </button>
                <button onclick="window.close()" class="btn-close">
                    ❌ Fermer
                </button>
            </div>
        </div>

        <!-- RECTO - Face avant -->
        <div class="carte-recto">
            <div class="security-pattern"></div>
            <div class="guilloche"></div>
            <div class="watermark-pattern">SENEGAL</div>
            <div class="microtext">REPUBLIQUE DU SENEGAL • UN PEUPLE UN BUT UNE FOI • REPUBLIQUE DU SENEGAL • UN PEUPLE
                UN BUT UNE FOI • REPUBLIQUE DU SENEGAL • UN PEUPLE UN BUT UNE FOI •</div>

            <!-- Header Band -->
            <div class="header-band">
                <div class="header-content">
                    <div class="emblem">
                        <img src="{{ asset('assets/img/icons/misc/senegal-flag.png') }}" alt="Emblème">
                    </div>
                    <div class="header-text">
                        <h1>République du Sénégal</h1>
                        <p style="font-size: 3.5pt; margin: 0.5mm 0; font-style: italic;">Un Peuple - Un But - Une Foi
                        </p>
                        <p>CARTE CONSULAIRE D'IDENTITÉ</p>
                    </div>
                </div>
            </div>

            <!-- Card Number -->
            <div class="card-number">
                N° {{ $consularCard->card_number }}
            </div>

            <!-- Main Content -->
            <div class="content-area" style="position: relative;">
                <!-- Numéro de série vertical à gauche -->
                <div class="serial-number-vertical">
                    SN{{ str_pad($consularCard->id, 8, '0', STR_PAD_LEFT) }}
                </div>
                <!-- Photo -->
                <div class="photo-section">
                    <div class="photo-frame">
                        @if($consularCard->citizen->photo_path)
                            <img src="{{ Storage::url($consularCard->citizen->photo_path) }}" alt="Photo">
                            <div class="photo-overlay"></div>
                        @else
                            <div
                                style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #999; font-size: 6pt;">
                                PHOTO
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Information -->
                <div class="info-section">
                    <div class="info-row">
                        <span class="info-label">Nom</span>
                        <span class="info-value">{{ strtoupper($consularCard->citizen->last_name) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Prénom(s)</span>
                        <span class="info-value">{{ $consularCard->citizen->first_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date naissance</span>
                        <span
                            class="info-value">{{ \Carbon\Carbon::parse($consularCard->citizen->date_of_birth)->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Lieu naissance</span>
                        <span class="info-value">{{ $consularCard->citizen->place_of_birth }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nationalité</span>
                        <span class="info-value">{{ $consularCard->citizen->nationality ?? 'Sénégalaise' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Délivrée le</span>
                        <span
                            class="info-value">{{ \Carbon\Carbon::parse($consularCard->issue_date)->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Expire le</span>
                        <span
                            class="info-value">{{ \Carbon\Carbon::parse($consularCard->expiry_date)->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="bottom-section">
                <div class="signature-area">
                    <div class="signature-line">
                        @if($consularCard->consul_signature_url)
                            <img src="{{ $consularCard->consul_signature_url }}" alt="Signature du Consul"
                                class="signature-img">
                        @else
                            <!-- Default signature style -->
                            <div
                                style="position: absolute; bottom: 1mm; left: 50%; transform: translateX(-50%); font-family: 'Brush Script MT', cursive; font-size: 5pt; color: #1a1a1a; font-style: italic;">
                                A. Diallo
                            </div>
                        @endif
                    </div>
                    <div class="signature-label">Le Consul Général</div>
                </div>
                <div class="security-features">
                    <div class="qr-code">
                        @php
                            $qrPath = $consularCard->qr_code_path ?? '';
                            $qrExists = false;

                            // Try different path formats
                            if ($qrPath && is_string($qrPath)) {
                                if (Storage::disk('public')->exists($qrPath)) {
                                    $qrExists = true;
                                }
                            }
                        @endphp

                        @if($qrExists && isset($qrUrl))
                            <img src="{{ $qrUrl }}" alt="QR Code">
                        @else
                            <div
                                style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center; font-size: 2pt; flex-direction: column;">
                                <span style="font-size: 3pt;">QR</span>
                                <span style="font-size: 1.5pt;">{{ substr($consularCard->card_number, -4) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="hologram">
                        <img src="{{ asset('assets/img/icons/misc/senegal-flag.png') }}" alt="SN" class="hologram-flag">
                    </div>
                </div>
            </div>
        </div>

        <!-- VERSO - Face arrière -->
        <div class="carte-verso">
            <div class="watermark-pattern">CONSULAT</div>
            <div class="security-strip"></div>

            <div class="verso-header">
                {{ \App\Services\ConsulateConfigService::getName() }}
            </div>

            <div class="instructions">
                <h3>Instructions importantes</h3>
                <p>
                    Cette carte est délivrée aux ressortissants sénégalais résidant à l'étranger.
                    Elle doit être présentée avec un document d'identité officiel en cours de validité.
                    Tout changement d'adresse doit être signalé au consulat dans les 30 jours.
                </p>
            </div>

            <div class="emergency-info">
                <div class="emergency-block">
                    <h4>En cas d'urgence</h4>
                    <p>Numéro d'urgence :
                        {{ \App\Services\ConsulateConfigService::get('emergency_phone', $consulateInfo['phone'] ?? '') }}
                    </p>
                    <p style="margin-top: 1mm; font-size: 3.5pt; color: #666;">
                        Code consulaire : {{ \App\Services\ConsulateConfigService::get('code') }}
                    </p>
                </div>
                <div class="emergency-block">
                    <h4>Informations</h4>
                    <p><strong>Numéro de carte:</strong> {{ $consularCard->card_number }}</p>
                    <p><strong>Groupe sanguin:</strong> {{ $consularCard->citizen->blood_group ?? 'Non renseigné' }}</p>
                </div>
            </div>

            <div class="mrz-section">
                <code>IDSEN{{ str_replace(' ', '<', str_pad(strtoupper($consularCard->citizen->last_name ?? ''), 15, '<')) . '<<' . str_replace(' ', '<', str_pad(strtoupper($consularCard->citizen->first_name ?? ''), 15, '<')) }}</code>
                <br>
                <code>{{ str_pad($consularCard->card_number ?? '', 9, '0', STR_PAD_LEFT) . '1SEN' . \Carbon\Carbon::parse($consularCard->citizen->date_of_birth)->format('ymd') . '1' . \Carbon\Carbon::parse($consularCard->expiry_date)->format('ymd') . '<<<<<<<<2' }}</code>
            </div>

            <!-- Security Features Notice -->
            <div
                style="position: absolute; bottom: 5mm; left: 3mm; right: 3mm; text-align: center; font-size: 3pt; color: #999;">
                Cette carte contient des éléments de sécurité. Toute falsification est passible de poursuites.
            </div>
        </div>
    </div>

    <div class="card-header text-center mb-4">
        <h3 class="mb-0">{{ \App\Services\ConsulateConfigService::getName() }}</h3>
        <small>{{ \App\Services\ConsulateConfigService::get('city') }},
            {{ \App\Services\ConsulateConfigService::get('country') }}</small>
    </div>

    <script>
        // Animation for hologram effect
        document.addEventListener('DOMContentLoaded', function () {
            const holograms = document.querySelectorAll('.hologram');
            holograms.forEach(hologram => {
                hologram.style.background = `radial-gradient(circle at 30% 30%,
                    rgba(196,30,58,0.3) 0%,
                    rgba(44,85,48,0.2) 50%,
                    rgba(255,215,0,0.1) 100%)`;
            });
        });

        // Auto close after print
        window.onafterprint = function () {
            // Optionally close window after printing
            // window.close();
        }
    </script>
</body>

</html>
