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
        Schema::create('social_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique(); // Numéro de dossier unique
            $table->foreignId('citizen_id')->constrained()->onDelete('cascade');
            $table->foreignId('consular_post_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            
            // Informations du cas
            $table->enum('case_type', [
                'assistance',
                'repatriation', 
                'emergency_aid',
                'social_support',
                'medical_assistance',
                'legal_aid',
                'family_reunification',
                'other'
            ]);
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->enum('status', [
                'draft',
                'submitted', 
                'under_review',
                'approved',
                'in_progress',
                'completed',
                'rejected',
                'cancelled'
            ])->default('draft');
            
            // Détails du cas
            $table->string('title');
            $table->text('description');
            $table->text('circumstances')->nullable(); // Circonstances détaillées
            $table->json('contact_info')->nullable(); // Infos contact d'urgence
            $table->json('family_situation')->nullable(); // Situation familiale
            
            // Assistance demandée
            $table->decimal('amount_requested', 10, 2)->nullable();
            $table->string('currency', 3)->default('EUR');
            $table->text('assistance_details')->nullable();
            $table->json('documents_required')->nullable();
            $table->json('documents_provided')->nullable();
            
            // Évaluation et décision
            $table->text('evaluation_notes')->nullable();
            $table->decimal('amount_approved', 10, 2)->nullable();
            $table->text('approval_conditions')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('decision_date')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->onDelete('set null');
            
            // Suivi et résolution
            $table->text('action_taken')->nullable();
            $table->json('follow_up_actions')->nullable();
            $table->timestamp('resolution_date')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->integer('satisfaction_rating')->nullable(); // 1-5
            $table->text('feedback')->nullable();
            
            // Métadonnées
            $table->json('metadata')->nullable(); // Données additionnelles
            $table->boolean('is_confidential')->default(false);
            $table->boolean('requires_follow_up')->default(false);
            $table->timestamp('follow_up_date')->nullable();
            $table->text('internal_notes')->nullable();
            
            $table->timestamps();
            
            // Index pour les performances
            $table->index(['case_type', 'status']);
            $table->index(['priority', 'created_at']);
            $table->index(['assigned_to', 'status']);
            $table->index(['consular_post_id', 'case_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_cases');
    }
};
