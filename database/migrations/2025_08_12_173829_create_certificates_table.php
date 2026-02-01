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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('issuing_authority');
            $table->text('description')->nullable();
            $table->string('image'); // Path to the main, high-res image
            $table->string('thumbnail')->nullable(); // Path to the smaller grid thumbnail
            $table->boolean('status')->default(true); // To easily show/hide certificates
            $table->integer('order')->default(0); // For custom sorting
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
