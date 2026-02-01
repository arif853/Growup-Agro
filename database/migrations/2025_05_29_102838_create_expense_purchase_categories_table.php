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
        Schema::create('expense_purchase_categories', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['expense', 'purchase']);
            $table->string('name');
            $table->bigInteger('parent_head_id');
            $table->bigInteger('child_node_id');
            $table->text('description')->nullable();
            $table->enum('status', ['0', '1'])->default('0');
            $table->bigInteger('coa_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_purchase_categories');
    }
};
