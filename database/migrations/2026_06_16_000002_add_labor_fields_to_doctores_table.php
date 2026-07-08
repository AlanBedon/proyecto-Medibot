<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctores', function (Blueprint $table) {
            if (! Schema::hasColumn('doctores', 'salario')) {
                $table->decimal('salario', 10, 2)->default(0)->after('horario');
            }

            if (! Schema::hasColumn('doctores', 'horasTrabajo')) {
                $table->string('horasTrabajo')->nullable()->after('salario');
            }

            if (! Schema::hasColumn('doctores', 'cargo')) {
                $table->string('cargo', 80)->default('Medico tratante')->after('horasTrabajo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('doctores', function (Blueprint $table) {
            if (Schema::hasColumn('doctores', 'cargo')) {
                $table->dropColumn('cargo');
            }

            if (Schema::hasColumn('doctores', 'horasTrabajo')) {
                $table->dropColumn('horasTrabajo');
            }

            if (Schema::hasColumn('doctores', 'salario')) {
                $table->dropColumn('salario');
            }
        });
    }
};
