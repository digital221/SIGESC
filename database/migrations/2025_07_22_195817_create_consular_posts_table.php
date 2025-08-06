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
        Schema::create('consular_posts', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ex: Consulat Général de Paris
            $table->string('code', 10)->unique(); // Ex: PAR, LON, NYC
            $table->string('type')->default('consulat'); // consulat, ambassade
            $table->string('country');
            $table->string('city');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('primary_language', 2)->default('fr');
            $table->string('secondary_language', 2)->nullable(); // configurable
            $table->json('working_hours')->nullable();
            $table->string('timezone')->default('Europe/Paris');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consular_posts');
    }
};
