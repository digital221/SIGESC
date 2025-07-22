<?php

namespace App\Services;

use App\Models\Printer;
use App\Models\PrintJob;
use App\Models\ConsularCard;
use Illuminate\Support\Facades\Log;

class PrintService
{
    /**
     * Crée une tâche d'impression pour une carte consulaire
     * 
     * @param ConsularCard $card Carte consulaire à imprimer
     * @param Printer|null $printer Imprimante à utiliser (null pour l'imprimante par défaut)
     * @param string $side Le côté à imprimer ('front', 'back', 'both')
     * @return array Tableau des IDs des travaux d'impression créés
     */
    public function printConsularCard(ConsularCard $card, ?Printer $printer = null, string $side = 'both')
    {
        // Utilisation de l'imprimante par défaut si non spécifiée
        if (!$printer) {
            $printer = Printer::where('is_default', true)->first();
            
            if (!$printer) {
                throw new \Exception('Aucune imprimante par défaut n\'est configurée.');
            }
        }
        
        // Vérifier si l'imprimante est active
        if (!$printer->is_active) {
            throw new \Exception('L\'imprimante sélectionnée est inactive.');
        }
        
        // Tableau pour stocker les IDs des travaux d'impression
        $jobIds = [];
        
        // Générer les données pour l'impression
        $cardData = $this->generateCardPrintData($card);
        
        // Créer les travaux d'impression selon le côté demandé
        if ($side == 'front' || $side == 'both') {
            // Créer le travail d'impression pour le recto
            $frontJob = PrintJob::create([
                'name' => 'Carte consulaire #' . $card->id . ' (Recto)',
                'printer_id' => $printer->id,
                'document_type' => 'consular_card_front',
                'document_id' => $card->id,
                'status' => 'pending',
                'data' => [
                    'card_id' => $card->id,
                    'card_number' => $card->card_number,
                    'citizen_name' => $card->citizen->full_name ?? $card->citizen->first_name . ' ' . $card->citizen->last_name ?? 'Citoyen #' . $card->citizen_id,
                    'side' => 'front',
                    'print_data' => $cardData['front']
                ],
                'created_by' => auth()->id(),
            ]);
            
            $jobIds[] = $frontJob->id;
        }
        
        if ($side == 'back' || $side == 'both') {
            // Créer le travail d'impression pour le verso
            $backJob = PrintJob::create([
                'name' => 'Carte consulaire #' . $card->id . ' (Verso)',
                'printer_id' => $printer->id,
                'document_type' => 'consular_card_back',
                'document_id' => $card->id, 
                'status' => 'pending',
                'data' => [
                    'card_id' => $card->id,
                    'card_number' => $card->card_number,
                    'citizen_name' => $card->citizen->full_name ?? $card->citizen->first_name . ' ' . $card->citizen->last_name ?? 'Citoyen #' . $card->citizen_id,
                    'side' => 'back',
                    'print_data' => $cardData['back']
                ],
                'created_by' => auth()->id(),
            ]);
            
            $jobIds[] = $backJob->id;
        }
        
        // Lancer le traitement des travaux d'impression
        $this->processPrintQueue($printer);
        
        return $jobIds;
    }
    
    /**
     * Génère les données d'impression pour une carte consulaire
     */
    private function generateCardPrintData(ConsularCard $card)
    {
        // Récupérer les informations nécessaires du citoyen et de la carte
        $citizen = $card->citizen;
        
        // Vérifier que le citoyen existe
        if (!$citizen) {
            \Log::error('Citoyen manquant lors de la génération des données d\'impression', ['card_id' => $card->id]);
            throw new \Exception('Citoyen associé à la carte introuvable');
        }
        
        // Formater les dates avec gestion des nulls
        $birthDateFormatted = $citizen->birth_date ? $citizen->birth_date->format('d/m/Y') : 'N/A';
        $issueDateFormatted = $card->issue_date ? $card->issue_date->format('d/m/Y') : date('d/m/Y');
        $expiryDateFormatted = $card->expiry_date ? $card->expiry_date->format('d/m/Y') : 'N/A';
        
        return [
            'front' => [
                'card_number' => $card->card_number,
                'first_name' => $citizen->first_name ?? 'N/A',
                'last_name' => $citizen->last_name ?? 'N/A',
                'birth_date' => $birthDateFormatted,
                'birth_place' => $citizen->birth_place ?? 'N/A',
                'nationality' => 'SÉNÉGALAISE',
                'gender' => $citizen->gender ?? 'N/A',
                'issue_date' => $issueDateFormatted,
                'expiry_date' => $expiryDateFormatted,
                'photo_path' => $citizen->photo_path,
                // Autres informations du recto
            ],
            'back' => [
                'address' => $citizen->address ?? 'N/A',
                'profession' => $citizen->profession ?? 'N/A',
                'height' => $citizen->height ?? 'N/A',
                // Autres informations du verso
                'qr_code' => $this->generateQrCode($card)
            ]
        ];
    }
    
    /**
     * Génère un code QR pour la vérification de la carte
     */
    private function generateQrCode(ConsularCard $card)
    {
        // URL de vérification avec le numéro de la carte
        $verificationUrl = config('app.url') . '/verify/' . $card->verification_code;
        
        // Le code QR sera généré au moment de l'impression
        return $verificationUrl;
    }
    
    /**
     * Traite la file d'attente d'impression
     */
    private function processPrintQueue(Printer $printer)
    {
        // Dans une application réelle, ceci serait géré par un job en arrière-plan
        // Pour cette démonstration, nous simulons le traitement
        
        // Mettre à jour l'état des travaux pour indiquer qu'ils sont en cours de traitement
        PrintJob::where('printer_id', $printer->id)
            ->where('status', 'pending')
            ->update(['status' => 'processing']);
            
        // Le traitement réel serait fait par un worker/job
    }
    
    /**
     * Vérifie si l'imprimante prend en charge l'impression recto-verso
     */
    public function supportsDuplexPrinting(Printer $printer)
    {
        // Vérifier si l'imprimante a la capacité recto-verso dans ses paramètres
        return isset($printer->settings['duplex']) && $printer->settings['duplex'] === true;
    }
}
