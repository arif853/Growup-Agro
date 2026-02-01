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
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('invoice_no')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('trx_id')->nullable();
            $table->foreignId('wallet_id')->constrained('wallets');
            $table->enum('type', ['recharge', 'deposit', 'withdraw', 'investment', 'project_roi', 'project_capital_back_to_wallet','others']);
            $table->decimal('amount', 15, 2);
            $table->enum('direction', ['in', 'out']);
            $table->unsignedBigInteger('credit_account_id')->nullable();
            $table->unsignedBigInteger('debit_account_id')->nullable();
            $table->text('note')->nullable();
            $table->unsignedBigInteger('recharge_id')->nullable();
            $table->unsignedBigInteger('deposit_request_id')->nullable();
            $table->unsignedBigInteger('withdraw_request_id')->nullable();
            $table->timestamps();

            // 1 = direct cash received in office, 2 = withdraw, 3 = project ROI, 4 = amount added through bank,
            // 5 = cash received through payment gateway, 6 = Invest into a project, 7 = Order a property,
            // 8 = Balance deduct from wallet, 9 = Project capital back to wallet, 10 = Product order paid,
            // 11 = Product order amount return to wallet

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
