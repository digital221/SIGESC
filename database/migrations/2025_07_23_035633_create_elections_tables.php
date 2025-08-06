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
        // Table des élections
        Schema::create('elections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['presidential', 'legislative', 'local', 'referendum']);
            $table->date('election_date');
            $table->time('start_time')->default('08:00:00');
            $table->time('end_time')->default('18:00:00');
            $table->enum('status', ['draft', 'active', 'voting', 'completed', 'cancelled'])->default('draft');
            $table->json('settings')->nullable(); // Configuration spécifique
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['status', 'election_date']);
            $table->index('is_active');
        });

        // Table des candidats
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('party')->nullable();
            $table->text('biography')->nullable();
            $table->string('photo_path')->nullable();
            $table->integer('order_number')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['election_id', 'is_active']);
            $table->index('order_number');
        });

        // Table des bureaux de vote
        Schema::create('voting_stations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('address');
            $table->string('city');
            $table->string('country');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('capacity')->default(500);
            $table->foreignId('consular_post_id')->nullable()->constrained()->onDelete('set null');
            $table->json('equipment')->nullable(); // Matériel disponible
            $table->text('instructions')->nullable();
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->boolean('is_accessible')->default(true); // Accessibilité PMR
            $table->timestamps();
            
            $table->index(['country', 'city']);
            $table->index(['latitude', 'longitude']);
            $table->index('consular_post_id');
        });

        // Table des électeurs inscrits
        Schema::create('voters', function (Blueprint $table) {
            $table->id();
            $table->string('voter_number')->unique(); // Numéro électeur généré
            $table->foreignId('citizen_id')->nullable()->constrained()->onDelete('set null');
            $table->string('nin')->nullable(); // Numéro d'identification nationale
            $table->string('consular_card_number')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('birth_date');
            $table->string('birth_place');
            $table->string('nationality')->default('Sénégalaise');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address');
            $table->string('city');
            $table->string('country');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('id_document_path')->nullable(); // Scan pièce d'identité
            $table->string('photo_path')->nullable();
            $table->foreignId('voting_station_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('assignment_method', ['automatic', 'manual'])->default('automatic');
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'voting_station_id']);
            $table->index(['country', 'city']);
            $table->index(['nin', 'consular_card_number']);
            $table->index(['latitude', 'longitude']);
        });

        // Table des agents électoraux
        Schema::create('electoral_agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('voting_station_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('role', ['president', 'secretary', 'assessor', 'observer', 'security']);
            $table->string('badge_number')->nullable();
            $table->text('responsibilities')->nullable();
            $table->json('schedule')->nullable(); // Planning de présence
            $table->enum('status', ['assigned', 'present', 'absent', 'replaced'])->default('assigned');
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['voting_station_id', 'role']);
            $table->index('status');
        });

        // Table des votes et émargement
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->foreignId('voter_id')->constrained()->onDelete('cascade');
            $table->foreignId('voting_station_id')->constrained()->onDelete('cascade');
            $table->foreignId('candidate_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('vote_type', ['valid', 'blank', 'null'])->default('valid');
            $table->timestamp('voted_at');
            $table->string('signature_path')->nullable(); // Signature électronique
            $table->foreignId('recorded_by')->constrained('users')->onDelete('cascade');
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->unique(['election_id', 'voter_id']); // Un vote par électeur par élection
            $table->index(['voting_station_id', 'voted_at']);
            $table->index(['candidate_id', 'vote_type']);
        });

        // Table des résultats par bureau
        Schema::create('voting_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->foreignId('voting_station_id')->constrained()->onDelete('cascade');
            $table->integer('registered_voters')->default(0);
            $table->integer('total_votes')->default(0);
            $table->integer('valid_votes')->default(0);
            $table->integer('blank_votes')->default(0);
            $table->integer('null_votes')->default(0);
            $table->decimal('participation_rate', 5, 2)->default(0);
            $table->json('candidate_results')->nullable(); // Résultats par candidat
            $table->string('pv_document_path')->nullable(); // PV PDF signé
            $table->enum('status', ['draft', 'submitted', 'validated', 'contested'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('validated_at')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['election_id', 'voting_station_id']);
            $table->index(['status', 'submitted_at']);
        });

        // Table des incidents
        Schema::create('election_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('incident_number')->unique();
            $table->foreignId('election_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('voting_station_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('type', ['fraud', 'technical', 'security', 'procedural', 'other']);
            $table->string('title');
            $table->text('description');
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->json('evidence_files')->nullable(); // Photos, documents
            $table->foreignId('reported_by')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['open', 'investigating', 'resolved', 'closed'])->default('open');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->text('resolution')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'severity']);
            $table->index(['voting_station_id', 'type']);
            $table->index('reported_by');
        });

        // Table des observateurs accrédités
        Schema::create('election_observers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->string('organization');
            $table->string('accreditation_number')->unique();
            $table->json('authorized_stations')->nullable(); // Bureaux autorisés
            $table->enum('access_level', ['read_only', 'export', 'full'])->default('read_only');
            $table->date('valid_from');
            $table->date('valid_until');
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['election_id', 'status']);
            $table->index(['valid_from', 'valid_until']);
        });

        // Table des notifications
        Schema::create('election_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voter_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('type', ['registration_confirmed', 'station_changed', 'vote_reminder', 'results_available', 'incident_alert']);
            $table->enum('channel', ['email', 'whatsapp', 'sms', 'system']);
            $table->string('recipient');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->json('data')->nullable(); // Données additionnelles
            $table->enum('status', ['pending', 'sent', 'delivered', 'failed'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->text('error_message')->nullable();
            $table->integer('retry_count')->default(0);
            $table->timestamps();
            
            $table->index(['status', 'type']);
            $table->index(['channel', 'sent_at']);
            $table->index('recipient');
        });

        // Table des sessions de formation/simulation
        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['agent_training', 'voter_simulation', 'system_test']);
            $table->foreignId('election_id')->nullable()->constrained()->onDelete('set null');
            $table->datetime('scheduled_at');
            $table->integer('duration_minutes')->default(60);
            $table->json('participants')->nullable(); // IDs des participants
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->text('materials')->nullable();
            $table->json('results')->nullable(); // Résultats de la formation
            $table->timestamps();
            
            $table->index(['type', 'status']);
            $table->index('scheduled_at');
        });

        // Table des archives et documents GED
        Schema::create('election_archives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->enum('document_type', ['pv', 'incident_report', 'observer_report', 'legal_document', 'other']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type');
            $table->bigInteger('file_size');
            $table->string('hash')->nullable(); // Hash pour intégrité
            $table->timestamp('signed_at')->nullable();
            $table->string('signature_hash')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->json('metadata')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
            
            $table->index(['election_id', 'document_type']);
            $table->index(['is_public', 'document_type']);
            $table->index('hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('elections_tables');
    }
};
