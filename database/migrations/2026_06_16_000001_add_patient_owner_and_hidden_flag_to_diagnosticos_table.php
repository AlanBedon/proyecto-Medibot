<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diagnosticos', function (Blueprint $table) {
            if (! Schema::hasColumn('diagnosticos', 'idPaciente')) {
                $table->unsignedBigInteger('idPaciente')->nullable()->after('idCita');
            }

            if (! Schema::hasColumn('diagnosticos', 'ocultoPaciente')) {
                $table->boolean('ocultoPaciente')->default(false)->after('idPaciente');
            }
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::statement(
                'UPDATE diagnosticos
                 SET idPaciente = (
                    SELECT citas.idPaciente FROM citas WHERE citas.idCita = diagnosticos.idCita
                 )
                 WHERE idPaciente IS NULL AND idCita IS NOT NULL'
            );
        } else {
            DB::statement(
                'UPDATE diagnosticos
                 INNER JOIN citas ON citas.idCita = diagnosticos.idCita
                 SET diagnosticos.idPaciente = citas.idPaciente
                 WHERE diagnosticos.idPaciente IS NULL'
            );
        }
    }

    public function down(): void
    {
        Schema::table('diagnosticos', function (Blueprint $table) {
            if (Schema::hasColumn('diagnosticos', 'ocultoPaciente')) {
                $table->dropColumn('ocultoPaciente');
            }

            if (Schema::hasColumn('diagnosticos', 'idPaciente')) {
                $table->dropColumn('idPaciente');
            }
        });
    }
};
