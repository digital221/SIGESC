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
        Schema::create('civil_status_records', function (Blueprint $table) {
            $table->id();
            $table->string('record_number')->unique(); // Numéro d'enregistrement
            $table->enum('type', ['birth', 'marriage', 'death', 'transcription']);
            $table->enum('status', ['draft', 'submitted', 'validated', 'registered', 'delivered', 'cancelled'])->default('draft');
            
            // Référence citoyen (interconnexion SIGESC)
            $table->foreignId('citizen_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('consular_card_number')->nullable(); // Lien avec carte consulaire
            
            // Informations du demandeur
            $table->string('applicant_first_name');
            $table->string('applicant_last_name');
            $table->string('applicant_email')->nullable();
            $table->string('applicant_phone')->nullable();
            $table->text('applicant_address')->nullable();
            
            // Détails de l'acte (JSON pour flexibilité selon type)
            $table->json('record_details'); // Naissance: lieu, parents, etc. / Mariage: époux, témoins, etc.
            $table->date('event_date'); // Date de l'événement (naissance, mariage, décès)
            $table->string('event_place'); // Lieu de l'événement
            $table->string('event_country')->default('Sénégal');
            
            // Documents attachés
            $table->json('attached_documents')->nullable(); // Liste des documents joints
            $table->json('required_documents')->nullable(); // Documents requis selon type
            
            // Gestion administrative
            $table->foreignId('consular_post_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->default(2)->constrained(); // État Civil = ID 2
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_notes')->nullable();
            
            // Frais et paiement
            $table->decimal('fees_amount', 8, 2)->default(0);
            $table->enum('payment_status', ['pending', 'paid', 'exempted'])->default('pending');
            $table->timestamp('payment_date')->nullable();
            $table->string('payment_reference')->nullable();
            
            // Livraison
            $table->enum('delivery_method', ['pickup', 'mail', 'diplomatic_bag'])->default('pickup');
            $table->text('delivery_address')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->string('delivered_to')->nullable();
            
            // Multilingue
            $table->string('primary_language', 2)->default('fr');
            $table->string('secondary_language', 2)->nullable();
            
            $table->timestamps();
            
            // Index pour performance
            $table->index(['type', 'status']);
            $table->index(['consular_post_id', 'created_at']);
            $table->index(['consular_card_number']);
            $table->index(['event_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('civil_status_records');
    }
};
