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
        Schema::create('project_investments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id');
            $table->string('transaction_id')->unique()->nullable();
            $table->unsignedBigInteger('investor_id');
            $table->decimal('amount', 15, 2);
            $table->date('investment_date');
            $table->unsignedInteger('invoice_no')->unique()->nullable();
            $table->tinyInteger('investment_media')->comment('1 = By wallet, 2 = By payment gateway');
            $table->boolean('roi_disbursement')->default(false);
            $table->boolean('run_roi_calc')->default(true);
            $table->timestamps();

            // Foreign keys (optional, based on your models)
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('investor_id')->references('id')->on('investors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_investments');
    }
};
