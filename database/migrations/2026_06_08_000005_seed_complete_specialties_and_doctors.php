<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    private array $especialidades = [
        'Medicina General' => 'Dr. Alejandro Mora',
        'Cardiologia' => 'Dra. Valeria Cardenas',
        'Neurologia' => 'Dr. Esteban Rivas',
        'Odontologia' => 'Dra. Camila Torres',
        'Pediatria' => 'Dr. Mateo Salazar',
        'Dermatologia' => 'Dra. Lucia Romero',
        'Oftalmologia' => 'Dr. Nicolas Paredes',
        'Ginecologia' => 'Dra. Andrea Molina',
        'Traumatologia' => 'Dr. Diego Andrade',
        'Psicologia' => 'Dra. Sofia Herrera',
        'Psiquiatria' => 'Dr. Tomas Vega',
        'Endocrinologia' => 'Dra. Elena Castro',
        'Gastroenterologia' => 'Dr. Martin Hidalgo',
        'Neumologia' => 'Dra. Paola Medina',
        'Urologia' => 'Dr. Samuel Ortega',
        'Nefrologia' => 'Dra. Gabriela Espinoza',
        'Otorrinolaringologia' => 'Dr. Rafael Benitez',
        'Reumatologia' => 'Dra. Daniela Fuentes',
        'Oncologia' => 'Dr. Julian Navarro',
        'Hematologia' => 'Dra. Mariana Leon',
        'Infectologia' => 'Dr. Andres Villacis',
        'Nutricion' => 'Dra. Isabella Rojas',
        'Fisioterapia' => 'Lic. Carlos Mendez',
        'Alergologia' => 'Dra. Natalia Acosta',
        'Cirugia General' => 'Dr. Ricardo Zambrano',
        'Medicina Interna' => 'Dra. Fernanda Palacios',
        'Medicina Familiar' => 'Dr. Pablo Cueva',
        'Radiologia' => 'Dra. Claudia Serrano',
        'Emergenciologia' => 'Dr. Hugo Quintana',
    ];

    public function up(): void
    {
        foreach ($this->especialidades as $especialidadNombre => $doctorNombre) {
            $especialidadId = DB::table('especialidad')
                ->get()
                ->first(fn ($especialidad) => $this->normalizar($especialidad->nombre) === $this->normalizar($especialidadNombre))
                ?->idEspecialidad;

            if (! $especialidadId) {
                $especialidadId = DB::table('especialidad')->insertGetId([
                    'nombre' => $especialidadNombre,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $correo = Str::slug($doctorNombre, '.') . '@medibot.com';

            if (! DB::table('doctores')->where('correo', $correo)->exists()) {
                DB::table('doctores')->insert([
                    'nombre' => $doctorNombre,
                    'telefono' => '099' . random_int(1000000, 9999999),
                    'correo' => $correo,
                    'horario' => 'Lunes a Viernes 09:00-17:00',
                    'idEspecialidad' => $especialidadId,
                    'idAdmin' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (! DB::table('pacientes')->where('correo', $correo)->exists()) {
                $partes = preg_split('/\s+/', trim($doctorNombre), 2);
                DB::table('pacientes')->insert([
                    'nombre' => $partes[0] ?? 'Doctor',
                    'apellido' => $partes[1] ?? 'MEDIBOT',
                    'correo' => $correo,
                    'contrasena' => Hash::make('Doctor12345'),
                    'telefono' => null,
                    'direccion' => 'Consultorio MEDIBOT AI',
                    'rol' => 'doctor',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->especialidades as $doctorNombre) {
            $correo = Str::slug($doctorNombre, '.') . '@medibot.com';
            DB::table('pacientes')->where('rol', 'doctor')->where('correo', $correo)->delete();
            DB::table('doctores')->where('correo', $correo)->delete();
        }
    }

    private function normalizar(string $texto): string
    {
        $texto = mb_strtolower($texto, 'UTF-8');

        return strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ñ' => 'n',
            'Ã¡' => 'a', 'Ã©' => 'e', 'Ã­' => 'i', 'Ã³' => 'o', 'Ãº' => 'u', 'Ã±' => 'n',
        ]);
    }
};
