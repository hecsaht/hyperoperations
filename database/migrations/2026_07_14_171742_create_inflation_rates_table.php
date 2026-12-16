<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inflation_rates', function (Blueprint $table) {
            $table->id();
            $table->integer('year');
            $table->integer('month'); // 1-12
            $table->decimal('rate', 8, 4); // ej: 2.5 para 2.5%
            $table->string('source', 255)->nullable();
            $table->timestamps();

            $table->unique(['year', 'month']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('inflation_rates');
    }
};
