<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'staff_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedInteger('staff_id')->nullable()->after('email');
                $table->unique('staff_id', 'users_staff_id_unique');
                $table->foreign('staff_id', 'users_staff_id_foreign')
                      ->references('id')
                      ->on('staff')
                      ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'staff_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign('users_staff_id_foreign');
                $table->dropUnique('users_staff_id_unique');
                $table->dropColumn('staff_id');
            });
        }
    }
};
