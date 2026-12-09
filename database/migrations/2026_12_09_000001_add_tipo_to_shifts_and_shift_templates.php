<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tipo de horario: 'normal' (por defecto) o 'capacitacion'. Los turnos
        // existentes quedan como 'normal'.
        Schema::table('shifts', function (Blueprint $table) {
            $table->enum('tipo', ['normal', 'capacitacion'])->default('normal')->after('cobro');
        });

        Schema::table('shift_templates', function (Blueprint $table) {
            $table->enum('tipo', ['normal', 'capacitacion'])->default('normal')->after('cobro');
        });
    }

    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropColumn('tipo');
        });

        Schema::table('shift_templates', function (Blueprint $table) {
            $table->dropColumn('tipo');
        });
    }
};
