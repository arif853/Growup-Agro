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

        Schema::create('investor_nominees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('investor_id');
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->unsignedBigInteger('relation_id'); // From old 'relation_type'
            $table->string('email')->nullable();
            $table->string('contact')->nullable(); // From old 'contact_no'
            $table->string('image')->nullable();
            $table->string('nid')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('investor_id')->references('id')->on('investors')->onDelete('cascade');
            $table->foreign('relation_id')->references('id')->on('relations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investor_nominees');
    }
};
