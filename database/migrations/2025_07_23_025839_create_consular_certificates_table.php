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
        Schema::create('consular_certificates', function (Blueprint $table) {
            $table->id();
            
            // Numérotation et référence
            $table->string('application_number')->unique(); // CERT-2025-AMB-0001
            $table->string('certificate_number')->nullable(); // Numéro final du certificat
            
            // Type de certificat
            $table->enum('certificate_type', [
                'life_certificate',        // Certificat de vie
                'residence_certificate',   // Certificat de résidence
                'celibacy_certificate',    // Certificat de célibat
                'nationality_certificate', // Certificat de nationalité
                'custom_certificate',      // Certificat de coutume
                'non_registration_certificate', // Certificat de non-inscription
                'signature_certificate',   // Certificat de signature
                'medical_certificate'      // Certificat médical consulaire
            ]);
            
            // Informations demandeur
            $table->foreignId('citizen_id')->nullable()->constrained('citizens')->onDelete('set null');
            $table->string('applicant_first_name');
            $table->string('applicant_last_name');
            $table->string('applicant_email')->nullable();
            $table->string('applicant_phone')->nullable();
            $table->date('applicant_birth_date')->nullable();
            $table->string('applicant_birth_place')->nullable();
            $table->string('applicant_nationality')->default('Sénégalaise');
            $table->text('applicant_address')->nullable();
            
            // Informations spécifiques selon le type
            $table->json('specific_data')->nullable(); // Données spécifiques au type de certificat
            
            // Motif et utilisation
            $table->text('purpose'); // Motif de la demande
            $table->string('destination_country')->nullable(); // Pays de destination
            $table->text('usage_description')->nullable(); // Description de l'usage
            
            // Workflow et statuts
            $table->enum('status', [
                'draft',
                'submitted',
                'under_review',
                'approved',
                'issued',
                'collected',
                'rejected',
                'cancelled'
            ])->default('draft');
            
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('collected_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            
            // Informations de traitement
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('issued_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('review_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Frais et paiement
            $table->decimal('base_fee', 10, 2)->default(0);
            $table->decimal('urgency_fee', 10, 2)->default(0);
            $table->decimal('translation_fee', 10, 2)->default(0);
            $table->decimal('total_fee', 10, 2)->default(0);
            $table->boolean('is_urgent')->default(false);
            $table->boolean('needs_translation')->default(false);
            $table->enum('payment_status', ['pending', 'paid', 'refunded'])->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamp('payment_date')->nullable();
            
            // Documents et signature
            $table->json('required_documents')->nullable();
            $table->json('uploaded_documents')->nullable();
            $table->text('applicant_signature')->nullable(); // Signature électronique base64
            $table->timestamp('signature_date')->nullable();
            
            // Livraison
            $table->enum('delivery_method', ['pickup', 'mail', 'courier'])->default('pickup');
            $table->text('delivery_address')->nullable();
            $table->string('tracking_number')->nullable();
            $table->timestamp('delivery_date')->nullable();
            
            // Validité et expiration
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_permanent')->default(false);
            
            // Relations organisationnelles
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null');
            $table->foreignId('consular_post_id')->nullable()->constrained('consular_posts')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            
            // Métadonnées
            $table->json('metadata')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // Index pour les performances
            $table->index(['status', 'certificate_type']);
            $table->index(['citizen_id', 'status']);
            $table->index(['consular_post_id', 'created_at']);
            $table->index(['application_number']);
            $table->index(['certificate_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consular_certificates');
    }
};
