<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        $doctores = DB::table('doctores')->get();

        foreach ($doctores as $doctor) {
            if (DB::table('pacientes')->where('correo', $doctor->correo)->exists()) {
                continue;
            }

            $partes = preg_split('/\s+/', trim($doctor->nombre), 2);

            DB::table('pacientes')->insert([
                'nombre' => $partes[0] ?? 'Doctor',
                'apellido' => $partes[1] ?? 'MEDIBOT',
                'correo' => $doctor->correo,
                'contrasena' => Hash::make('Doctor12345'),
                'telefono' => $doctor->telefono,
                'direccion' => 'Consultorio MEDIBOT AI',
                'rol' => 'doctor',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $correos = DB::table('doctores')->pluck('correo');

        DB::table('pacientes')
            ->where('rol', 'doctor')
            ->whereIn('correo', $correos)
            ->where('direccion', 'Consultorio MEDIBOT AI')
            ->delete();
    }
};
