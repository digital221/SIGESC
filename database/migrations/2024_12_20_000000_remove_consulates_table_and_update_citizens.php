<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update citizens table to set all consulate_id to 1 (single consulate)
        if (Schema::hasTable('citizens')) {
            DB::table('citizens')->update(['consulate_id' => 1]);
        }

        // Update consular_cards table to set all consulate_id to 1
        if (Schema::hasTable('consular_cards')) {
            DB::table('consular_cards')->update(['consulate_id' => 1]);
        }

        // Drop the consulates table as we no longer need it
        Schema::dropIfExists('consulates');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate consulates table
        Schema::create('consulates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('consulat');
            $table->string('city');
            $table->string('country');
            $table->string('code')->unique();
            $table->text('address');
            $table->string('phone')->nullable();
            $table->string('fax')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('consul_name')->nullable();
            $table->string('consul_title')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('stamp_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Insert default consulate
        DB::table('consulates')->insert([
            'id' => 1,
            'name' => 'Consulat du Sénégal',
            'type' => 'consulat',
            'city' => 'Paris',
            'country' => 'France',
            'code' => 'PAR',
            'address' => '14 Avenue Robert Schuman, 92100 Boulogne-Billancourt',
            'phone' => '+33 1 47 05 39 45',
            'email' => 'contact@consulat-senegal-paris.fr',
            'website' => 'https://consulat-senegal-paris.fr',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
