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
        Schema::create('document_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('color', 7)->default('#6c757d');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('allowed_file_types')->nullable();
            $table->bigInteger('max_file_size')->nullable(); // en bytes
            $table->integer('retention_period')->nullable(); // en mois
            $table->enum('default_classification', ['public', 'internal', 'confidential', 'secret', 'top_secret'])->default('internal');
            $table->boolean('requires_approval')->default(false);
            $table->json('metadata_fields')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('document_categories')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Index
            $table->index(['is_active', 'sort_order']);
            $table->index(['parent_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_categories');
    }
};
