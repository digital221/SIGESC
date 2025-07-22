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
        // Étendre l'ENUM status pour inclure tous les statuts nécessaires
        \DB::statement("ALTER TABLE consular_cards MODIFY COLUMN status ENUM(
            'draft',
            'pending', 
            'submitted',
            'validated',
            'approved', 
            'rejected', 
            'printed', 
            'delivered', 
            'expired', 
            'cancelled',
            'renewed',
            'revoked'
        ) NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revenir à l'ENUM original
        \DB::statement("ALTER TABLE consular_cards MODIFY COLUMN status ENUM(
            'pending',
            'approved',
            'rejected',
            'printed',
            'delivered',
            'expired',
            'revoked'
        ) NOT NULL DEFAULT 'pending'");
    }
};
