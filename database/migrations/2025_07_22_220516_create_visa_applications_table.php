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
        Schema::create('visa_applications', function (Blueprint $table) {
            $table->id();
            
            // Informations de base
            $table->string('application_number')->unique(); // VIS-2025-AMB-FR-0001
            $table->enum('visa_type', [
                'tourist', 'business', 'family', 'student', 'work', 
                'transit', 'medical', 'diplomatic', 'official', 'other'
            ]);
            $table->enum('visa_category', ['short_stay', 'long_stay', 'multiple_entry']);
            $table->integer('duration_days')->nullable(); // Durée demandée en jours
            $table->date('intended_arrival_date');
            $table->date('intended_departure_date')->nullable();
            
            // Informations du demandeur
            $table->string('applicant_first_name');
            $table->string('applicant_last_name');
            $table->string('applicant_maiden_name')->nullable();
            $table->date('applicant_birth_date');
            $table->string('applicant_birth_place');
            $table->string('applicant_nationality');
            $table->enum('applicant_gender', ['M', 'F', 'Other']);
            $table->string('applicant_passport_number');
            $table->date('applicant_passport_issue_date');
            $table->date('applicant_passport_expiry_date');
            $table->string('applicant_passport_issuing_authority');
            
            // Coordonnées
            $table->text('applicant_address');
            $table->string('applicant_city');
            $table->string('applicant_postal_code')->nullable();
            $table->string('applicant_country');
            $table->string('applicant_phone');
            $table->string('applicant_email');
            
            // Informations professionnelles
            $table->string('applicant_profession')->nullable();
            $table->string('applicant_employer')->nullable();
            $table->text('applicant_employer_address')->nullable();
            $table->string('applicant_employer_phone')->nullable();
            
            // Informations du voyage
            $table->string('destination_country')->default('Sénégal');
            $table->text('destination_address')->nullable();
            $table->string('travel_purpose');
            $table->text('travel_details')->nullable(); // JSON pour détails spécifiques
            $table->decimal('estimated_expenses', 10, 2)->nullable();
            $table->string('financial_support')->nullable(); // self, sponsor, employer
            
            // Sponsor/Invitant (si applicable)
            $table->string('sponsor_name')->nullable();
            $table->text('sponsor_address')->nullable();
            $table->string('sponsor_phone')->nullable();
            $table->string('sponsor_email')->nullable();
            $table->string('sponsor_relationship')->nullable();
            
            // Documents joints
            $table->json('required_documents')->nullable(); // Liste des documents requis
            $table->json('submitted_documents')->nullable(); // Documents soumis
            $table->json('document_paths')->nullable(); // Chemins des fichiers uploadés
            
            // Workflow et statuts
            $table->enum('status', [
                'draft', 'submitted', 'under_review', 'additional_docs_required',
                'interview_scheduled', 'approved', 'rejected', 'issued', 
                'collected', 'cancelled'
            ])->default('draft');
            $table->text('status_notes')->nullable();
            $table->datetime('interview_date')->nullable();
            $table->text('interview_notes')->nullable();
            
            // Décision
            $table->enum('decision', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('decision_reason')->nullable();
            $table->date('visa_issue_date')->nullable();
            $table->date('visa_expiry_date')->nullable();
            $table->string('visa_number')->nullable();
            $table->integer('visa_entries')->nullable(); // 1, 2, multiple
            
            // Frais et paiement
            $table->decimal('application_fee', 8, 2)->default(0);
            $table->decimal('processing_fee', 8, 2)->default(0);
            $table->decimal('total_amount', 8, 2)->default(0);
            $table->enum('payment_status', ['pending', 'partial', 'paid', 'refunded'])->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->datetime('payment_date')->nullable();
            
            // Livraison
            $table->enum('delivery_method', ['pickup', 'mail', 'courier'])->default('pickup');
            $table->text('delivery_address')->nullable();
            $table->datetime('delivered_at')->nullable();
            $table->string('delivered_to')->nullable();
            $table->text('delivery_notes')->nullable();
            
            // Relations SIGESC
            $table->string('consular_card_number')->nullable(); // Lien avec carte consulaire
            $table->foreignId('citizen_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('department_id')->constrained(); // Département Visas
            $table->foreignId('consular_post_id')->constrained();
            
            // Audit trail
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->datetime('reviewed_at')->nullable();
            $table->datetime('approved_at')->nullable();
            
            // Métadonnées
            $table->string('primary_language', 2)->default('fr');
            $table->string('secondary_language', 2)->nullable();
            $table->json('metadata')->nullable(); // Données additionnelles flexibles
            
            $table->timestamps();
            
            // Index pour performance
            $table->index(['status', 'created_at']);
            $table->index(['visa_type', 'status']);
            $table->index(['consular_post_id', 'status']);
            $table->index(['applicant_passport_number']);
            $table->index(['application_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visa_applications');
    }
};
