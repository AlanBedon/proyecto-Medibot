<?php

namespace App\Console\Commands;

use App\Mail\RecordatorioCita;
use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class EnviarRecordatoriosCitas extends Command
{
    protected $signature = 'medibot:enviar-recordatorios';
    protected $description = 'Envia recordatorios por correo para citas de las proximas 24 horas.';

    public function handle(): int
    {
        $desde = Carbon::now();
        $hasta = Carbon::now()->addDay();

        $citas = Cita::with(['paciente', 'doctor'])
            ->whereIn('estado', ['Pendiente', 'Confirmada'])
            ->whereNull('recordatorio_enviado_at')
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->get()
            ->filter(function ($cita) use ($desde, $hasta) {
                $fechaHora = Carbon::parse($cita->fecha->format('Y-m-d') . ' ' . substr($cita->hora, 0, 5));
                return $fechaHora->between($desde, $hasta);
            });

        foreach ($citas as $cita) {
            Mail::to($cita->paciente->correo)->send(new RecordatorioCita($cita));
            $cita->forceFill(['recordatorio_enviado_at' => now()])->save();
        }

        $this->info("Recordatorios enviados: {$citas->count()}");

        return self::SUCCESS;
    }
}
