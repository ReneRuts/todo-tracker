<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('reminders_enabled')->default(true);
            $table->unsignedTinyInteger('reminder_days')->default(1);
            $table->boolean('weekly_overview')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['reminders_enabled', 'reminder_days', 'weekly_overview']);
        });
    }
};
