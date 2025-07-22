<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddConsulSignatureToConsularCardsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            if (!Schema::hasColumn('consular_cards', 'consul_signature_path')) {
                $table->string('consul_signature_path')->nullable()->after('signature_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            if (Schema::hasColumn('consular_cards', 'consul_signature_path')) {
                $table->dropColumn('consul_signature_path');
            }
        });
    }
}
