<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salary_employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('staff_id');
            $table->decimal('base_salary', 15, 2)->default(0);
            $table->date('effective_date');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
            $table->index(['staff_id', 'effective_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('salary_employees');
    }
};
