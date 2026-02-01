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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_name')->nullable();
            $table->string('slug')->unique();
            $table->string('project_short_name')->nullable();
            $table->string('project_code')->nullable();
            $table->string('project_area')->nullable();
            $table->string('projected')->nullable();
            $table->integer('project_duration_actual')->nullable();
            $table->integer('project_duration_viewer')->nullable();

            // Category
            $table->foreignId('project_category_id')
            ->nullable()
            ->constrained('project_categories')
            ->onDelete('cascade');

            // Parent Project
            $table->unsignedBigInteger('project_id')->nullable();
            $table->foreign('project_id')
                ->references('id')
                ->on('projects')
                ->onDelete('set null');
                // Business Type
            $table->foreignId('business_type_id')
            ->nullable()
            ->constrained('business_types')
            ->cascadeOnDelete();
            $table->string('project_type')->nullable();
            $table->boolean('can_invest')->nullable();
            // Investment Type
            $table->foreignId('investment_type_id')
                ->nullable()
                ->constrained('investment_types')
                ->cascadeOnDelete();
            // Image and Status
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);
            // Investment Fields
            $table->decimal('investment_goal', 15, 2)->nullable(); // Use decimal instead of number
            $table->decimal('min_investment_amount', 15, 2)->nullable();
            $table->string('risk_factor')->nullable();
            $table->integer('repayment_per_year')->nullable();
            $table->decimal('annual_roi')->nullable();
            $table->decimal('investor_roi')->nullable();
            $table->boolean('is_long_term')->default(false);
            $table->string('roi_cycle')->nullable();
            // Dates
            $table->date('project_start_date')->nullable();
            $table->date('project_end_date')->nullable();
            $table->date('roi_start_date')->nullable();
            $table->integer('investment_opportunity_days')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
