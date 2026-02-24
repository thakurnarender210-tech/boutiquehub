<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('leads', 'event_date')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->date('event_date')->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('leads', 'event_date')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->dropColumn('event_date');
            });
        }
    }
};