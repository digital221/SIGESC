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
        Schema::create('legalizations', function (Blueprint $table) {
            $table->id();
            
            // Numéro de demande unique
            $table->string('application_number')->unique();
            
            // Type et catégorie de légalisation
            $table->enum('legalization_type', [
                'apostille',
                'consular_legalization',
                'authentication',
                'certification',
                'translation_certification'
            ]);
            $table->enum('document_category', [
                'civil_status',
                'educational',
                'commercial',
                'judicial',
                'administrative',
                'medical',
                'other'
            ]);
            
            // Informations du demandeur
            $table->string('applicant_first_name');
            $table->string('applicant_last_name');
            $table->date('applicant_birth_date')->nullable();
            $table->string('applicant_birth_place')->nullable();
            $table->string('applicant_nationality')->nullable();
            $table->enum('applicant_gender', ['M', 'F'])->nullable();
            $table->string('applicant_id_number')->nullable();
            $table->string('applicant_passport_number')->nullable();
            $table->string('applicant_address');
            $table->string('applicant_city');
            $table->string('applicant_country');
            $table->string('applicant_postal_code')->nullable();
            $table->string('applicant_phone');
            $table->string('applicant_email');
            
            // Détails du document à légaliser
            $table->string('document_title');
            $table->text('document_description')->nullable();
            $table->string('document_issuing_authority')->nullable();
            $table->date('document_issue_date')->nullable();
            $table->string('document_language');
            $table->boolean('translation_required')->default(false);
            $table->string('translation_target_language')->nullable();
            $table->integer('number_of_copies')->default(1);
            
            // Informations sur l'utilisation
            $table->string('intended_use');
            $table->string('destination_country');
            $table->text('additional_notes')->nullable();
            
            // Workflow et statuts
            $table->enum('status', [
                'draft',
                'submitted',
                'document_received',
                'under_review',
                'translation_in_progress',
                'ready_for_legalization',
                'legalized',
                'ready_for_collection',
                'completed',
                'rejected',
                'cancelled'
            ])->default('draft');
            
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('document_received_at')->nullable();
            $table->timestamp('review_started_at')->nullable();
            $table->timestamp('legalized_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            // Informations de traitement
            $table->text('review_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->string('legalization_reference')->nullable();
            $table->json('required_documents')->nullable();
            $table->json('submitted_documents')->nullable();
            
            // Informations financières
            $table->decimal('base_fee', 10, 2)->default(0);
            $table->decimal('translation_fee', 10, 2)->default(0);
            $table->decimal('urgency_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('payment_status', ['pending', 'paid', 'refunded'])->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamp('payment_date')->nullable();
            
            // Informations de livraison
            $table->enum('delivery_method', ['pickup', 'mail', 'courier'])->default('pickup');
            $table->text('delivery_address')->nullable();
            $table->string('tracking_number')->nullable();
            $table->timestamp('delivery_date')->nullable();
            
            // Urgence et priorité
            $table->boolean('is_urgent')->default(false);
            $table->enum('priority_level', ['normal', 'high', 'urgent'])->default('normal');
            $table->date('requested_completion_date')->nullable();
            
            // Relations
            $table->foreignId('citizen_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('department_id')->constrained();
            $table->foreignId('consular_post_id')->constrained();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('legalized_by')->nullable()->constrained('users')->onDelete('set null');
            
            // Métadonnées
            $table->string('primary_language', 2)->default('fr');
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            
            // Index pour les performances
            $table->index(['status', 'consular_post_id']);
            $table->index(['legalization_type', 'status']);
            $table->index(['created_at', 'status']);
            $table->index(['applicant_email']);
            $table->index(['application_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legalizations');
    }
};
