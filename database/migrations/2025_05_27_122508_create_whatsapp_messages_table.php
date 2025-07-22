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
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->string('to_number');
            $table->text('message');
            $table->string('type')->default('text'); // text, image, document
            $table->string('template')->nullable(); // template name if used
            $table->string('status'); // sent, failed, pending
            $table->string('message_id')->nullable(); // UltraMsg message ID
            $table->json('response')->nullable(); // Full API response
            $table->string('error')->nullable(); // Error message if failed
            $table->foreignId('citizen_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('consular_card_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Who sent it
            $table->timestamps();

            $table->index(['to_number', 'created_at']);
            $table->index('status');
            $table->index('template');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
