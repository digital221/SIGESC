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
        // Table des créneaux horaires
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->string('service_type'); // visa, carte_consulaire, etat_civil, etc.
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('capacity')->default(1); // Nombre de personnes max
            $table->integer('booked')->default(0); // Nombre de réservations
            $table->boolean('is_available')->default(true);
            $table->string('status')->default('active'); // active, blocked, maintenance
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['service_type', 'date', 'is_available']);
            $table->index(['date', 'start_time']);
        });

        // Table des rendez-vous
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_number')->unique(); // RDV-2025-AMB-0001
            $table->foreignId('time_slot_id')->constrained('time_slots')->onDelete('cascade');
            $table->foreignId('citizen_id')->nullable()->constrained('citizens')->onDelete('set null');
            $table->string('service_type'); // Type de service demandé
            $table->enum('booking_method', ['online', 'phone', 'walk_in', 'agent'])->default('online');
            
            // Informations du demandeur (si pas de citizen_id)
            $table->string('citizen_name')->nullable();
            $table->string('citizen_email')->nullable();
            $table->string('citizen_phone')->nullable();
            $table->string('citizen_card_number')->nullable(); // Numéro carte consulaire
            
            // Détails du rendez-vous
            $table->text('purpose')->nullable(); // Objet du rendez-vous
            $table->json('required_documents')->nullable(); // Documents à apporter
            $table->text('special_requests')->nullable();
            $table->decimal('estimated_fee', 10, 2)->nullable();
            
            // Workflow et statuts
            $table->enum('status', [
                'scheduled', 'confirmed', 'checked_in', 'in_progress', 
                'completed', 'no_show', 'cancelled', 'rescheduled'
            ])->default('scheduled');
            $table->enum('priority', ['normal', 'urgent', 'vip'])->default('normal');
            
            // Timestamps du workflow
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            // Gestion des notifications
            $table->boolean('reminder_sent')->default(false);
            $table->timestamp('reminder_sent_at')->nullable();
            $table->boolean('confirmation_sent')->default(false);
            $table->timestamp('confirmation_sent_at')->nullable();
            
            // Métadonnées
            $table->text('cancellation_reason')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable(); // Données additionnelles
            $table->foreignId('assigned_to')->nullable()->constrained('users'); // Agent assigné
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['status', 'scheduled_at']);
            $table->index(['service_type', 'status']);
            $table->index(['citizen_card_number']);
            $table->index(['created_at']);
        });

        // Table des logs d'accueil (scan QR, arrivées)
        Schema::create('reception_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_type'); // check_in, check_out, scan_qr, walk_in
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('cascade');
            $table->foreignId('citizen_id')->nullable()->constrained('citizens')->onDelete('set null');
            $table->string('citizen_card_number')->nullable();
            $table->string('citizen_name')->nullable();
            
            // Détails de l'accueil
            $table->string('service_requested')->nullable();
            $table->enum('reception_method', ['qr_scan', 'manual_entry', 'appointment', 'walk_in']);
            $table->timestamp('arrival_time');
            $table->timestamp('service_start_time')->nullable();
            $table->timestamp('service_end_time')->nullable();
            $table->integer('waiting_time_minutes')->nullable(); // Calculé automatiquement
            $table->integer('service_time_minutes')->nullable(); // Temps de service
            
            // Informations de l'agent d'accueil
            $table->foreignId('reception_agent_id')->constrained('users');
            $table->foreignId('service_agent_id')->nullable()->constrained('users');
            
            // Satisfaction et feedback
            $table->integer('satisfaction_rating')->nullable(); // 1-5
            $table->text('feedback')->nullable();
            $table->enum('service_quality', ['excellent', 'good', 'average', 'poor'])->nullable();
            
            // Métadonnées
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable(); // Données QR, etc.
            $table->timestamps();
            
            // Index pour analytics
            $table->index(['log_type', 'arrival_time']);
            $table->index(['service_requested', 'created_at']);
            $table->index(['reception_agent_id', 'created_at']);
        });

        // Table des paramètres de créneaux par service
        Schema::create('service_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('service_type'); // visa, carte_consulaire, etc.
            $table->string('day_of_week'); // monday, tuesday, etc.
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('slot_duration_minutes')->default(30); // Durée d'un créneau
            $table->integer('max_appointments_per_slot')->default(1);
            $table->integer('buffer_time_minutes')->default(5); // Temps entre créneaux
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            // Contrainte unique pour éviter les doublons
            $table->unique(['service_type', 'day_of_week', 'start_time']);
        });

        // Table des jours fériés et fermetures exceptionnelles
        Schema::create('schedule_exceptions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type', ['holiday', 'closure', 'reduced_hours', 'special_event']);
            $table->string('title'); // Nom du jour férié ou événement
            $table->text('description')->nullable();
            $table->time('alternative_start_time')->nullable(); // Pour reduced_hours
            $table->time('alternative_end_time')->nullable();
            $table->boolean('affects_all_services')->default(true);
            $table->json('affected_services')->nullable(); // Services spécifiques si pas tous
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['date', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments_tables');
    }
};
