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
        // Ajouter toutes les colonnes qui pourraient manquer
        $columns = [
            'front_template_path' => 'string',
            'back_template_path' => 'string',
            'preview_image_path' => 'string',
            'card_width' => 'decimal',
            'card_height' => 'decimal',
            'dpi' => 'integer'
        ];
        
        Schema::table('card_templates', function (Blueprint $table) use ($columns) {
            foreach ($columns as $column => $type) {
                if (!Schema::hasColumn('card_templates', $column)) {
                    switch ($type) {
                        case 'string':
                            $table->string($column)->nullable();
                            break;
                        case 'decimal':
                            $table->decimal($column, 8, 2)->nullable();
                            break;
                        case 'integer':
                            $table->integer($column)->nullable();
                            break;
                    }
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
