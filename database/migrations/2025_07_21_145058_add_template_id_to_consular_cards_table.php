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
        Schema::table('consular_cards', function (Blueprint $table) {
            $table->foreignId('template_id')->nullable()->after('citizen_id')->constrained('card_templates')->onDelete('set null');
            $table->string('serial_number')->nullable()->after('card_number');
            $table->string('version')->default('1.0')->after('serial_number');
            
            $table->index('template_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            $table->dropForeign(['template_id']);
            $table->dropColumn(['template_id', 'serial_number', 'version']);
        });
    }
};
