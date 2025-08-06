<?php

/**
 * Test simple de mise à jour de statut
 */

echo "🔧 TEST SIMPLE DE MISE À JOUR\n";
echo "=" . str_repeat("=", 30) . "\n\n";

// Test de validation des données
$testData = [
    'status' => 'validated',
    'notes' => 'Test de mise à jour'
];

echo "📝 DONNÉES DE TEST:\n";
echo json_encode($testData, JSON_PRETTY_PRINT) . "\n\n";

// Vérifier les statuts autorisés
$allowedStatuses = ['draft', 'pending', 'submitted', 'validated', 'approved', 'rejected', 'printed', 'delivered', 'expired', 'cancelled', 'renewed'];

echo "✅ STATUTS AUTORISÉS:\n";
foreach ($allowedStatuses as $status) {
    echo "• $status\n";
}

echo "\n🎯 POUR TESTER DANS LE NAVIGATEUR:\n";
echo "1. Allez sur http://127.0.0.1:8000/consular-cards/3\n";
echo "2. Ouvrez la console (F12)\n";
echo "3. Collez ce code JavaScript:\n\n";

$jsCode = "
// Test de mise à jour de statut
const testData = {
    status: 'validated',
    notes: 'Test depuis la console',
    _token: document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
};

console.log('🧪 Test de mise à jour:', testData);

fetch(window.location.href, {
    method: 'PUT',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': testData._token
    },
    body: JSON.stringify(testData)
})
.then(response => {
    console.log('📊 Status HTTP:', response.status);
    return response.json();
})
.then(data => {
    console.log('📦 Réponse complète:', data);
    if (data.success) {
        console.log('✅ Succès:', data.message);
        if (data.card) {
            console.log('🔄 Nouveau statut:', data.card.status);
        }
    } else {
        console.log('❌ Erreur:', data.message);
    }
})
.catch(error => {
    console.error('💥 Erreur réseau:', error);
});
";

echo $jsCode . "\n";

echo "4. Observez la réponse dans la console\n";
echo "5. Si erreur, vérifiez l'onglet Network pour plus de détails\n";
