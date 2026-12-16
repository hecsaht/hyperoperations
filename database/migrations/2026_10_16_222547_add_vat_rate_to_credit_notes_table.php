<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('credit_notes', function (Blueprint $table) {
            if (!Schema::hasColumn('credit_notes', 'vat_rate')) {
                $table->decimal('vat_rate', 8, 2)->default(21.00)->after('amount');
            }
        });
    }

    public function down()
    {
        Schema::table('credit_notes', function (Blueprint $table) {
            if (Schema::hasColumn('credit_notes', 'vat_rate')) {
                $table->dropColumn('vat_rate');
            }
        });
    }
};
