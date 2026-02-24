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
       // database/migrations/xxxx_create_partner_sections_table.php
        Schema::create('partner_sections', function (Blueprint $table) {
            $table->id();
            $table->string('heading');
            $table->string('highlight')->nullable();
            $table->string('subheading')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_sections');
    }
};
