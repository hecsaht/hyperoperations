<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('organization_cdata')) {
            Schema::create('organization_cdata', function (Blueprint $table) {
                $table->unsignedInteger('org_id')->primary();
                $table->mediumText('name')->nullable();
                $table->mediumText('address')->nullable();
                $table->mediumText('phone')->nullable();
                $table->mediumText('website')->nullable();
                $table->mediumText('notes')->nullable();
                $table->timestamps();

                $table->foreign('org_id')
                      ->references('id')
                      ->on('organizations')
                      ->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('organization_cdata');
    }
};
