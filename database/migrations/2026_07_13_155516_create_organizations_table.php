<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('organizations')) {
            Schema::create('organizations', function (Blueprint $table) {
                $table->unsignedInteger('id')->primary();
                $table->string('name', 128);
                $table->string('manager', 16);
                $table->unsignedInteger('status')->default(0);
                $table->string('domain', 256);
                $table->text('extra')->nullable();
                $table->timestamp('created')->nullable();
                $table->timestamp('updated')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('organizations');
    }
};
