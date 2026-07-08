<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('pacientes')->where('correo', 'admin@medibot.com')->exists()) {
            DB::table('pacientes')->insert([
                'nombre' => 'Administrador',
                'apellido' => 'MEDIBOT',
                'correo' => 'admin@medibot.com',
                'contrasena' => Hash::make('Admin12345'),
                'telefono' => null,
                'direccion' => null,
                'rol' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pacientes')->where('correo', 'admin@medibot.com')->delete();
    }
};
