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
        Schema::create('advisory_committees', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('designation', 100)->nullable();
            $table->tinyInteger('sl_no')->default(1);
            $table->string('address', 300)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('contact_no', 50)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->string('image', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advisory_committees');
    }
};
