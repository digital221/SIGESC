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
        // Vérifier et créer seulement les tables manquantes pour éviter les conflits
        
        // Les tables documents et document_folders existent déjà, on crée seulement les nouvelles

        // Table des accès aux documents
        Schema::create('document_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('action'); // view, download, edit, delete, share
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->json('additional_data')->nullable();
            $table->timestamp('accessed_at');
            $table->timestamps();
            
            $table->index(['document_id', 'action']);
            $table->index(['user_id', 'accessed_at']);
            $table->index('accessed_at');
        });

        // Table des partages de documents
        Schema::create('document_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('shared_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('shared_with')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('share_token')->unique()->nullable(); // Pour partage public
            $table->string('share_type'); // user, public, link
            $table->json('permissions'); // read, download, comment
            $table->text('message')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('access_count')->default(0);
            $table->integer('max_access_count')->nullable();
            $table->timestamp('last_accessed_at')->nullable();
            $table->timestamps();
            
            $table->index(['document_id', 'is_active']);
            $table->index(['shared_with', 'is_active']);
            $table->index('share_token');
            $table->index('expires_at');
        });

        // Table des commentaires sur documents
        Schema::create('document_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('parent_id')->nullable(); // Pour réponses
            $table->text('comment');
            $table->json('attachments')->nullable();
            $table->boolean('is_internal')->default(true);
            $table->timestamps();
            
            $table->foreign('parent_id')->references('id')->on('document_comments')->onDelete('cascade');
            $table->index(['document_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });

        // Table des favoris
        Schema::create('document_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['document_id', 'user_id']);
        });

        // Table des notifications de documents
        Schema::create('document_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('notification_type'); // expiry, approval, comment, share
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'is_read']);
            $table->index(['document_id', 'notification_type']);
        });

        // Table des templates de documents
        Schema::create('document_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category');
            $table->string('file_path');
            $table->string('mime_type');
            $table->json('placeholders')->nullable(); // Variables à remplacer
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('consular_post_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index(['consular_post_id', 'category']);
            $table->index(['is_active']);
        });

        // Table des workflows de documents
        Schema::create('document_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->onDelete('cascade');
            $table->string('workflow_name');
            $table->string('current_step');
            $table->json('steps_data')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('due_date')->nullable();
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['document_id', 'status']);
            $table->index(['assigned_to', 'status']);
            $table->index(['due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_management_tables');
    }
};
