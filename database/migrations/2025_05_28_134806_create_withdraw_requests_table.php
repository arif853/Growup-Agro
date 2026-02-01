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
        Schema::create('withdraw_requests', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('invoice_no')->nullable();
            $table->unsignedBigInteger('investor_id')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('withdraw_media')->nullable()->comment('1 = Mobile banking, 2 = Bank account');
            $table->timestamp('send_money_at')->nullable();
            $table->string('send_money_mob_number')->nullable();
            $table->string('send_money_mobile_media')->nullable();
            $table->text('send_money_bank_info')->nullable();
            $table->unsignedBigInteger('actioned_by')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('investor_id')->references('id')->on('investors');
            $table->foreign('actioned_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdraw_requests');
    }
};
