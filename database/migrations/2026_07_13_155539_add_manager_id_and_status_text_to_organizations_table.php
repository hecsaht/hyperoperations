<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('organizations', function (Blueprint $table) {
            if (!Schema::hasColumn('organizations', 'manager_id')) {
                $table->unsignedInteger('manager_id')->nullable()->after('manager');
            }
            if (!Schema::hasColumn('organizations', 'status_text')) {
                $table->string('status_text', 50)->nullable()->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('organizations', function (Blueprint $table) {
            if (Schema::hasColumn('organizations', 'manager_id')) {
                $table->dropColumn('manager_id');
            }
            if (Schema::hasColumn('organizations', 'status_text')) {
                $table->dropColumn('status_text');
            }
        });
    }
};
