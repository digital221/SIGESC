<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ConsularCard;
use App\Services\QRCodeService;
use Illuminate\Support\Facades\Storage;

class GenerateQRCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'qr:generate
                            {--force : Force regeneration of existing QR codes}
                            {--card-id= : Generate QR code for specific card ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate QR codes for consular cards';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Starting QR code generation...');

        // Ensure directories exist
        QRCodeService::ensureDirectories();
        $this->info('📁 QR code directories ensured');

        $force = $this->option('force');
        $cardId = $this->option('card-id');

        // Get cards to process
        $query = ConsularCard::with('citizen');

        if ($cardId) {
            $query->where('id', $cardId);
        }

        $cards = $query->get();

        if ($cards->isEmpty()) {
            $this->warn('❌ No cards found to process');
            return 0;
        }

        $this->info("📋 Found {$cards->count()} card(s) to process");

        $generated = 0;
        $skipped = 0;
        $errors = 0;

        $progressBar = $this->output->createProgressBar($cards->count());
        $progressBar->start();

        foreach ($cards as $card) {
            try {
                // Check if QR code already exists and force is not set
                if (!$force && $card->qr_code_path && Storage::disk('public')->exists($card->qr_code_path)) {
                    $skipped++;
                    $progressBar->advance();
                    continue;
                }

                // Generate QR code
                $qrCodePath = QRCodeService::generateForConsularCard($card);

                // Update card with QR code path
                $card->update(['qr_code_path' => $qrCodePath]);

                $generated++;

            } catch (\Exception $e) {
                $this->error("\n❌ Error generating QR code for card {$card->id}: " . $e->getMessage());
                $errors++;
            }

            $progressBar->advance();
        }

        $progressBar->finish();

        $this->newLine(2);
        $this->info('✅ QR code generation completed!');
        $this->table(
            ['Status', 'Count'],
            [
                ['Generated', $generated],
                ['Skipped', $skipped],
                ['Errors', $errors],
                ['Total', $cards->count()],
            ]
        );

        if ($generated > 0) {
            $this->info("🎉 Successfully generated {$generated} QR code(s)");
        }

        if ($skipped > 0) {
            $this->info("⏭️  Skipped {$skipped} existing QR code(s) (use --force to regenerate)");
        }

        if ($errors > 0) {
            $this->warn("⚠️  {$errors} error(s) occurred during generation");
            return 1;
        }

        return 0;
    }
}
