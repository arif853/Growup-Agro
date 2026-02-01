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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->nullable();
            $table->string('slogan')->nullable();
            $table->string('address')->nullable();
            $table->text('company_bank_info')->nullable();
            $table->string('website')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('youtube')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('authority_signature')->nullable();
            $table->string('app_login_banner')->nullable();
            $table->string('app_login_logo')->nullable();
            $table->string('growup_invoice_logo')->nullable();
            $table->string('properties_invoice_logo')->nullable();
            $table->string('social_share_logo')->nullable();
            $table->text('footer_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
