<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RegistrationNumberService;
use App\Models\Citizen;

class GenerateRegistrationNumbers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'citizens:generate-registration-numbers
                            {--force : Force regeneration even for citizens who already have registration numbers}
                            {--year= : Generate numbers only for a specific year}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate registration numbers for citizens who don\'t have one';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🇸🇳 Génération des numéros consulaires SENID');
        $this->newLine();

        $force = $this->option('force');
        $year = $this->option('year');

        // Get citizens query
        $query = Citizen::query();

        if ($force) {
            $this->warn('⚠️  Mode FORCE activé - Tous les numéros seront régénérés');
        } else {
            $query->whereNull('registration_number');
        }

        if ($year) {
            $query->whereYear('created_at', $year);
            $this->info("📅 Filtrage pour l'année: {$year}");
        }

        $citizens = $query->orderBy('created_at')->get();

        if ($citizens->isEmpty()) {
            $this->info('✅ Aucun citoyen à traiter');
            return 0;
        }

        $this->info("👥 {$citizens->count()} citoyen(s) à traiter");
        $this->newLine();

        $bar = $this->output->createProgressBar($citizens->count());
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %message%');

        $updated = 0;
        $errors = 0;

        foreach ($citizens as $citizen) {
            try {
                $year = $citizen->created_at->year;
                $consulateCode = \App\Services\ConsulateConfigService::getCode();

                // Get sequence based on creation order within the year
                $sequence = Citizen::where('created_at', '<', $citizen->created_at)
                    ->whereYear('created_at', $year)
                    ->count() + 1;

                $formattedSequence = str_pad($sequence, 5, '0', STR_PAD_LEFT);
                $registrationNumber = "{$consulateCode}/{$formattedSequence}/{$year}";

                $citizen->update(['registration_number' => $registrationNumber]);

                $bar->setMessage("Traitement: {$citizen->first_name} {$citizen->last_name}");
                $bar->advance();

                $updated++;

            } catch (\Exception $e) {
                $bar->setMessage("Erreur: {$citizen->first_name} {$citizen->last_name}");
                $bar->advance();

                $this->newLine();
                $this->error("❌ Erreur pour {$citizen->first_name} {$citizen->last_name}: {$e->getMessage()}");
                $errors++;
            }
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info("📊 Résumé de l'opération:");
        $this->table(
            ['Statut', 'Nombre'],
            [
                ['✅ Mis à jour', $updated],
                ['❌ Erreurs', $errors],
                ['📋 Total traité', $citizens->count()],
            ]
        );

        if ($updated > 0) {
            $this->info("🎉 {$updated} numéro(s) consulaire(s) généré(s) avec succès!");

            // Show some examples
            $examples = Citizen::whereNotNull('registration_number')
                ->latest('updated_at')
                ->limit(3)
                ->get(['first_name', 'last_name', 'registration_number']);

            if ($examples->isNotEmpty()) {
                $this->newLine();
                $this->info("📋 Exemples de numéros générés:");
                foreach ($examples as $example) {
                    $this->line("   • {$example->registration_number} - {$example->first_name} {$example->last_name}");
                }
            }
        }

        return $errors > 0 ? 1 : 0;
    }
}
