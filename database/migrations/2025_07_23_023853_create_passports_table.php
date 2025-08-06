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
        Schema::create('passports', function (Blueprint $table) {
            $table->id();
            $table->string('passport_number')->unique();
            $table->string('application_number')->unique();
            $table->foreignId('citizen_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Agent qui traite
            
            // Type de document
            $table->enum('document_type', ['passport', 'national_id'])->default('passport');
            $table->enum('request_type', ['new', 'renewal', 'replacement', 'correction']);
            
            // Informations personnelles
            $table->string('first_name');
            $table->string('last_name');
            $table->date('birth_date');
            $table->string('birth_place');
            $table->enum('gender', ['M', 'F']);
            $table->string('nationality')->default('Sénégalaise');
            
            // Adresse actuelle
            $table->text('current_address');
            $table->string('current_city');
            $table->string('current_country');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            
            // Informations parents
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            
            // Ancien passeport (si renouvellement)
            $table->string('old_passport_number')->nullable();
            $table->date('old_passport_issue_date')->nullable();
            $table->date('old_passport_expiry_date')->nullable();
            
            // Nouveau passeport
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('issuing_authority')->default('Consulat Général du Sénégal');
            
            // Workflow et statut
            $table->enum('status', [
                'draft', 'submitted', 'under_review', 'documents_required',
                'approved', 'printed', 'ready_for_collection', 'collected',
                'rejected', 'cancelled'
            ])->default('draft');
            
            // Dates importantes
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamp('collected_at')->nullable();
            
            // Frais et paiement
            $table->decimal('fees', 10, 2)->default(0);
            $table->decimal('urgent_fees', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->boolean('is_urgent')->default(false);
            $table->enum('payment_status', ['pending', 'paid', 'refunded'])->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            
            // Documents joints
            $table->json('documents')->nullable(); // Stockage des chemins des documents
            
            // Observations et notes
            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Métadonnées
            $table->string('created_by_type')->default('App\\Models\\User');
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            
            // Index pour optimiser les recherches
            $table->index(['status', 'created_at']);
            $table->index(['citizen_id', 'document_type']);
            $table->index(['passport_number']);
            $table->index(['application_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passports');
    }
};
