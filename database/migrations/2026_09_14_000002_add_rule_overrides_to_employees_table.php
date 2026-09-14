<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // NULL = hereda la regla del equipo. 'interval' | 'lunch' | 'none'.
            $table->string('rule', 20)->nullable()->after('team_id');
            // Override de "cada cuántos minutos" para la regla 'interval' (break_len_min ya existía).
            $table->integer('break_interval_min')->nullable()->after('break_len_min');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['rule', 'break_interval_min']);
        });
    }
};
