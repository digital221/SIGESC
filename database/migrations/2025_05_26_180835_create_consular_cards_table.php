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
        Schema::create('consular_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('citizen_id')->constrained()->onDelete('cascade');
            $table->foreignId('consulate_id')->constrained()->onDelete('cascade');
            $table->string('card_number')->unique(); // Format: CGSNY/0659/2025
            $table->date('issue_date');
            $table->date('expiry_date');
            $table->enum('status', ['pending', 'approved', 'rejected', 'printed', 'delivered', 'expired', 'revoked'])->default('pending');
            $table->string('qr_code_path')->nullable();
            $table->string('barcode_path')->nullable();
            $table->string('mrz_data')->nullable(); // Machine Readable Zone data
            $table->text('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('printed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('delivered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->boolean('is_renewal')->default(false);
            $table->foreignId('renewed_from')->nullable()->constrained('consular_cards')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consular_cards');
    }
};
