<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE citas MODIFY estado ENUM('Pendiente', 'Confirmada', 'Cancelada', 'Atendida') NOT NULL DEFAULT 'Pendiente'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('citas')->where('estado', 'Atendida')->update(['estado' => 'Confirmada']);
            DB::statement("ALTER TABLE citas MODIFY estado ENUM('Pendiente', 'Confirmada', 'Cancelada') NOT NULL DEFAULT 'Pendiente'");
        }
    }
};
