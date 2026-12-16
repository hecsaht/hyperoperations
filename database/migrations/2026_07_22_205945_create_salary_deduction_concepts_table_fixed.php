<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('salary_deduction_concepts')) {
            Schema::create('salary_deduction_concepts', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('staff_id');
                $table->foreignId('salary_concept_id')->constrained()->onDelete('cascade');
                $table->decimal('amount', 15, 2)->default(0);
                $table->boolean('is_percentage')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
                $table->unique(['staff_id', 'salary_concept_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('salary_deduction_concepts');
    }
};
