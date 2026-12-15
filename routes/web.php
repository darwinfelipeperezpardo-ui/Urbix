<?php

use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentoController as AdminDocumentoController;
use App\Http\Controllers\Admin\ExpedienteController as AdminExpedienteController;
use App\Http\Controllers\Admin\InmuebleController as AdminInmuebleController;
use App\Http\Controllers\Admin\PlantillaController as AdminPlantillaController;
use App\Http\Controllers\Admin\ReporteController as AdminReporteController;
use App\Http\Controllers\Admin\SolicitudController as AdminSolicitudController;
use App\Http\Controllers\Admin\UsuarioController as AdminUsuarioController;
use App\Http\Controllers\Admin\VisitaController as AdminVisitaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CiudadController;
use App\Http\Controllers\Cliente\ChatController as ClienteChatController;
use App\Http\Controllers\Cliente\DashboardController as ClienteDashboardController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ExpedienteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PreferenciaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\VisitaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/ciudades', [CiudadController::class, 'index'])->name('api.ciudades');
Route::post('/api/inmuebles/{inmueble}/vista', [PreferenciaController::class, 'trackView'])->name('api.inmuebles.track-view');
Route::post('/api/preferencias/busqueda', [PreferenciaController::class, 'trackSearch'])->name('api.preferencias.search');

Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('auth.login');

Route::post('/auth/register', [AuthController::class, 'register'])
    ->name('auth.register');

Route::post('/auth/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

Route::post('/solicitudes', [SolicitudController::class, 'store'])
    ->name('solicitudes.store');

Route::middleware('auth')->group(function (): void {
    Route::get('/panel', function (Request $request) {
        $user = $request->user();
        $user->loadMissing('roles');

        return redirect()->route($user->dashboardRouteName());
    })->name('panel');

    Route::patch('/perfil', [ProfileController::class, 'update'])->name('perfil.update');
    Route::patch('/perfil/password', [ProfileController::class, 'updatePassword'])->name('perfil.password');

    Route::get('/documentos/{documento}', [DocumentoController::class, 'show'])->name('documentos.show');
    Route::get('/documentos/{documento}/pdf', [DocumentoController::class, 'downloadPdf'])->name('documentos.pdf');
});

Route::prefix('panel/cliente')->name('cliente.')->middleware(['auth', 'role:Cliente'])->group(function (): void {
    Route::get('/', [ClienteDashboardController::class, 'index'])->name('dashboard');
    Route::get('/chat', [ClienteChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ClienteChatController::class, 'store'])->name('chat.store');
    Route::patch('/notificaciones/leer', [ClienteDashboardController::class, 'markNotificationsRead'])->name('notificaciones.leer');
});

Route::middleware(['auth', 'role:Cliente'])->group(function (): void {
    Route::post('/visitas', [VisitaController::class, 'store'])->name('visitas.store');
    Route::patch('/visitas/{visita}/reprogramar', [VisitaController::class, 'reschedule'])->name('visitas.reschedule');
    Route::patch('/visitas/{visita}/cancelar', [VisitaController::class, 'cancel'])->name('visitas.cancel');
    Route::post('/procesos', [ExpedienteController::class, 'store'])->name('procesos.store');
});

Route::prefix('panel/admin')->name('admin.')->middleware(['auth', 'role:Administrador'])->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/inmuebles', [AdminInmuebleController::class, 'store'])->name('inmuebles.store');
    Route::put('/inmuebles/{inmueble}', [AdminInmuebleController::class, 'update'])->name('inmuebles.update');
    Route::patch('/inmuebles/{inmueble}/estado', [AdminInmuebleController::class, 'toggleStatus'])->name('inmuebles.toggle-status');
    Route::delete('/inmuebles/{inmueble}', [AdminInmuebleController::class, 'destroy'])->name('inmuebles.destroy');
    Route::patch('/visitas/{visita}/estado', [AdminVisitaController::class, 'updateStatus'])->name('visitas.update-status');
    Route::patch('/expedientes/{expediente}/estado', [AdminExpedienteController::class, 'updateStatus'])->name('expedientes.update-status');
    Route::post('/expedientes/{expediente}/documentos', [AdminDocumentoController::class, 'store'])->name('documentos.store');
    Route::post('/documentos', [AdminDocumentoController::class, 'storeDirect'])->name('documentos.store-direct');
    Route::delete('/documentos/{documento}', [AdminDocumentoController::class, 'destroy'])->name('documentos.destroy');
    Route::post('/plantillas', [AdminPlantillaController::class, 'store'])->name('plantillas.store');
    Route::delete('/plantillas/{plantilla}', [AdminPlantillaController::class, 'destroy'])->name('plantillas.destroy');
    Route::patch('/solicitudes/{solicitud}', [AdminSolicitudController::class, 'update'])->name('solicitudes.update');
    Route::delete('/solicitudes/{solicitud}', [AdminSolicitudController::class, 'destroy'])->name('solicitudes.destroy');
    Route::post('/usuarios', [AdminUsuarioController::class, 'store'])->name('usuarios.store');
    Route::patch('/usuarios/{usuario}', [AdminUsuarioController::class, 'updateRoleAndStatus'])->name('usuarios.update');
    Route::get('/chat/{cliente}', [AdminChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/{cliente}', [AdminChatController::class, 'store'])->name('chat.store');

    Route::get('/reportes/csv', [AdminReporteController::class, 'exportCsv'])->name('reportes.csv');
    Route::get('/reportes/pdf', [AdminReporteController::class, 'exportPdf'])->name('reportes.pdf');
    Route::get('/respaldos/export', [AdminReporteController::class, 'exportBackup'])->name('respaldos.export');
    Route::post('/clientes/{cliente}/recomendar', [AdminReporteController::class, 'sendRecommendations'])->name('clientes.recomendar');
    Route::get('/clientes/{cliente}/historial', [AdminReporteController::class, 'clientHistory'])->name('clientes.historial');
    Route::patch('/notificaciones/leer', [AdminReporteController::class, 'markAdminNotificationsRead'])->name('notificaciones.leer');
});
