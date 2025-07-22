<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            // $table->string('status')->default('draft');
            // $table->foreignId('submitted_by')->nullable()->constrained('users');
            // $table->foreignId('validated_by')->nullable()->constrained('users');
            // $table->foreignId('approved_by')->nullable()->constrained('users');
            // $table->foreignId('rejected_by')->nullable()->constrained('users');
            // $table->text('rejection_reason')->nullable();
            // $table->timestamp('submitted_at')->nullable();
            // $table->timestamp('validated_at')->nullable();
            // $table->timestamp('approved_at')->nullable();
            // $table->timestamp('rejected_at')->nullable();
        });

        Schema::create('consular_card_validation_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consular_card_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained();
            $table->string('action'); // submitted, validated, approved, rejected
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('consular_cards', function (Blueprint $table) {
            // $table->dropForeign(['submitted_by']);
            // $table->dropForeign(['validated_by']);
            // $table->dropForeign(['approved_by']);
            // $table->dropForeign(['rejected_by']);
            // $table->dropColumn([
            //     'submitted_by',
            //     'validated_by',
            //     'approved_by',
            //     'rejected_by',
            //     'rejection_reason',
            //     'submitted_at',
            //     'validated_at',
            //     'approved_at',
            //     'rejected_at'
            // ]);
        });

        Schema::dropIfExists('consular_card_validation_histories');
    }
};
