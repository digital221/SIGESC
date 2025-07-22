<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixLoginHistoryMigrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Vérifier si la migration existe déjà
        $existingMigration = DB::table('migrations')
            ->where('migration', '2025_06_10_190907_create_login_history_table')
            ->first();
            
        if (!$existingMigration) {
            // Ajouter la migration dans la table des migrations sans exécuter le SQL
            DB::table('migrations')->insert([
                'migration' => '2025_06_10_190907_create_login_history_table',
                'batch' => DB::table('migrations')->max('batch'),
            ]);
            
            $this->command->info('Migration pour login_history marquée comme exécutée avec succès.');
        } else {
            $this->command->info('La migration existe déjà dans la table des migrations.');
        }
    }
}
