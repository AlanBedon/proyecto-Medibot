<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla de especialidades médicas
        Schema::create('especialidad', function (Blueprint $table) {
            $table->id('idEspecialidad');
            $table->string('nombre', 100);
            $table->timestamps();
        });

        // Tabla de administradores
        Schema::create('administradores', function (Blueprint $table) {
            $table->id('idAdmin');
            $table->string('nombre', 100);
            $table->string('correo', 150)->unique();
            $table->string('contrasena');
            $table->timestamps();
        });

        // Tabla de pacientes (usuarios)
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id('idPaciente');
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('correo', 150)->unique();
            $table->string('contrasena');
            $table->string('telefono', 20)->nullable();
            $table->string('direccion')->nullable();
            $table->enum('rol', ['paciente', 'doctor', 'admin'])->default('paciente');
            $table->timestamps();
        });

        // Tabla de IA
        Schema::create('ia', function (Blueprint $table) {
            $table->id('idIA');
            $table->string('algoritmo', 100);
            $table->timestamps();
        });

        // Tabla de doctores
        Schema::create('doctores', function (Blueprint $table) {
            $table->id('idDoctor');
            $table->string('nombre', 100);
            $table->string('telefono', 20)->nullable();
            $table->string('correo', 150)->unique();
            $table->string('horario')->nullable();
            $table->unsignedBigInteger('idEspecialidad');
            $table->unsignedBigInteger('idAdmin');
            $table->timestamps();

            $table->foreign('idEspecialidad')->references('idEspecialidad')->on('especialidad');
            $table->foreign('idAdmin')->references('idAdmin')->on('administradores');
        });

        // Tabla de citas
        Schema::create('citas', function (Blueprint $table) {
            $table->id('idCita');
            $table->date('fecha');
            $table->time('hora');
            $table->enum('estado', ['Pendiente', 'Confirmada', 'Cancelada', 'Atendida'])->default('Pendiente');
            $table->unsignedBigInteger('idPaciente');
            $table->unsignedBigInteger('idDoctor');
            $table->unsignedBigInteger('idAdmin');
            $table->timestamps();

            $table->foreign('idPaciente')->references('idPaciente')->on('pacientes');
            $table->foreign('idDoctor')->references('idDoctor')->on('doctores');
            $table->foreign('idAdmin')->references('idAdmin')->on('administradores');
        });

        // Tabla de diagnósticos
        Schema::create('diagnosticos', function (Blueprint $table) {
            $table->id('idDiagnostico');
            $table->text('sintomas');
            $table->text('resultado')->nullable();
            $table->enum('nivelUrgencia', ['NORMAL', 'MEDIO', 'GRAVE'])->default('NORMAL');
            $table->datetime('fechaDiagnostico');
            $table->unsignedBigInteger('idCita')->nullable();
            $table->unsignedBigInteger('idIA');
            $table->timestamps();

            $table->foreign('idCita')->references('idCita')->on('citas');
            $table->foreign('idIA')->references('idIA')->on('ia');
        });

        // Tabla de historial médico
        Schema::create('historial_medico', function (Blueprint $table) {
            $table->id('idHistorial');
            $table->date('fecha');
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('idPaciente');
            $table->unsignedBigInteger('idDiagnostico');
            $table->timestamps();

            $table->foreign('idPaciente')->references('idPaciente')->on('pacientes');
            $table->foreign('idDiagnostico')->references('idDiagnostico')->on('diagnosticos');
        });

        // Tabla de caché
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        // Tabla de sesiones
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // ==================== DATOS INICIALES ====================
        
        // Insertar especialidades
        DB::table('especialidad')->insert([
            ['nombre' => 'Medicina General', 'created_at' => now()],
            ['nombre' => 'Cardiología', 'created_at' => now()],
            ['nombre' => 'Neurología', 'created_at' => now()],
            ['nombre' => 'Odontología', 'created_at' => now()],
            ['nombre' => 'Pediatría', 'created_at' => now()],
            ['nombre' => 'Dermatología', 'created_at' => now()],
            ['nombre' => 'Oftalmología', 'created_at' => now()],
            ['nombre' => 'Ginecología', 'created_at' => now()],
            ['nombre' => 'Traumatología', 'created_at' => now()],
            ['nombre' => 'Psicología', 'created_at' => now()],
        ]);

        // Insertar administrador
        DB::table('administradores')->insert([
            'nombre' => 'Administrador',
            'correo' => 'admin@medibot.com',
            'contrasena' => bcrypt('12345678'),
            'created_at' => now(),
        ]);

        // Insertar IA
        DB::table('ia')->insert([
            'algoritmo' => 'MEDIBOT AI v1.0 - Analizador de Síntomas',
            'created_at' => now(),
        ]);

        // Insertar doctores de ejemplo
        DB::table('doctores')->insert([
            ['nombre' => 'Dr. Juan Pérez', 'correo' => 'juan.perez@medibot.com', 'idEspecialidad' => 1, 'idAdmin' => 1, 'created_at' => now()],
            ['nombre' => 'Dra. María Gómez', 'correo' => 'maria.gomez@medibot.com', 'idEspecialidad' => 2, 'idAdmin' => 1, 'created_at' => now()],
            ['nombre' => 'Dr. Carlos López', 'correo' => 'carlos.lopez@medibot.com', 'idEspecialidad' => 4, 'idAdmin' => 1, 'created_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('historial_medico');
        Schema::dropIfExists('diagnosticos');
        Schema::dropIfExists('citas');
        Schema::dropIfExists('doctores');
        Schema::dropIfExists('ia');
        Schema::dropIfExists('pacientes');
        Schema::dropIfExists('administradores');
        Schema::dropIfExists('especialidad');
    }
};  
