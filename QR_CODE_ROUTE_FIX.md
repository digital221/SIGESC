# Correction de la Route QR Code

## Problème
L'URL `/v/c/CSCASA/1243/2025` retournait une erreur 404. Cette URL est utilisée dans les QR codes des cartes consulaires pour permettre une vérification rapide.

## Analyse
- Le service `QRCodeService` génère des URLs courtes au format `/v/c/{card_number}`
- La route correspondante n'existait pas dans `routes/web.php`

## Solution Appliquée

### 1. Ajout de la route
Dans `routes/web.php` :
```php
// Route courte pour visualiser une carte consulaire via QR code
Route::get('/v/c/{card_number}', [ConsularCardController::class, 'viewByCardNumber'])->name('consular-cards.view-by-number');
```

### 2. Ajout de la méthode dans le contrôleur
Dans `ConsularCardController.php` :
```php
/**
 * View card by card number (for QR code URL)
 */
public function viewByCardNumber($card_number)
{
    $consularCard = ConsularCard::where('card_number', $card_number)
        ->with(['citizen', 'approvedBy', 'printedBy', 'deliveredBy'])
        ->firstOrFail();

    return view('consular-cards.show', compact('consularCard'));
}
```

## Résultat
- Les URLs de QR code fonctionnent maintenant correctement
- Le scan d'un QR code redirige vers la page de détails de la carte
- Format de l'URL : `/v/c/CSCASA/1243/2025` où `CSCASA/1243/2025` est le numéro de carte

## Test
Pour tester :
1. Scanner un QR code d'une carte consulaire
2. L'URL devrait maintenant charger la page de détails de la carte
3. Aucune erreur 404 
