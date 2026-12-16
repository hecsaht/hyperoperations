<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('staff')) {
            Schema::create('staff', function (Blueprint $table) {
                $table->unsignedInteger('id')->primary();
                $table->string('username', 32)->unique();
                $table->string('first_name', 32)->nullable();
                $table->string('last_name', 32)->nullable();
                $table->string('email', 128)->nullable();
                $table->boolean('active')->default(true);
                $table->boolean('isadmin')->default(false);
                $table->boolean('isvisible')->default(true);
                $table->timestamp('created')->nullable();
                $table->timestamp('updated')->nullable();
                $table->string('phone', 16)->nullable();
                $table->string('mobile', 16)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('staff');
    }
};
