<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('channel'); // email, whatsapp, sms, etc.
            $table->string('type'); // ex: user_created, card_expiry, etc.
            $table->string('name'); // Nom lisible
            $table->string('subject')->nullable(); // Pour email
            $table->text('content'); // Contenu du template
            $table->json('variables')->nullable(); // Variables disponibles
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('notification_templates');
    }
};
