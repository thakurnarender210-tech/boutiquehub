<?php

// database/migrations/xxxx_create_contact_infos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('contact_infos', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // visit, phone, email, hours
            $table->string('title');
            $table->string('line_one');
            $table->string('line_two')->nullable();
            $table->string('icon'); // map-pin, phone, mail, clock
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contact_infos');
    }
};

