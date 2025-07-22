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
            // Check if the column exists before trying to drop it
            if (Schema::hasColumn('consular_cards', 'consulate_id')) {
                $table->dropForeign(['consulate_id']);
                $table->dropColumn('consulate_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            $table->unsignedBigInteger('consulate_id')->nullable();
        });
    }
};
