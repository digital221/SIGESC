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
        // First, update existing data to use M/F instead of male/female
        DB::table('citizens')->where('gender', 'male')->update(['gender' => 'M']);
        DB::table('citizens')->where('gender', 'female')->update(['gender' => 'F']);

        // Then change the column type
        Schema::table('citizens', function (Blueprint $table) {
            $table->enum('gender', ['M', 'F'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First change the column back
        Schema::table('citizens', function (Blueprint $table) {
            $table->enum('gender', ['male', 'female', 'other'])->change();
        });

        // Then update the data back
        DB::table('citizens')->where('gender', 'M')->update(['gender' => 'male']);
        DB::table('citizens')->where('gender', 'F')->update(['gender' => 'female']);
    }
};
