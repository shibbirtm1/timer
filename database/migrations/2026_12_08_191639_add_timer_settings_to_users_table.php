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
        Schema::table('users', function (Blueprint $table) {
            $table->string('default_timer_mode', 20)->default('focus');
            $table->unsignedSmallInteger('default_focus_minutes')->default(25);
            $table->unsignedInteger('default_countdown_seconds')->default(1500);
            $table->boolean('use_24_hour_clock')->default(false);
            $table->boolean('timer_sound_enabled')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'default_timer_mode',
                'default_focus_minutes',
                'default_countdown_seconds',
                'use_24_hour_clock',
                'timer_sound_enabled',
            ]);
        });
    }
};
