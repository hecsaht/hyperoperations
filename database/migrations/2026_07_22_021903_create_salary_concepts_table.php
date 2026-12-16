<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salary_concepts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('type', ['base', 'employee', 'employer']); // base=base, employee=empleado, employer=empleador
            $table->enum('calculation_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 8, 2); // porcentaje (ej: 21.00) o monto fijo
            $table->enum('sign', ['positive', 'negative'])->default('positive'); // solo para employee
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salary_concepts');
    }
};
