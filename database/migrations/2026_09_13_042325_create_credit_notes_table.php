<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('organization_id');
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('credit_note_number', 50)->unique();
            $table->date('issue_date');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('ARS');
            $table->string('reason', 200)->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'applied', 'cancelled'])->default('applied');
            $table->timestamps();

            $table->foreign('organization_id')
                  ->references('id')
                  ->on('organizations')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('credit_notes');
    }
};
