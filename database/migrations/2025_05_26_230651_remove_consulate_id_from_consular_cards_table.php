<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['consulate_id']);
            // Then drop the column
            $table->dropColumn('consulate_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            // Re-add the column and foreign key constraint
            $table->foreignId('consulate_id')->nullable()->constrained()->onDelete('set null');
        });
    }
};
