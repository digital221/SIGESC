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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('consular_post_id')->nullable()->constrained()->onDelete('set null');
            $table->string('preferred_language', 2)->default('fr');
            $table->json('department_access')->nullable(); // Accès multi-départements
            $table->boolean('is_department_admin')->default(false);
            $table->timestamp('last_activity_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['consular_post_id']);
            $table->dropColumn([
                'department_id', 'consular_post_id', 'preferred_language',
                'department_access', 'is_department_admin', 'last_activity_at'
            ]);
        });
    }
};
