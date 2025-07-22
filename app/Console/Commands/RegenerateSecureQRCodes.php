<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ConsularCard;
use App\Services\SecureQRCodeService;
use Illuminate\Support\Facades\Storage;

class RegenerateSecureQRCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'qr:regenerate-secure {--card=* : Specific card numbers to regenerate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Régénérer les QR codes des cartes consulaires avec le nouveau format lisible';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Régénération des QR codes sécurisés...');

        // Récupérer les cartes à traiter
        $query = ConsularCard::with('citizen');

        $specificCards = $this->option('card');
        if (!empty($specificCards)) {
            $query->whereIn('card_number', $specificCards);
        }

        $cards = $query->get();
        $total = $cards->count();

        if ($total === 0) {
            $this->warn('Aucune carte trouvée.');
            return 0;
        }

        $this->info("📊 {$total} carte(s) à traiter");

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $success = 0;
        $errors = 0;

        foreach ($cards as $card) {
            try {
                // Supprimer l'ancien QR code s'il existe
                if ($card->qr_code_path && Storage::disk('public')->exists($card->qr_code_path)) {
                    Storage::disk('public')->delete($card->qr_code_path);
                }

                // Générer le nouveau QR code sécurisé
                $newPath = SecureQRCodeService::generateForConsularCard($card);

                // Mettre à jour le chemin dans la base de données
                $card->update(['qr_code_path' => $newPath]);

                $success++;

            } catch (\Exception $e) {
                $errors++;
                $this->error("\nErreur pour la carte {$card->card_number}: " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("✅ Terminé!");
        $this->info("   - Succès: {$success}");
        if ($errors > 0) {
            $this->error("   - Erreurs: {$errors}");
        }

        // Afficher un exemple de contenu QR
        if ($success > 0) {
            $this->newLine();
            $this->info("📱 Exemple de contenu QR code généré:");
            $this->line("=== CARTE CONSULAIRE SÉNÉGAL ===");
            $this->line("NUMÉRO: CSCASA/1243/2025");
            $this->line("NOM: DUPONT Jean");
            $this->line("NÉ(E) LE: 15/01/1990");
            $this->line("À: Dakar");
            $this->line("...");
            $this->line("CODE VÉRIF: A7B9-C3D5");
            $this->line("=== FIN DONNÉES SÉCURISÉES ===");
            $this->newLine();
            $this->info("ℹ️  Ce format est lisible avec n'importe quel lecteur QR standard!");
        }

        return $errors > 0 ? 1 : 0;
    }
}
