<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * teams.rule era un enum('interval','lunch'). Pasa a texto libre (validado en
 * la app) para poder sumar 'none' ahora y futuras reglas sin migraciones de
 * ALTER ENUM por motor de base de datos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->string('rule_tmp', 20)->nullable()->after('rule');
        });

        DB::statement('UPDATE teams SET rule_tmp = rule');

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('rule');
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->renameColumn('rule_tmp', 'rule');
        });

        DB::table('teams')->whereNull('rule')->update(['rule' => 'interval']);
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->enum('rule_enum', ['interval', 'lunch'])->default('interval')->after('rule');
        });

        DB::statement("UPDATE teams SET rule_enum = CASE WHEN rule = 'lunch' THEN 'lunch' ELSE 'interval' END");

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('rule');
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->renameColumn('rule_enum', 'rule');
        });
    }
};
