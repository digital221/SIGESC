<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ConsularCard;
use App\Services\QRCodeService;
use Illuminate\Support\Facades\Log;

class GenerateConsularCardQRCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'consular-cards:generate-qr {--force : Force regenerate all QR codes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate missing QR codes for consular cards';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $force = $this->option('force');

        $this->info('Starting QR code generation for consular cards...');

        // Ensure QR code directories exist
        QRCodeService::ensureDirectories();

        // Get all consular cards
        $query = ConsularCard::with('citizen');

        if (!$force) {
            // Only get cards without QR codes or where file doesn't exist
            $query->where(function ($q) {
                $q->whereNull('qr_code_path')
                    ->orWhere('qr_code_path', '');
            });
        }

        $cards = $query->get();

        if ($cards->isEmpty()) {
            $this->info('No cards need QR code generation.');
            return Command::SUCCESS;
        }

        $this->info("Found {$cards->count()} cards to process...");

        $bar = $this->output->createProgressBar($cards->count());
        $bar->start();

        $success = 0;
        $failed = 0;

        foreach ($cards as $card) {
            try {
                // Check if QR code exists and skip if not forcing
                if (!$force && $card->qr_code_path && \Storage::disk('public')->exists($card->qr_code_path)) {
                    $bar->advance();
                    continue;
                }

                // Generate QR code
                $qrCodePath = QRCodeService::generateForConsularCard($card);

                // Update card with QR code path
                $card->update(['qr_code_path' => $qrCodePath]);

                $success++;

                Log::info('QR code generated for consular card', [
                    'card_id' => $card->id,
                    'card_number' => $card->card_number,
                    'qr_path' => $qrCodePath,
                ]);

            } catch (\Exception $e) {
                $failed++;

                Log::error('Failed to generate QR code for consular card', [
                    'card_id' => $card->id,
                    'card_number' => $card->card_number,
                    'error' => $e->getMessage(),
                ]);

                $this->error("\nFailed to generate QR code for card {$card->card_number}: {$e->getMessage()}");
            }

            $bar->advance();
        }

        $bar->finish();

        $this->newLine(2);
        $this->info("QR code generation completed!");
        $this->info("Success: {$success}");

        if ($failed > 0) {
            $this->warn("Failed: {$failed}");
        }

        return Command::SUCCESS;
    }
}
