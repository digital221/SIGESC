<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;
use App\Models\ConsularCard;

class SecureQRCodeService
{
    /**
     * Générer un QR code sécurisé avec toutes les données de la carte
     */
    public static function generateForConsularCard(ConsularCard $consularCard)
    {
        // Préparer les données complètes pour le QR code
        $data = self::prepareCardData($consularCard);

        // Convertir en format texte lisible
        $qrContent = self::formatAsReadableText($data);

        // Options pour le QR code
        $options = new QROptions([
            'version' => 10, // Version plus élevée pour plus de données
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel' => QRCode::ECC_L, // Correction d'erreur faible pour plus de données
            'scale' => 5,
            'imageBase64' => false,
        ]);

        // Générer le QR code
        $qrcode = new QRCode($options);
        $qrImage = $qrcode->render($qrContent);

        // Sauvegarder l'image
        $filename = 'cards/qr/' . $consularCard->card_number . '_' . time() . '.png';
        Storage::disk('public')->put($filename, $qrImage);

        return $filename;
    }

    /**
     * Préparer les données de la carte
     */
    private static function prepareCardData(ConsularCard $consularCard)
    {
        $citizen = $consularCard->citizen;

        return [
            'header' => '=== CARTE CONSULAIRE SÉNÉGAL ===',
            'card_number' => $consularCard->card_number,
            'full_name' => strtoupper($citizen->last_name) . ' ' . $citizen->first_name,
            'birth_date' => $citizen->date_of_birth ? \Carbon\Carbon::parse($citizen->date_of_birth)->format('d/m/Y') : '',
            'birth_place' => $citizen->place_of_birth,
            'gender' => $citizen->gender == 'M' ? 'Masculin' : 'Féminin',
            'nationality' => 'Sénégalaise',
            'passport' => $citizen->passport_number,
            'issue_date' => \Carbon\Carbon::parse($consularCard->issue_date)->format('d/m/Y'),
            'expiry_date' => \Carbon\Carbon::parse($consularCard->expiry_date)->format('d/m/Y'),
            'consulate' => 'Consulat du Sénégal à Casablanca',
            'verification_code' => self::generateVerificationCode($consularCard),
            'footer' => '=== FIN DONNÉES SÉCURISÉES ==='
        ];
    }

    /**
     * Formater les données en texte lisible
     */
    private static function formatAsReadableText($data)
    {
        $text = $data['header'] . "\n\n";
        $text .= "NUMÉRO: " . $data['card_number'] . "\n";
        $text .= "NOM: " . $data['full_name'] . "\n";
        $text .= "NÉ(E) LE: " . $data['birth_date'] . "\n";
        $text .= "À: " . $data['birth_place'] . "\n";
        $text .= "SEXE: " . $data['gender'] . "\n";
        $text .= "NATIONALITÉ: " . $data['nationality'] . "\n";
        $text .= "PASSEPORT: " . $data['passport'] . "\n";
        $text .= "DÉLIVRÉE LE: " . $data['issue_date'] . "\n";
        $text .= "EXPIRE LE: " . $data['expiry_date'] . "\n";
        $text .= "PAR: " . $data['consulate'] . "\n\n";
        $text .= "CODE VÉRIF: " . $data['verification_code'] . "\n\n";
        $text .= $data['footer'];

        return $text;
    }

    /**
     * Générer un code de vérification unique
     */
    private static function generateVerificationCode(ConsularCard $card)
    {
        // Créer un hash unique basé sur les données de la carte
        $dataString = $card->card_number . $card->citizen_id . $card->issue_date . $card->expiry_date;
        $hash = hash('sha256', $dataString . env('APP_KEY'));

        // Prendre les 8 premiers caractères et les formater
        $code = strtoupper(substr($hash, 0, 8));

        // Format: XXXX-XXXX pour faciliter la lecture
        return substr($code, 0, 4) . '-' . substr($code, 4, 4);
    }

    /**
     * Générer un QR code avec URL de vérification alternative
     */
    public static function generateHybridQR(ConsularCard $consularCard)
    {
        $data = self::prepareCardData($consularCard);

        // Format hybride : données + URL
        $qrContent = self::formatAsReadableText($data);
        $qrContent .= "\n\n";
        $qrContent .= "VÉRIFIER EN LIGNE:\n";
        $qrContent .= url('/verify/' . $data['verification_code']);

        // Options pour le QR code
        $options = new QROptions([
            'version' => 12, // Version encore plus élevée
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel' => QRCode::ECC_M, // Correction d'erreur moyenne
            'scale' => 6,
            'imageBase64' => false,
        ]);

        // Générer le QR code
        $qrcode = new QRCode($options);
        $qrImage = $qrcode->render($qrContent);

        // Sauvegarder l'image
        $filename = 'cards/qr/hybrid_' . $consularCard->card_number . '_' . time() . '.png';
        Storage::disk('public')->put($filename, $qrImage);

        return $filename;
    }
}
