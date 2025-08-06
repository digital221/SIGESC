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
        // Ajouter soft deletes aux tables Elections
        $tables = [
            'elections',
            'candidates', 
            'voters',
            'voting_stations',
            'election_observers',
            'electoral_agents',
            'election_incidents',
            'votes',
            'voting_results'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer les colonnes deleted_at
        $tables = [
            'elections',
            'candidates', 
            'voters',
            'voting_stations',
            'election_observers',
            'electoral_agents',
            'election_incidents',
            'votes',
            'voting_results'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropSoftDeletes();
                });
            }
        }
    }
};
