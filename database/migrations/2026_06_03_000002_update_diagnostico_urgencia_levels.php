<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE diagnosticos MODIFY nivelUrgencia ENUM('NORMAL', 'URGENTE', 'EMERGENCIA', 'MEDIO', 'GRAVE') NOT NULL DEFAULT 'NORMAL'");
            DB::table('diagnosticos')->where('nivelUrgencia', 'URGENTE')->update(['nivelUrgencia' => 'MEDIO']);
            DB::table('diagnosticos')->where('nivelUrgencia', 'EMERGENCIA')->update(['nivelUrgencia' => 'GRAVE']);
            DB::statement("ALTER TABLE diagnosticos MODIFY nivelUrgencia ENUM('NORMAL', 'MEDIO', 'GRAVE') NOT NULL DEFAULT 'NORMAL'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE diagnosticos MODIFY nivelUrgencia ENUM('NORMAL', 'MEDIO', 'GRAVE', 'URGENTE', 'EMERGENCIA') NOT NULL DEFAULT 'NORMAL'");
            DB::table('diagnosticos')->where('nivelUrgencia', 'MEDIO')->update(['nivelUrgencia' => 'URGENTE']);
            DB::table('diagnosticos')->where('nivelUrgencia', 'GRAVE')->update(['nivelUrgencia' => 'EMERGENCIA']);
            DB::statement("ALTER TABLE diagnosticos MODIFY nivelUrgencia ENUM('NORMAL', 'URGENTE', 'EMERGENCIA') NOT NULL DEFAULT 'NORMAL'");
        }
    }
};
