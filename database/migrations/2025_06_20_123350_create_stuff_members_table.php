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
        Schema::create('stuff_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sl_no')->nullable();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->string('designation')->nullable();
            $table->string('address')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_no')->nullable();
            $table->boolean('status')->default(true)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stuff_members');
    }
};
