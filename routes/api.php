<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CardsController;
use App\Http\Controllers\GestorController;
use Illuminate\Http\Request;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout']);

    Route::get('/profile', function (Request $request) {
        return response()->json([
            'status' => true,
            'user' => $request->user()
        ]);
    });

    Route::get('/gestor/empleados', [GestorController::class, 'getEmpleados']);
    Route::post('/gestor/exportar-excel', [GestorController::class, 'exportExcel']);
    Route::post('/gestor/guardar-captura', [GestorController::class, 'guardarCaptura']);
    Route::post('/gestor/pensionados/cargar', [GestorController::class, 'cargarPensionados']);

    Route::get('/gestor/vales/registrados', [AdminController::class, 'obtenerRegistrosVales']);
    Route::post('/gestor/vales/actualizar-estatus', [AdminController::class, 'actualizarEstatusVale']);
    Route::post('/gestor/vales/cargar-tarjetas', [AdminController::class, 'cargarTarjetas']);
    Route::get('/gestor/vales/descargar-formatos/{idRegister}', [AdminController::class, 'descargarFormatos']);
    Route::get('/gestor/vales/descargar-formato-pensionado/{idRegister}/{idPension}', [AdminController::class, 'descargarFormatoPensionadoIndividual']);
    // Route::get('/gestor/vales/descargar-formatos/{idRegister}',[AdminController::class, 'descargarFormatos']);
    Route::get('/admin/users', [AdminController::class, 'listarUsuarios']);
    Route::get('/admin/users/empleado', [AdminController::class, 'buscarEmpleadoParaUsuario']);
    Route::post('/admin/users', [AdminController::class, 'crearUsuario']);
    Route::put('/admin/users/{id_user}', [AdminController::class, 'actualizarUsuario']);

    Route::get('/admin/reportes/anios', [AdminController::class, 'obtenerAniosReporte']);
    Route::get('/admin/reportes/registros', [AdminController::class, 'obtenerReporteRegistros']);

    Route::get('/gestor/tarjetas', [AdminController::class, 'obtenerTarjetas']);
    Route::get('/gestor/tarjetas/estatus', [AdminController::class, 'obtenerEstatusTarjetas']);
    Route::post('/gestor/tarjetas', [AdminController::class, 'crearTarjetaReemplazo']);
    Route::patch('/gestor/tarjetas/{idCard}/estatus', [AdminController::class, 'actualizarEstatusTarjeta']);
    Route::get('/gestor/tarjetas/empleado/{idRegister}', [AdminController::class, 'obtenerDetalleModuloTarjetas']);
    Route::post('gestor/vales/cargar-pensiones', [AdminController::class, 'cargarPensiones']);
    Route::post('/gestor/vales/observacion', [AdminController::class, 'guardarObservacionInicial']);
    Route::post('/gestor/documentos/cargar', [AdminController::class, 'guardarDocumentoAnexo']);
    Route::get('/gestor/documentos/registro/{idRegister}', [AdminController::class, 'obtenerDocumentos']);
    Route::delete('/gestor/documentos/{idDocument}', [AdminController::class, 'eliminarDocumento']);
    Route::get('gestor/tipos-documentos', function () {
        return response()->json([
            'status' => true,
            'data'   => \App\Models\TypeDocument::all(),
        ]);
    });
    Route::get('/gestor/tarjetas/tipos-persona', [AdminController::class, 'obtenerTiposPersona']);
    Route::get('/gestor/tarjetas/personas/{idRegister}', [AdminController::class, 'obtenerPersonasBeneficiarias']);
    Route::post('/gestor/tarjetas/personas', [AdminController::class, 'guardarPersonaBeneficiaria']);
    Route::get('/gestor/tarjetas/formato-persona/{idRegister}/{idPerson}', [AdminController::class, 'descargarFormatoPersonaIndividual']);
    Route::get('/lineamientos/descargar', [AdminController::class, 'descargarLineamientos']);
    Route::get('/admin/reportes/exportar-excel', [AdminController::class, 'exportarReporteExcel']);
    Route::patch('/admin/documentos/{idDocument}/estatus', [AdminController::class, 'actualizarEstatusDocumento']);
    Route::get('/gestor/documentos/ver/{id}', [AdminController::class, 'verDocumento'])->name('documentos.ver');
    Route::get('/instructivos/descargar', [AdminController::class, 'descargaInstructivos']);

    Route::get('/admin/tipos-actas', [AdminController::class, 'obtenerTiposActas']);
    Route::get('/admin/users/{idUser}/documentos', [AdminController::class, 'obtenerDocumentosUsuario']);
    Route::post('/admin/users/documentos/cargar', [AdminController::class, 'guardarDocumentoUsuario']);
    Route::get('/admin/users/documentos/ver/{id}', [AdminController::class, 'verDocumentoUsuario']);
    Route::delete('/admin/users/documentos/{idDocument}', [AdminController::class, 'eliminarDocumentoUsuario']);

    Route::post('/tarjetas/upload', [CardsController::class, 'upload']);
    Route::get('/gestor/tarjetas/por-anio', [CardsController::class, 'obtenerTarjetasPorAnio']);
    Route::post('/admin/reportes/marcar-dispersion', [AdminController::class, 'marcarDispersionReporte']);
    Route::get('/lineamientos/recibo-nomina', [AdminController::class, 'reciboNominaPorEmpleado']);
});
Route::middleware('auth:sanctum')->post('/change-password', [LoginController::class, 'changePassword']);
