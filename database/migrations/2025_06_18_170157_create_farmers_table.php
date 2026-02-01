<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('farmers', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('contact_number');
        $table->string('district')->nullable();
        $table->string('address')->nullable();
        $table->enum('gender', ['male', 'female', 'others'])->nullable();
        $table->string('email')->nullable();
        $table->string('nid_number')->nullable();
        $table->enum('status', [1, 0])->default(1);
        $table->string('image')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
