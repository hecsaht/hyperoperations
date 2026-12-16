<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('item_name', 200);
            $table->text('description')->nullable();
            $table->decimal('unit_price', 15, 2);
            $table->decimal('quantity', 10, 2)->default(1);
            $table->string('currency', 3)->default('USD');
            $table->timestamps();

            $table->index(['invoice_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoice_items');
    }
};
