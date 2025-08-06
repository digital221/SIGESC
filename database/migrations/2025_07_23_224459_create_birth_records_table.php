<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('birth_records', function (Blueprint $table) {
            $table->id();
            
            // Identifiants du registre (clé unique)
            $table->integer('annee_registre')->comment('Année du registre (ex: 2018)');
            $table->integer('numero_registre')->comment('Numéro du registre (ex: 579)');
            $table->string('numero_registre_lettres')->nullable()->comment('Numéro en lettres (ex: cinq cent soixante-dix-neuf)');
            
            // Informations de naissance
            $table->date('date_naissance')->comment('Date de naissance');
            $table->time('heure_naissance')->nullable()->comment('Heure de naissance');
            $table->string('lieu_naissance')->comment('Lieu de naissance');
            $table->enum('sexe', ['masculin', 'feminin'])->comment('Sexe de l\'enfant');
            
            // Informations de l'enfant
            $table->string('prenom_enfant')->comment('Prénom(s) de l\'enfant');
            $table->string('nom_enfant')->comment('Nom de famille de l\'enfant');
            
            // Informations des parents
            $table->string('prenom_pere')->nullable()->comment('Prénom(s) du père');
            $table->string('nom_pere')->nullable()->comment('Nom du père');
            $table->string('prenom_mere')->comment('Prénom(s) de la mère');
            $table->string('nom_mere')->comment('Nom de la mère');
            
            // Informations géographiques
            $table->string('centre')->nullable()->comment('Centre d\'état civil');
            $table->string('commune')->nullable()->comment('Commune');
            $table->string('ville')->nullable()->comment('Ville');
            $table->string('region')->nullable()->comment('Région');
            
            // Informations de l'extrait
            $table->date('extrait_date')->nullable()->comment('Date de l\'extrait');
            $table->string('extrait_lieu')->nullable()->comment('Lieu de délivrance de l\'extrait');
            $table->string('officier_etat_civil')->nullable()->comment('Nom de l\'officier d\'état civil');
            
            // Documents et vérification
            $table->string('scan_original_pdf')->nullable()->comment('Chemin vers le scan PDF original');
            $table->string('qr_code_verification_url')->nullable()->comment('URL de vérification QR code');
            
            // Statut et workflow
            $table->enum('statut_validation', ['en_attente', 'valide', 'rejete'])
                  ->default('en_attente')
                  ->comment('Statut de validation de l\'acte');
            
            // Traçabilité
            $table->foreignId('ajoute_par')
                  ->constrained('users')
                  ->comment('Utilisateur qui a ajouté l\'acte');
            $table->foreignId('valide_par')
                  ->nullable()
                  ->constrained('users')
                  ->comment('Utilisateur qui a validé l\'acte');
            $table->timestamp('valide_le')->nullable()->comment('Date de validation');
            
            // Relations avec le système consulaire
            $table->foreignId('consular_post_id')
                  ->nullable()
                  ->constrained('consular_posts')
                  ->comment('Poste consulaire responsable');
            
            // Métadonnées techniques
            $table->json('ocr_data')->nullable()->comment('Données extraites par OCR');
            $table->decimal('ocr_confidence', 5, 2)->nullable()->comment('Niveau de confiance OCR (0-100)');
            $table->string('signature_electronique')->nullable()->comment('Signature électronique');
            $table->timestamp('signature_date')->nullable()->comment('Date de signature électronique');
            
            $table->timestamps();
            
            // Index et contraintes
            $table->unique(['annee_registre', 'numero_registre'], 'unique_registre_number');
            $table->index(['annee_registre', 'statut_validation']);
            $table->index(['date_naissance']);
            $table->index(['nom_enfant', 'prenom_enfant']);
            $table->index(['centre', 'commune']);
            $table->index(['statut_validation', 'created_at']);
            $table->index(['ajoute_par']);
            $table->index(['valide_par']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('birth_records');
    }
};
