<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('salary_history', function (Blueprint $table) {
            if (!Schema::hasColumn('salary_history', 'gross_salary')) {
                $table->decimal('gross_salary', 15, 2)->nullable()->after('base_salary');
            }
            if (!Schema::hasColumn('salary_history', 'total_deductions')) {
                $table->decimal('total_deductions', 15, 2)->default(0)->after('gross_salary');
            }
        });
    }

    public function down()
    {
        Schema::table('salary_history', function (Blueprint $table) {
            $table->dropColumn(['gross_salary', 'total_deductions']);
        });
    }
};
