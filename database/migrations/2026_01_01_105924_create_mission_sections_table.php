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
        Schema::create('mission_sections', function (Blueprint $table) {
            $table->id();
            $table->string('subtitle');        // Our Mission
            $table->string('title');           // Main heading
            $table->text('description');       // Paragraph
            $table->json('points');            // Bullet points
            $table->string('image');           // Image URL
            $table->string('badge_title');     // 5+
            $table->string('badge_text');      // Years of Trust
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_sections');
    }
};
