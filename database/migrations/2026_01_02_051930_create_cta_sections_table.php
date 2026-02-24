<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_cta_sections_table.php
public function up()
{
    Schema::create('cta_sections', function (Blueprint $table) {
        $table->id();
        $table->string('heading');
        $table->text('subheading')->nullable();
        $table->string('primary_text');
        $table->string('primary_link');
        $table->string('secondary_text');
        $table->string('secondary_link');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cta_sections');
    }
};
