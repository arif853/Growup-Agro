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
        Schema::create('product_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('invoice_no')->nullable();
            $table->float('total_order_price')->default(0);
            $table->float('shipping_charge')->default(0);
            $table->unsignedBigInteger('coupon_code_id')->nullable();
            $table->string('coupon_code', 100)->nullable();
            $table->string('coupon_start_date', 20)->nullable();
            $table->string('coupon_end_date', 20)->nullable();
            $table->float('coupon_flat_price')->nullable();
            $table->string('coupon_percentage', 20)->nullable();
            $table->tinyInteger('flat_or_prcent')->default(1)->nullable()->comment('1 = Flat price coupon, 2 = percentage coupon');
            $table->float('discount')->default(0);
            $table->float('total_payable')->default(0);
            $table->float('total_paid')->default(0);
            $table->longText('delivery_address')->nullable();
            $table->unsignedBigInteger('delivery_area')->nullable();
            $table->string('contact_no', 50)->nullable();
            $table->tinyInteger('payment_type')->default(1)->comment('1 = Cash on delivery, 2 = Online payment, 3 = Pay by wallet');
            $table->longText('comment', 1000)->nullable();
            $table->string('order_completed_at', 20)->nullable();
            $table->tinyInteger('order_status')->default(1)->comment('1 = Order just placed, 2 = Order confirmed, 3 = Order shifted from office, 4 = Order received by customer, 5 = Order canceled, 6 = Order returned');
            $table->unsignedBigInteger('investor_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('investor_id')->references('id')->on('investors');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_orders');
    }
};
