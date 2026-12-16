<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salary_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('staff_id');
            $table->integer('year');
            $table->integer('month');
            $table->decimal('base_salary', 15, 2);
            $table->decimal('net_salary', 15, 2);
            $table->decimal('employer_contributions', 15, 2)->default(0);
            $table->json('details')->nullable(); // guarda el desglose completo
            $table->timestamps();

            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
            $table->unique(['staff_id', 'year', 'month']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('salary_history');
    }
};
