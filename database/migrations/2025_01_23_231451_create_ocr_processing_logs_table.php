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
        Schema::create('ocr_processing_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('original_filename');
            $table->bigInteger('file_size')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('success')->default(false);
            $table->decimal('confidence', 5, 2)->nullable();
            $table->integer('pages_processed')->nullable();
            $table->enum('extraction_method', ['tesseract', 'google_vision'])->nullable();
            $table->json('extracted_data')->nullable();
            $table->longText('raw_text')->nullable();
            $table->text('error_message')->nullable();
            $table->decimal('processing_time', 8, 2)->nullable();
            $table->timestamp('reprocessed_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['user_id', 'created_at']);
            $table->index(['success', 'created_at']);
            $table->index('confidence');
            $table->index('extraction_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ocr_processing_logs');
    }
};
