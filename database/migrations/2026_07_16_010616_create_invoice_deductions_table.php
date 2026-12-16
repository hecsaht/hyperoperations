<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invoice_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('concept', 100); // ej: "Retención IVA", "Retención Ganancias", "Ingresos Brutos"
            $table->decimal('rate', 8, 2)->nullable(); // porcentaje (ej: 21.00)
            $table->decimal('amount', 15, 2); // monto calculado
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['invoice_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoice_deductions');
    }
};
