/**
 * Script de débogage pour l'aperçu des cartes
 */

console.log('🔧 DEBUG: Script de débogage chargé');

// Fonction de test pour charger les aperçus
function debugCardPreview(cardId) {
    console.log('🎫 TEST: Chargement aperçu carte ID:', cardId);
    
    // Vérifier si jQuery est disponible
    if (typeof $ === 'undefined') {
        console.error('❌ jQuery n\'est pas chargé!');
        return;
    }
    
    console.log('✅ jQuery disponible');
    
    // Vérifier si les conteneurs existent
    const frontContainer = $('.card-front-preview[data-card-id="' + cardId + '"]');
    const backContainer = $('.card-back-preview[data-card-id="' + cardId + '"]');
    
    console.log('📦 Conteneurs trouvés:', {
        front: frontContainer.length,
        back: backContainer.length
    });
    
    if (frontContainer.length === 0 && backContainer.length === 0) {
        console.error('❌ Aucun conteneur d\'aperçu trouvé!');
        return;
    }
    
    // Test de l'appel AJAX
    const url = '/printing/cards/' + cardId + '/preview';
    console.log('🌐 URL de test:', url);
    
    $.ajax({
        url: url,
        method: 'GET',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            console.log('📡 Envoi de la requête AJAX...');
        },
        success: function(response) {
            console.log('✅ Réponse AJAX reçue:', response);
            
            if (response.success) {
                console.log('🖼️  URLs des images:', {
                    front: response.frontImage,
                    back: response.backImage
                });
                
                // Tester le chargement des images
                testImageLoad(response.frontImage, 'recto');
                testImageLoad(response.backImage, 'verso');
                
                // Mettre à jour les conteneurs
                updatePreviewContainers(cardId, response);
                
            } else {
                console.error('❌ Réponse d\'erreur:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('❌ Erreur AJAX:', {
                status: status,
                error: error,
                responseText: xhr.responseText
            });
        }
    });
}

// Fonction pour tester le chargement d'une image
function testImageLoad(imageUrl, side) {
    const img = new Image();
    img.onload = function() {
        console.log('✅ Image ' + side + ' chargée avec succès:', imageUrl);
    };
    img.onerror = function() {
        console.error('❌ Erreur de chargement image ' + side + ':', imageUrl);
    };
    img.src = imageUrl;
}

// Fonction pour mettre à jour les conteneurs d'aperçu
function updatePreviewContainers(cardId, response) {
    console.log('🔄 Mise à jour des conteneurs...');
    
    // Conteneur recto
    const frontContainer = $('.card-front-preview[data-card-id="' + cardId + '"]');
    if (frontContainer.length > 0 && response.frontImage) {
        const frontImg = $('<img>', {
            src: response.frontImage,
            alt: 'Aperçu recto',
            class: 'img-fluid border rounded',
            style: 'max-height: 200px; object-fit: contain;'
        });
        frontContainer.empty().append(frontImg);
        console.log('✅ Conteneur recto mis à jour');
    }
    
    // Conteneur verso
    const backContainer = $('.card-back-preview[data-card-id="' + cardId + '"]');
    if (backContainer.length > 0 && response.backImage) {
        const backImg = $('<img>', {
            src: response.backImage,
            alt: 'Aperçu verso',
            class: 'img-fluid border rounded',
            style: 'max-height: 200px; object-fit: contain;'
        });
        backContainer.empty().append(backImg);
        console.log('✅ Conteneur verso mis à jour');
    }
}

// Auto-test au chargement de la page
$(document).ready(function() {
    console.log('🚀 Page chargée, démarrage du test automatique...');
    
    // Chercher les conteneurs d'aperçu et extraire l'ID de carte
    $('.card-front-preview, .card-back-preview').each(function() {
        const cardId = $(this).data('card-id');
        if (cardId) {
            console.log('🎯 Carte détectée:', cardId);
            setTimeout(function() {
                debugCardPreview(cardId);
            }, 1000); // Attendre 1 seconde pour laisser la page se charger complètement
        }
    });
});

// Exposer la fonction globalement pour les tests manuels
window.debugCardPreview = debugCardPreview;
