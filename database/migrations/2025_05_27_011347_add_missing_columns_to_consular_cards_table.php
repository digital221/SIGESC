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
            // Add card_type column if it doesn't exist
            if (!Schema::hasColumn('consular_cards', 'card_type')) {
                $table->string('card_type')->default('standard')->after('card_number');
            }

            // Add valid_until column if it doesn't exist
            if (!Schema::hasColumn('consular_cards', 'valid_until')) {
                $table->date('valid_until')->nullable()->after('expiry_date');
            }

            // Add signature_path column if it doesn't exist
            if (!Schema::hasColumn('consular_cards', 'signature_path')) {
                $table->string('signature_path')->nullable()->after('mrz_data');
            }

            // Add consul_signature_path column if it doesn't exist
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
            if (Schema::hasColumn('consular_cards', 'card_type')) {
                $table->dropColumn('card_type');
            }

            if (Schema::hasColumn('consular_cards', 'valid_until')) {
                $table->dropColumn('valid_until');
            }

            if (Schema::hasColumn('consular_cards', 'signature_path')) {
                $table->dropColumn('signature_path');
            }

            if (Schema::hasColumn('consular_cards', 'consul_signature_path')) {
                $table->dropColumn('consul_signature_path');
            }
        });
    }
};
