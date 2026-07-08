<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AdminController;

Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/chatbot', [ChatController::class, 'publicIndex'])->name('chat.public');
Route::post('/chatbot/send', [ChatController::class, 'publicSendMessage'])->name('chat.public.send');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ia/trabajar', [DashboardController::class, 'iaWorkspace'])->name('ia.workspace');
    Route::get('/historial', [DashboardController::class, 'historial'])->name('historial');
    Route::delete('/historial', [DashboardController::class, 'limpiarHistorial'])->name('historial.limpiar');
    Route::get('/perfil', [DashboardController::class, 'perfil'])->name('perfil');
    Route::put('/perfil', [DashboardController::class, 'actualizarPerfil'])->name('perfil.update');
    Route::put('/perfil/clave', [DashboardController::class, 'actualizarClave'])->name('perfil.clave');
    Route::post('/perfil/foto', [DashboardController::class, 'actualizarFoto'])->name('perfil.foto');
    Route::get('/soporte', [DashboardController::class, 'soporte'])->name('soporte');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/agendar', [ChatController::class, 'agendarCita'])->name('chat.agendar');
    Route::get('/chat/horarios/{doctor}', [ChatController::class, 'horariosDisponibles'])->name('chat.horarios');
    Route::get('/mis-citas', [CitaController::class, 'index'])->name('mis-citas');
    Route::get('/mis-citas/{id}/editar', [CitaController::class, 'edit'])->name('citas.edit');
    Route::put('/mis-citas/{id}', [CitaController::class, 'update'])->name('citas.update');
    Route::delete('/mis-citas/{id}', [CitaController::class, 'destroy'])->name('citas.destroy');
    Route::patch('/cita/cancelar/{id}', [CitaController::class, 'cancelar'])->name('citas.cancelar');
    Route::get('/citas/calendar/events', [CitaController::class, 'calendarEvents'])->name('citas.calendar.events');

    Route::prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/citas', [DoctorController::class, 'citas'])->name('citas');
        Route::get('/pacientes', [DoctorController::class, 'pacientes'])->name('pacientes');
        Route::get('/citas/{id}/editar', [DoctorController::class, 'editarCita'])->name('citas.edit');
        Route::put('/citas/{id}', [DoctorController::class, 'actualizarCita'])->name('citas.update');
        Route::patch('/citas/{id}/urgencia', [DoctorController::class, 'actualizarUrgencia'])->name('citas.urgencia');
        Route::delete('/citas/{id}', [DoctorController::class, 'eliminarCita'])->name('citas.destroy');
        Route::get('/citas/{id}/atender', [DoctorController::class, 'atenderCita'])->name('citas.atender');
        Route::post('/citas/{id}/borrador-ia', [DoctorController::class, 'borradorAtencion'])->name('citas.borrador-ia');
        Route::post('/citas/{id}/atender', [DoctorController::class, 'guardarAtencion'])->name('citas.atender.store');
        Route::get('/citas/{id}/certificado-pdf', [DoctorController::class, 'certificadoCitaPdf'])->name('citas.certificado');
        Route::get('/confirmar/{id}', [DoctorController::class, 'confirmar'])->name('confirmar');
        Route::get('/cancelar/{id}', [DoctorController::class, 'cancelar'])->name('cancelar');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/ia', [AdminController::class, 'iaWorkspace'])->name('ia');
        Route::get('/reportes', [AdminController::class, 'reportes'])->name('reportes');
        Route::get('/seguridad', [AdminController::class, 'seguridad'])->name('seguridad');
        Route::get('/administradores', [AdminController::class, 'administradores'])->name('administradores');
        Route::get('/administradores/crear', [AdminController::class, 'crearAdministrador'])->name('administradores.create');
        Route::post('/administradores', [AdminController::class, 'guardarAdministrador'])->name('administradores.store');
        Route::get('/administradores/{id}/editar', [AdminController::class, 'editarAdministrador'])->name('administradores.edit');
        Route::put('/administradores/{id}', [AdminController::class, 'actualizarAdministrador'])->name('administradores.update');
        Route::delete('/administradores/{id}', [AdminController::class, 'eliminarAdministrador'])->name('administradores.destroy');
        Route::get('/pacientes', [AdminController::class, 'pacientes'])->name('pacientes');
        Route::get('/pacientes/crear', [AdminController::class, 'crearPaciente'])->name('pacientes.create');
        Route::post('/pacientes', [AdminController::class, 'guardarPaciente'])->name('pacientes.store');
        Route::get('/pacientes/{id}/editar', [AdminController::class, 'editarPaciente'])->name('pacientes.edit');
        Route::put('/pacientes/{id}', [AdminController::class, 'actualizarPaciente'])->name('pacientes.update');
        Route::delete('/pacientes/{id}', [AdminController::class, 'eliminarPaciente'])->name('pacientes.destroy');
        Route::get('/doctores', [AdminController::class, 'doctores'])->name('doctores');
        Route::get('/doctores/crear', [AdminController::class, 'crearDoctor'])->name('doctores.create');
        Route::post('/doctores', [AdminController::class, 'guardarDoctor'])->name('doctores.store');
        Route::get('/doctores/{id}/editar', [AdminController::class, 'editarDoctor'])->name('doctores.edit');
        Route::put('/doctores/{id}', [AdminController::class, 'actualizarDoctor'])->name('doctores.update');
        Route::delete('/doctores/{id}', [AdminController::class, 'eliminarDoctor'])->name('doctores.destroy');
        Route::get('/citas', [AdminController::class, 'citas'])->name('citas');
        Route::get('/citas/crear', [AdminController::class, 'crearCita'])->name('citas.create');
        Route::post('/citas', [AdminController::class, 'guardarCita'])->name('citas.store');
        Route::get('/citas/{id}/editar', [AdminController::class, 'editarCita'])->name('citas.edit');
        Route::put('/citas/{id}', [AdminController::class, 'actualizarCita'])->name('citas.update');
        Route::patch('/citas/{id}/urgencia', [AdminController::class, 'actualizarUrgencia'])->name('citas.urgencia');
        Route::patch('/citas/{id}/cancelar', [AdminController::class, 'cancelarCita'])->name('citas.cancelar');
        Route::delete('/citas/{id}', [AdminController::class, 'eliminarCita'])->name('citas.destroy');
        Route::get('/citas/{id}/atender', [AdminController::class, 'atenderCita'])->name('citas.atender');
        Route::post('/citas/{id}/atender', [AdminController::class, 'guardarAtencion'])->name('citas.atender.store');
        Route::get('/citas/{id}/certificado-pdf', [AdminController::class, 'certificadoCitaPdf'])->name('citas.certificado');
        Route::get('/reportes/citas-pdf', [AdminController::class, 'reporteCitasPdf'])->name('reportes.citas.pdf');
        Route::post('/ia/analisis-administrativo', [AdminController::class, 'analisisAdministrativo'])->name('ia.analisis');
    });

    Route::prefix('api')->name('api.')->group(function () {
        Route::post('/ia/citas/asistente', [\App\Http\Controllers\Api\AiAppointmentController::class, 'asistente'])->name('ia.citas.asistente');
        Route::post('/ia/escaner', [\App\Http\Controllers\Api\AiAppointmentController::class, 'escaner'])->name('ia.escaner');
        Route::post('/ia/citas/agendar', [\App\Http\Controllers\Api\AiAppointmentController::class, 'agendar'])->name('ia.citas.agendar');
        Route::get('/paciente/citas', [\App\Http\Controllers\Api\AiAppointmentController::class, 'citas'])->name('paciente.citas');
        Route::put('/paciente/citas/{id}', [\App\Http\Controllers\Api\AiAppointmentController::class, 'actualizar'])->name('paciente.citas.actualizar');
        Route::delete('/paciente/citas/{id}', [\App\Http\Controllers\Api\AiAppointmentController::class, 'eliminar'])->name('paciente.citas.eliminar');
        Route::post('/microservicio/atenciones/validar', [\App\Http\Controllers\Api\AtencionMicroserviceController::class, 'validar'])->name('microservicio.atenciones.validar');
    });
});
