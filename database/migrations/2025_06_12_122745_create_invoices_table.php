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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_no')->unique()->nullable();
            $table->tinyInteger('type')->comment(' 	1 = direct cash received in office, 2 = withdraw, 3 = project ROI, 4 = amount added through bank, 5 = cash received through payment gateway, 6 = Invest into a project, 7 = Order a property, 8 = Project capital back to wallet , 9 = Order a product ' );
            $table->decimal('amount', 15, 2);
            $table->unsignedBigInteger('investor_id')->nullable();
            $table->unsignedBigInteger('farmer_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('investment_id')->nullable();
            $table->unsignedBigInteger('property_order_id')->nullable();
            $table->foreignId('deposit_request_id')->nullable()->constrained('deposit_requests')->onDelete('cascade');
            $table->foreignId('withdraw_request_id')->nullable()->constrained('withdraw_requests')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
