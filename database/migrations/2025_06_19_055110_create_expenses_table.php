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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_category')->nullable();
            $table->foreignId('chart_of_accounts_id')->nullable();
            $table->foreignId('cash_and_bank_accounts_id')->nullable();
            $table->string('transaction_date')->nullable();
            $table->decimal('expense_amount', 10, 2)->nullable();
            $table->string('expense_for')->nullable();
            $table->foreignId('expense_by')->nullable();
            $table->foreignId('created_by')->nullable();
            $table->string('description')->nullable();
            $table->boolean('status')->default(true);
            $table->foreignId('updated_by')->nullable();
            $table->foreignId('deleted_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
