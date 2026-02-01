<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('investor_banks', function (Blueprint $table) {
            $table->id();
            // Link to investor
            $table->unsignedBigInteger('investor_id')->nullable();

            // Bank Account Fields
            $table->string('bank_account_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('routing_no')->nullable();

            // Mobile Banking Fields
            $table->string('bkash_number')->nullable();
            $table->string('rocket_number')->nullable();
            $table->string('nagad_number')->nullable();

            $table->timestamps();

            // Optional: Add foreign key constraint
            $table->foreign('investor_id')->references('id')->on('investors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investor_banks');
    }
};
