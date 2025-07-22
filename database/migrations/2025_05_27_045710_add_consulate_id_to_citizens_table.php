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
        Schema::table('citizens', function (Blueprint $table) {
            $table->unsignedBigInteger('consulate_id')->default(1)->after('id');
            $table->date('passport_issue_date')->nullable()->after('passport_expiry');
            $table->string('passport_issue_place')->nullable()->after('passport_issue_date');
            $table->string('passport_scan_path')->nullable()->after('passport_issue_place');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citizens', function (Blueprint $table) {
            $table->dropColumn(['consulate_id', 'passport_issue_date', 'passport_issue_place', 'passport_scan_path']);
        });
    }
};
