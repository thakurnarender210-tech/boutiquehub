<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {

            if (!Schema::hasColumn('leads', 'city')) {
                $table->string('city')->after('id');
            }

            if (!Schema::hasColumn('leads', 'category')) {
                $table->string('category')->after('city');
            }

            if (!Schema::hasColumn('leads', 'budget')) {
                $table->string('budget')->after('category');
            }

            if (!Schema::hasColumn('leads', 'event_date')) {
                $table->date('event_date')->nullable()->after('phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {

            if (Schema::hasColumn('leads', 'city')) {
                $table->dropColumn('city');
            }

            if (Schema::hasColumn('leads', 'category')) {
                $table->dropColumn('category');
            }

            if (Schema::hasColumn('leads', 'budget')) {
                $table->dropColumn('budget');
            }

            if (Schema::hasColumn('leads', 'event_date')) {
                $table->dropColumn('event_date');
            }
        });
    }
};