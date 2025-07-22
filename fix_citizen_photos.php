<?php

use App\Models\Citizen;
use Illuminate\Support\Facades\Storage;

require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔍 Recherche des photos et scans non associés...\n";

// Récupérer tous les fichiers photos
$photos = Storage::disk('public')->files('citizens/photos');
$passportScans = Storage::disk('public')->files('citizens/passport_scans');

echo "📸 Photos trouvées: " . count($photos) . "\n";
echo "📄 Scans trouvés: " . count($passportScans) . "\n";

// Pour chaque citoyen sans photo, essayer de trouver une photo
$citizensWithoutPhoto = Citizen::whereNull('photo_path')->get();
echo "\n👥 Citoyens sans photo: " . $citizensWithoutPhoto->count() . "\n";

$photoIndex = 0;
$scanIndex = 0;

foreach ($citizensWithoutPhoto as $citizen) {
    // Assigner une photo si disponible
    if ($photoIndex < count($photos)) {
        $citizen->photo_path = $photos[$photoIndex];
        $photoIndex++;
    }

    // Assigner un scan si disponible
    if ($scanIndex < count($passportScans)) {
        $citizen->passport_scan_path = $passportScans[$scanIndex];
        $scanIndex++;
    }

    if ($citizen->isDirty()) {
        $citizen->save();
        echo "✅ Mis à jour: {$citizen->first_name} {$citizen->last_name} (ID: {$citizen->id})\n";
    }
}

echo "\n✨ Terminé!\n";
echo "📸 Photos assignées: " . min($photoIndex, count($photos)) . "\n";
echo "📄 Scans assignés: " . min($scanIndex, count($passportScans)) . "\n";
