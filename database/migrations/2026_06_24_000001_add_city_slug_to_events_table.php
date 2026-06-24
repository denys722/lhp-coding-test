<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('city_slug')->nullable()->after('longitude');
            $table->index(['status', 'city_slug']);
            $table->index('created_time');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['status', 'city_slug']);
            $table->dropIndex(['created_time']);
            $table->dropColumn('city_slug');
        });
    }
};
