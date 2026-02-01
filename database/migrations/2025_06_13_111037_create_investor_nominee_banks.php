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
        Schema::create('investor_nominee_banks', function (Blueprint $table) {
           $table->id();
            $table->unsignedBigInteger('investor_nominee_id');
            $table->string('bank_account_name')->nullable();
            $table->string('bank_name')->nullable(); // From old 'bank_info'
            $table->string('branch_name')->nullable(); // From old 'bank_branch_info'
            $table->string('account_number')->nullable(); // From old 'bank_account_no'

            // For mobile banking
            $table->string('bkash_number')->nullable();
            $table->string('rocket_number')->nullable();
            $table->string('nagad_number')->nullable();
            // Foreign key
            $table->foreign('investor_nominee_id')->references('id')->on('investor_nominees')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investor_nominee_banks');
    }
};
