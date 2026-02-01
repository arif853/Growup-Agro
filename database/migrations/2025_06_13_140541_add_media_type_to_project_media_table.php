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
        Schema::table('project_media', function (Blueprint $table) {
            $table->string('media_type')->default('video')->after('project_id'); // e.g., 'video', 'image'
            $table->string('image_url')->nullable()->after('youtube_embed_link'); // To store image paths
        });
    }

    public function down(): void
    {
        Schema::table('project_media', function (Blueprint $table) {
            $table->dropColumn(['media_type', 'image_url']);
        });
    }
};
