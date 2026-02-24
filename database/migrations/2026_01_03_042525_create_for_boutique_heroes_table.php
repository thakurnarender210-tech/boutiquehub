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
    Schema::create('for_boutique_heroes', function (Blueprint $table) {
        $table->id();
        $table->string('badge_text');
        $table->string('heading_main');
        $table->string('heading_highlight');
        $table->text('description');
        $table->string('primary_button_text');
        $table->string('primary_button_link');
        $table->string('secondary_button_text');
        $table->string('secondary_button_link');
        $table->string('background_image');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('for_boutique_heroes');
    }
};
