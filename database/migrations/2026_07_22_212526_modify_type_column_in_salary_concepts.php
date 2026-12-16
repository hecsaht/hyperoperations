<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cambiar la columna type de ENUM a VARCHAR(50)
        Schema::table('salary_concepts', function (Blueprint $table) {
            // Si la columna es ENUM, necesitamos cambiar a VARCHAR
            $table->string('type', 50)->change();
        });
    }

    public function down()
    {
        // Revertir a ENUM (solo los valores originales)
        Schema::table('salary_concepts', function (Blueprint $table) {
            $table->enum('type', ['base', 'employee', 'employer'])->change();
        });
    }
};
