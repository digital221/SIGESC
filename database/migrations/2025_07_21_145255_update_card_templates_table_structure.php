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
        Schema::table('card_templates', function (Blueprint $table) {
            // Ajouter les colonnes manquantes si elles n'existent pas
            if (!Schema::hasColumn('card_templates', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('card_templates', 'template_type')) {
                $table->enum('template_type', ['consular', 'diplomatic', 'service'])->default('consular')->after('description');
            }
            if (!Schema::hasColumn('card_templates', 'front_template')) {
                $table->longText('front_template')->nullable()->after('template_type');
            }
            if (!Schema::hasColumn('card_templates', 'back_template')) {
                $table->longText('back_template')->nullable()->after('front_template');
            }
            if (!Schema::hasColumn('card_templates', 'styles')) {
                $table->longText('styles')->nullable()->after('back_template');
            }
            if (!Schema::hasColumn('card_templates', 'dimensions')) {
                $table->json('dimensions')->nullable()->after('styles');
            }
            if (!Schema::hasColumn('card_templates', 'colors')) {
                $table->json('colors')->nullable()->after('dimensions');
            }
            if (!Schema::hasColumn('card_templates', 'fonts')) {
                $table->json('fonts')->nullable()->after('colors');
            }
            if (!Schema::hasColumn('card_templates', 'security_features')) {
                $table->json('security_features')->nullable()->after('fonts');
            }
            if (!Schema::hasColumn('card_templates', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('security_features');
            }
            if (!Schema::hasColumn('card_templates', 'version')) {
                $table->string('version')->default('1.0')->after('is_active');
            }
            if (!Schema::hasColumn('card_templates', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('version')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('card_templates', 'updated_by')) {
                $table->foreignId('updated_by')->nullable()->after('created_by')->constrained('users')->onDelete('set null');
            }
            
            // Ajouter les index si ils n'existent pas
            if (!Schema::hasIndex('card_templates', ['template_type', 'is_active'])) {
                $table->index(['template_type', 'is_active']);
            }
            if (!Schema::hasIndex('card_templates', 'created_by')) {
                $table->index('created_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
