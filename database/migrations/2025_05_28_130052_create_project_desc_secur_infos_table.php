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
        Schema::create('project_desc_secur_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_description_id')->constrained('project_details')->onDelete('cascade');

            $table->foreignId('project_security_information_id')->constrained('project_security_information')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_desc_secur_infos');
    }
};
