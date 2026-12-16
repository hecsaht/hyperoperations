<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary(); // ticket_id de osTicket
            $table->string('number', 30)->unique();
            $table->unsignedInteger('organization_id')->nullable();
            $table->unsignedInteger('status_id');
            $table->timestamp('created')->nullable();
            $table->timestamp('updated')->nullable();
            $table->timestamp('closed')->nullable();
            $table->timestamps(); // created_at, updated_at de Laravel
    
            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('set null');
            $table->foreign('status_id')->references('id')->on('ticket_statuses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
