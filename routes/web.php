<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\avisoNotiController;
use App\Http\Controllers\ayudaCont;
use App\Http\Controllers\CargaTrabajoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ConsultaPublicaController;
use App\Http\Controllers\departamentosCont;
use App\Http\Controllers\desechoController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\EvaluacionController;
use App\Http\Controllers\grupoEvaluadorCont;
use App\Http\Controllers\histoActividadController;
use App\Http\Controllers\inicioCont;
use App\Http\Controllers\LevantamientoDatos;
use App\Http\Controllers\MenuCont;
use App\Http\Controllers\modulosCont;
use App\Http\Controllers\motoristaController;
use App\Http\Controllers\municipiosCont;
use App\Http\Controllers\observacionController;
use App\Http\Controllers\oficinaController;
use App\Http\Controllers\paisesCont;
use App\Http\Controllers\plantillasCont;
use App\Http\Controllers\PreguntasCategorizacionController;
use App\Http\Controllers\PreguntasController;
use App\Http\Controllers\PreguntasOpcionController;
use App\Http\Controllers\PrestadorController;
use App\Http\Controllers\programacionController;
use App\Http\Controllers\proyectoCont;
use App\Http\Controllers\ProyectoHelpDeskController;
use App\Http\Controllers\ProyectosActualizarController;
use App\Http\Controllers\recursosCont;
use App\Http\Controllers\ReporteEjecutivoProyecto;
use App\Http\Controllers\ReportePrestadoresServicios;
use App\Http\Controllers\ReporteProyecto;
use App\Http\Controllers\ReporteTecnicos;
use App\Http\Controllers\ReporteTitular;
use App\Http\Controllers\rolesCont;
use App\Http\Controllers\seaAccessCont;
use App\Http\Controllers\seccionFormularioCont;
use App\Http\Controllers\sectorCont;
use App\Http\Controllers\SolicitudFianzaController;
use App\Http\Controllers\sustanciaController;
use App\Http\Controllers\tecnicoCont;
use App\Http\Controllers\TecnicoProyectoController;
use App\Http\Controllers\tipoAsignacionCont;
use App\Http\Controllers\TipoRespuestaController;
use App\Http\Controllers\tipotitularCont;
use App\Http\Controllers\tipotitulardatosCont;
use App\Http\Controllers\titularCont;
use App\Http\Controllers\titularestadoCont;
use App\Http\Controllers\usuarioCont;
use App\Http\Controllers\ptarController;
use App\Http\Controllers\usuariosCont;
use App\Http\Controllers\vehiculoController;
use App\Http\Controllers\VentanillaController;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorizacionController;
use App\Http\Controllers\AdminDsh;
use App\Http\Controllers\AdminDsh\DshPtarController;
use App\Http\Controllers\AdminDsh\DshSimuladorController;
use App\Http\Controllers\AdminDsh\DshAsignacionController;
use App\Http\Controllers\AdminDsh\DshCatalogosController;
use App\Http\Controllers\AdminDsh\DshRevisionController;
use App\Http\Controllers\MatpelController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

// GRUPO: ADMINISTRACIÓN MODULO DSH (Agua/PTAR)
// GRUPO: ADMINISTRACIÓN MODULO DSH

Route::get('/google/connect', [App\Http\Controllers\GoogleSetupController::class, 'redirectToGoogle']);
Route::get('/google/callback', [App\Http\Controllers\GoogleSetupController::class, 'handleCallback']);

Route::group(['prefix' => 'admin-dsh', 'middleware' => ['auth', 'admin-dsh', 'dobleFactor']], function () {


        // ... (Rutas de Inventario PTAR) ...
        Route::post('/admin-dsh/ptar/simacc', [DshPtarController::class, 'solicitarDatosSimacc'])->name('admin.dsh.ptar.simacc');
            
        Route::get('/dashboard/asignaciones-tecnico', [App\Http\Controllers\AdminDsh\DshDashboardController::class, 'obtenerAsignacionesTecnico'])
        ->name('admin.dsh.dashboard.asignaciones');

        // 2. MESA DE CONTROL Y REVISIÓN DE PROGRAMACIONES
        Route::controller(App\Http\Controllers\AdminDsh\DshRevisionController::class)->group(function() {
        
        
    
        // Bandeja de entrada (Listado general opcional si quieres ver historial)
        Route::get('/revision-programacion', 'index')
            ->name('admin.dsh.programacion.index');
            
        // Pantalla de Revisión (Split Screen: PDF + Auditoría)
        Route::get('/revision-programacion/{id}', 'show')
            ->name('admin.dsh.revision.show');
            
        // Acción de Guardar Dictamen (Aprobar/Observar)
        Route::post('/revision-programacion/{id}', 'updateEstado')
            ->name('admin.dsh.revision.update');

         // Ruta para el PDF del Cronograma
        Route::get('/revision-programacion/{id}/pdf', 'imprimirCronograma')
        ->name('admin.dsh.revision.pdf');    


        // Historial de Aprobadas
    Route::get('/programaciones-aprobadas', 'indexAprobadas')
        ->name('admin.dsh.revision.aprobadas');
    });

    // --- ASIGNACIÓN DE TÉCNICOS Y AGENDA GOOGLE ---
    
    // 1. Acción Individual (Modal)
    Route::post('/eventos/asignar-tecnico', [DshAsignacionController::class, 'asignarTecnico'])
        ->name('admin.dsh.eventos.asignar');

    // 2. Vista de Logística (Pantalla principal)
    Route::get('/eventos/gestion-logistica/{id}', [DshAsignacionController::class, 'indexLogistica'])
        ->name('admin.dsh.asignacion.index');

    // 3. ACCIÓN MASIVA (Botón Sincronizador Maestro)
    Route::post('/eventos/sincronizar-todo', [DshAsignacionController::class, 'sincronizarTodo'])
        ->name('admin.dsh.eventos.sincronizar_todo');

    Route::get('/agenda-general', [App\Http\Controllers\AdminDsh\DshDashboardController::class, 'indexCalendario'])
    ->name('admin.dsh.calendario.index');

    Route::get('/api/agenda-json', [App\Http\Controllers\AdminDsh\DshDashboardController::class, 'getEventosJson'])
    ->name('admin.dsh.calendario.json');

    Route::post('/programacion/{id}/reasignar', [DshRevisionController::class, 'reasignarTecnico'])->name('admin.dsh.programacion.reasignar');
    

    // NOTA: Para el PDF (iframe), usamos la ruta de impresión que ya tenías en DshPtarController:
    // Route::get('/ptar/{id}/imprimir', ...)->name('admin.dsh.ptar.print');
   
    // 0. Dashboard Principal
    Route::get('/', [App\Http\Controllers\AdminDsh\DshDashboardController::class, 'index'])
        ->name('admin.dsh.dashboard');

    // 1. INVENTARIO DE PLANTAS (PTAR)
    Route::get('/inventario-ptars', [App\Http\Controllers\AdminDsh\DshPtarController::class, 'index'])
        ->name('admin.dsh.ptar.index');

    // ▼▼▼ AGREGA ESTA RUTA QUE ES LA QUE TE FALTA ▼▼▼
    Route::post('/inventario-ptars/importar', [App\Http\Controllers\AdminDsh\DshPtarController::class, 'importarCsv'])
        ->name('admin.dsh.ptar.importar');
    // ▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲

    // 2. VALIDACIÓN DE PROGRAMACIONES
    Route::get('/validacion-programacion', [App\Http\Controllers\AdminDsh\DshRevisionController::class, 'index'])
        ->name('admin.dsh.programacion.index');
    
    Route::get('/validacion-programacion/{id}', [App\Http\Controllers\AdminDsh\DshRevisionController::class, 'show'])
        ->name('admin.dsh.revision.show');
        
    Route::post('/validacion-programacion/{id}/update', [App\Http\Controllers\AdminDsh\DshRevisionController::class, 'updateEstado'])
        ->name('admin.dsh.revision.update');

    // 3. VALIDACIÓN DE ANÁLISIS
    Route::get('/validacion-analisis', [App\Http\Controllers\AdminDsh\DshAnalisisController::class, 'index'])
        ->name('admin.dsh.analisis.index');
    
        Route::get('/admin/dsh/api/buscar-titulares', [DshPtarController::class, 'buscarTitulares'])
    ->name('admin.dsh.api.titulares');

    Route::get('/api/buscar-proyectos', [DshPtarController::class, 'buscarProyectosPorNit'])
        ->name('admin.dsh.api.proyectos');

    // 1. Ruta para la VISTA de la bandeja de entrada de solicitudes de vinculación
    Route::get('/solicitudes-vinculacion', [DshPtarController::class, 'solicitudesPendientes'])
        ->name('admin.dsh.ptar.solicitudes');

    // 2. Ruta para el FORMULARIO que procesa la aprobación/rechazo
    Route::post('/procesar-vinculacion', [DshPtarController::class, 'procesarSolicitudPtar'])
        ->name('admin.dsh.ptar.procesar');

    Route::get('titular-detalle/{id}', [\App\Http\Controllers\titularCont::class, 'detalle'])
        ->name('admin.dsh.titular.detalle');    

    // 4. CATÁLOGOS
    Route::group(['prefix' => 'catalogos'], function () {
        
        // Reglas Sectoriales (Esto soluciona tu error actual)
        Route::post('/parametros/sector/agregar', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'storeSector'])
            ->name('admin.dsh.catalogos.sector.store');
        
        Route::delete('/parametros/sector/{id}', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'destroySector'])
            ->name('admin.dsh.catalogos.sector.destroy');

        // Límites Normativos (Esto previene el siguiente error)
        Route::post('/parametros/limite/agregar', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'storeLimite'])
            ->name('admin.dsh.catalogos.limite.store');

        Route::delete('/parametros/limite/{id}', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'destroyLimite'])
            ->name('admin.dsh.catalogos.limite.destroy');
        // AJAX: REÚSO
        Route::post('reuso', [DshCatalogosController::class, 'storeReuso'])
        ->name('admin.dsh.catalogos.reuso.store'); // <--- NOMBRE COMPLETO

        Route::delete('reuso/{id}', [DshCatalogosController::class, 'destroyReuso'])
        ->name('admin.dsh.catalogos.reuso.destroy'); // <--- NOMBRE COMPLETO
        
        // SIMULADOR DE NORMATIVA (NUEVO)
    Route::controller(DshSimuladorController::class)->group(function() {
        Route::get('/simulador', 'index')->name('admin.dsh.simulador.index');
        Route::post('/simulador/calcular', 'calcular')->name('admin.dsh.simulador.calcular');
    });
    // ▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲▲

        // ▲▲▲ HASTA AQUÍ ▲▲▲


        Route::get('/', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'index'])->name('admin.dsh.catalogos.index');
        Route::get('/laboratorios', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'indexLaboratorios'])->name('admin.dsh.catalogos.laboratorios');
        Route::post('/laboratorios', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'storeLaboratorio'])->name('admin.dsh.catalogos.laboratorios.store');
        Route::put('/laboratorios/{id}', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'updateLaboratorio'])->name('admin.dsh.catalogos.laboratorios.update');
        Route::get('/parametros', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'indexParametros'])->name('admin.dsh.catalogos.parametros');
        Route::get('/unidades', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'indexUnidades'])->name('admin.dsh.catalogos.unidades');
        Route::post('/parametros', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'storeParametro'])
        ->name('admin.dsh.catalogos.parametros.store');
        Route::put('/parametros/{id}', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'updateParametro'])
        ->name('admin.dsh.catalogos.parametros.update');

        Route::post('/parametros/config/agregar', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'storeConfig'])
        ->name('admin.dsh.catalogos.config.store');
        
        Route::delete('/parametros/config/{id}', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'destroyConfig'])
        ->name('admin.dsh.catalogos.config.destroy');
        // RUTAS PARA UNIDADES (AGREGAR ESTAS DOS)
    Route::post('/unidades', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'storeUnidad'])
        ->name('admin.dsh.catalogos.unidades.store');

    Route::put('/unidades/{id}', [App\Http\Controllers\AdminDsh\DshCatalogosController::class, 'updateUnidad'])
        ->name('admin.dsh.catalogos.unidades.update');
    });
        Route::get('/ptar/{id}', [DshPtarController::class, 'show'])->name('admin.dsh.ptar.show');

   // --- RUTAS DE MANTENIMIENTO (CRUD) ---
   
  // 1. Crear (Formulario y Guardar)
  Route::get('/ptar/crear/nuevo', [DshPtarController::class, 'create'])
      ->name('admin.dsh.ptar.create'); // <--- Corregido

  Route::post('/ptar/guardar', [DshPtarController::class, 'store'])
      ->name('admin.dsh.ptar.store');  // <--- Corregido

  // 2. Editar (Formulario y Actualizar)
  Route::get('/ptar/{id}/editar', [DshPtarController::class, 'edit'])
      ->name('admin.dsh.ptar.edit');   // <--- AQUÍ ESTABA EL ERROR

  Route::put('/ptar/{id}', [DshPtarController::class, 'update'])
      ->name('admin.dsh.ptar.update'); // <--- Corregido

  // 3. Eliminar (Soft Delete)
  Route::delete('/ptar/{id}', [DshPtarController::class, 'destroy'])
      ->name('admin.dsh.ptar.destroy');// <--- Corregido

      // Ruta para imprimir ficha
Route::get('/ptar/{id}/imprimir', [DshPtarController::class, 'imprimirFicha'])
    ->name('admin.dsh.ptar.print');
});


route::group(['middleware' => ['auth','admin','dobleFactor']], function () {
    Route::get('/dashboard', [inicioCont::class, 'index'])->name('inicio');
    // ¡NUEVA RUTA PARA NUESTRO PANEL DE CONTROL!
    Route::get('/panel-principal', [usuarioCont::class, 'showDashboard'])->name('panel-principal');

    Route::get('ayuda', [ayudaCont::class, 'index'])->name('ayuda');
    Route::get('/', [usuarioCont::class, 'showDashboard'])->name('panel-principal');
});

//VERIFICACION 2FA
Route::post('/verificacion/code', [usuarioCont::class, 'verifyCode'])->name('usuario.codigo-verificar');
Route::get('/verify', [usuarioCont::class, 'verificacion'])->name('usuario.verificacion');


route::group(['prefix'=> 'administrar','middleware' => ['auth','admin' , 'dobleFactor']], function() {

            //RUTAS INTEGRACION CON VARES
            Route::get('vares/', [ptarController::class, 'getVares'])->name('vares');



            //RUTAS PLANTAS DE TRATAMIENTO MODULO DSH//
            Route::get('resultados/ptars', [ptarController::class, 'index'])->name('resultados.petars');
            Route::get('resultados/ptars/buscando/{busqueda?}', [ptarController::class, 'buscador'])->name('resultadosptar.buscador');
            Route::get('resultados/ptars/documento/{idReporte}', [ptarController::class, 'verResultado'])->name('documento-resultado');
            Route::get('resultados/export-excel/{palabra?}', [ptarController::class, 'ExportarExcel'])->name('resultadosptars.excel');


            //RUTAS MODULO DE PROGRAMACIONES//
            Route::get('programaciones/agregar', [programacionController::class, 'agregarProgramacion'])->name('programacion.agregar');
            Route::get('programaciones/exportar/{actividadProgramacion?}/{fechaInicio?}/{fechaFin?}/{estadoProgramacion?}/{grupoEvaluador?}/{palabra?}', [programacionController::class, 'exportExcel'])->name('programacion.exportar-excel');
            Route::get('programaciones/administrar', [programacionController::class, 'index'])->name('programacion.administrar');
            Route::get('programacion/evaluacion/{idProgramacion?}', [programacionController::class, 'modalEvaluacion'])->name('programacion.evaluacion');
            Route::get('programacion/crear', [programacionController::class, 'crear'])->name('programacion.crear');
            Route::get('programacion/actividad', [programacionController::class, 'modalActividad'])->name('programacion.modalActividad');
            Route::post('programacion/actividad/agregar', [programacionController::class, 'agregarActividad'])->name('programacion.agregarActividad');
            Route::get('programacion/proyectos-tecnico/{idTecnico?}', [programacionController::class, 'proyectosPorTecnico'])->name('proyectos-por-tecnico');
            Route::post('programacion/agregar', [programacionController::class, 'guardarProgramacion'])->name('programacion.guardar');
            Route::post('programacion/evaluacion/guardar', [programacionController::class, 'evaluacionProgramacion'])->name('programacion.evaluacion-guardar');
            Route::get('programacion-buscar/{actividadProgramacion?}/{fechaInicio?}/{fechaFin?}/{estadoProgramacion?}/{grupoEvaluador?}/{palabra?}', [programacionController::class, 'buscador'])->name('programacion.buscador');


            //CONEXION API CORRESPONDENCIA INTERNA
            Route::post('correspondencia/interna', [proyectoCont::class, 'saveCorrespondenciaOficio'])->name('correspondencia-interna');
            Route::get('correspondencia/interna/obtener/form/{identificador?}/{tipo?}', [proyectoCont::class, 'getViewCorrespondenciaInterna'])->name('correspondecia_interna_view');


            //MODULOS GENERADOR QR
            Route::get('documentosVarios/generardorqr/', [DocumentoController::class, 'documentosVariosIndex'])->name('documentosVarios.index');
            Route::get('documentosVarios/generardorqr/todosDocumentos', [DocumentoController::class, 'documentosVariosIndexTodos'])->name('documentosVariosTodos.index');
            Route::get('documentosVarios/modal/ingreso/', [DocumentoController::class, 'showModalQR'])->name('modal.qr');
            Route::get('documentosVarios/modal/editar/{idDocumentoEditar}', [DocumentoController::class, 'showModalQREditar'])->name('modal.qr-editar');
            Route::post('documentos/varios/guardar/docs', [DocumentoController::class, 'guardarDocumentoQR'])->name('documentoqr.guardar');
            Route::post('documentos/varios/guardar/docs/editar', [DocumentoController::class, 'EditarDocumenteQR'])->name('documentoqr.editar');



    //GOOGLE DRIVE API//
           //RUTAS INTERACCION GOOGLE
           Route::get('google/documentos/', [GoogleController::class, 'index'])->name('documentos-google');
           Route::get('google/create-dir/{idProyecto?}/{modificacion?}', [GoogleController::class, 'createDriveDirectory'])->name('google-createDirectory');//creará directorio en google
           Route::get('create-file/google/{subdirectorio?}/{nombreArchivo?}/{tipoDoc?}/{idProyecto?}', [GoogleController::class, 'createGoogleFile'])->name('google-createFile');
           Route::get('list-directories', [GoogleController::class, 'listDirectories'])->name('google-listDirectories');
           Route::get('list-subdirectories/{path?}', [GoogleController::class, 'listSubdirectories'])->name('list-subdirectories-per-path');
           Route::get('google/list-files/{pathSubDir?}/{subdirectoryName?}/{directorio?}', [GoogleController::class, 'listFiles'])->name('list-files-per-directories');
           Route::get('google/pdf/export/{basename?}', [GoogleController::class, 'exportSavePdf'])->name('pdf_google_export');
            // Ruta para generar el Google Doc (NUEVA)
            Route::get('/proyecto/reporte/google-doc', [CategorizacionController::class, 'exportarGoogleDoc'])->name('reporte.google-doc');

           //RUTAS GESTIONES SISTEMA
           Route::get('google/agregar/aprobacion/modal/{basename?}', [GoogleController::class, 'modalSocilitudAprobacion'])->name('modal_aprobacion');
           Route::get('google/mostrar/aprobacion', [GoogleController::class, 'indexAprobaciones'])->name('mostrar.aprobacion-google');
           Route::get('aprobacion-buscar/{tipoAprobacion?}/{usuario?}/{fechaSolicitud?}/{fechaRevision?}/{estadoAprobacion?}/{palabra?}', [GoogleController::class, 'buscador'])->name('aprobacion.buscador');
           Route::get('google/aprobacion/aprobar/modal/{ID_APROBACION?}', [GoogleController::class, 'getModalAprobacion'])->name('aprobacion.modal');
           Route::get('google/historial/aprobaciones/{ID_RECURSO?}', [GoogleController::class, 'historialAprobaciones'])->name('historial_aprobaciones.recurso');
           Route::get('google/historial/aprobaciones/files/{basename?}', [GoogleController::class, 'historialAprobacionesFile'])->name('historial_aprobaciones.recurso-file');
           Route::get('google/revisar/recurso/{ID_RECURSO?}', [GoogleController::class, 'historialAprobaciones'])->name('verificar.recurso');
           Route::get('google/editar/recurso/{basename?}', [GoogleController::class, 'editarRecurso'])->name('editar.recurso');
           Route::get('google/editar/recurso/aprobacion/{idRecurso?}', [GoogleController::class, 'visualizarRecursoAprobacion'])->name('editar.recurso-aprobacion');
           Route::get('google/vinculacion/recurso/sea/{email?}/{recurso?}', [GoogleController::class, 'vincularRecursoDriveUser'])->name('vincular.recurso-sea_usuario');
           Route::get('google/upload/files/{rutaArchivo?}/{path?}/{descripcion?}', [GoogleController::class, 'createFileGoogle'])->name('upload.files');
           Route::get('google/getInfoTitular/{idProyecto?}', [GoogleController::class, 'getDataNotaConsultaPublicaPlantilla'])->name('titular-plantilla');//eliminar
           Route::post('google/aprobacion/aprobar', [GoogleController::class, 'agregarAprobacion'])->name('aprobacion.aprobar');
           Route::post('google/solicitud/aprobacion', [GoogleController::class, 'agregarSolicitudAprobacion'])->name('aprobacion-agregar.solicitud');
           Route::get('google/tecnicos/proyecto/{idProyecto?}', [GoogleController::class, 'getUsuariosVinculadosProyectoSea'])->name('tecnico_google_proyecto');
    //GOOGLE DRIVE API//


    //FIRMA CERTIFICADA//
            //BUSCADORES FIRMA ELECTRONICA//
            Route::get('solicitudFirma/buscar/{tipoDocumento?}/{palabra?}', [GoogleController::class, 'buscadorSolicitudFirma'])->name('solicitud.buscador');
            Route::get('solicitudesAll-buscar/{tipoDocumentoAll?}/{palabraAll?}', [GoogleController::class, 'buscadorSolicitudesAll'])->name('solicitudesFirma.buscadorAll');
            Route::get('google/documentos/firmas/buscador/documentos/finalizados/{palabraFinalizado?}', [GoogleController::class, 'buscadorDocumentosFinalizados'])->name('google.documentosFinalizados-buscador');
            Route::get('google/documentos/firmas/buscador/documentos/notificar/{palabraNotificarDoc?}', [GoogleController::class, 'buscadorDocumentosNotificar'])->name('google.documentosNotificar-buscador');
            Route::get('google/firmaCert/docsAFirmar/{tipoDocumento?}/{palabra?}', [GoogleController::class, 'buscadorDocsAFirmar'])->name('google.docsAFirmar-buscador');
            Route::get('google/docsAFirmar/all/obtener/{tipoDocumentoTodo?}/{usuarioAsig?}/{palabraTodo?}', [GoogleController::class, 'buscadorDocsAFirmarAll'])->name('google.docsAFirmarAll-buscador');
            Route::get('misDocsFirmados/buscar/{tipoDocumento?}/{palabra?}', [GoogleController::class, 'buscadorMisDocumentosFirmados'])->name('misFirmados.buscador');

            Route::get('prueba/fes/', [GoogleController::class, 'testSimple'])->name('prueba.fes');

            Route::get('solicitudFirma/get', [GoogleController::class, 'solicitudFirma'])->name('google.docsSolicitudFirma');
            Route::get('google/documentos/firmas/documentosNotificar/aprobaRechazo/{solicitudFirmaId?}/{tipoRechazoAprob?}', [GoogleController::class, 'loadModalAprobaRechazo'])->name('google.documentosNotiAprobaRechazo-modal');
            Route::get('google/documentos/firmas/abortar/firma/proceso/{asignacion?}', [GoogleController::class, 'loadModalRechazoFirma'])->name('google.rechazoFirmaModal');
            Route::get('google/documentos/firmas/modal/solicitud', [GoogleController::class, 'modalSolicitudFirma'])->name('google.solicitudFirma-modal');
            Route::get('google/documentos/firmasGerencia', [GoogleController::class, 'docsFirmasGerencia'])->name('google.docsfirmaGerencia');
            Route::get('google/documentos/redireccionar/documentoFirmado/{solicitudFirma?}', [GoogleController::class, 'redireccionarFirmado'])->name('google.redireccionarFirmado');
            Route::get('google/documentos/paraFirma', [GoogleController::class, 'indexDocumentosAFirmar'])->name('google.docsParaFirma');
            Route::get('google/documentos/paraFirmaAll', [GoogleController::class, 'indexDocumentosAFirmarAll'])->name('google.docsParaFirmaAll');
            Route::get('google/documentos/firmados', [GoogleController::class, 'docsFirmados'])->name('google.docsFirmados');
            Route::get('google/documentos/notificar', [GoogleController::class, 'docsNotificar'])->name('google.docsNotificar');
            Route::get('google/documentos/solicitudes/obtener/all', [GoogleController::class, 'solicitudesFirmaAllMostrar'])->name('google.solicitudesAll-All'); //obtener todas las solicitudes administrador //
            Route::get('google/documentos/repositorio', [GoogleController::class, 'docsRepositorio'])->name('google.docsRepositorio');
            Route::get('google/generarDocumentoUrl/{IdSolicitudFirma?}', [GoogleController::class, 'mostrarDocumentoPDF'])->name('google.documentoObtenerUrl');
            Route::post('google/documentos/firmas/solicitud/guardar', [GoogleController::class, 'saveSolicitudFirma'])->name('google.solicitudFirma-save');
            Route::post('google/documentos/firmas/aprobacion/notificar/documentos/', [GoogleController::class, 'saveAprobacionRechazoDocNotificar'])->name('google.documentosNotificar-save');
            Route::post('google/documentos/firmas/proceso/abortado', [GoogleController::class, 'saveAbortarProcesoFirma'])->name('google.abortarProcesoFirma');
            Route::get('solicitudFirma/misDocs/firmados', [GoogleController::class, 'misDocumentosFirmados'])->name('google.misdocsFirmados');

            Route::get('google/firmar/documento/fec/solicitudes/{solicitudFirmaId?}/{asignacion?}', [GoogleController::class, 'firmarDocFec'])->name('google.firmarDocFec');
            Route::get('google/certificada/fec/modal/{position?}/{npage?}/{solicitudFirmaId?}', [GoogleController::class, 'modalPinFirma'])->name('google.fecModal');
            Route::get('google/modal/asignacion/firmantes/{solicitudFirmaId?}', [GoogleController::class, 'getModalAsignacionFirma'])->name('google.asignacionesFirmaFec');
            Route::get('google/firmaCert/validar/firmantes/{solicitudFirmaId?}', [GoogleController::class, 'validarFirmantes'])->name('google.validarFirmantes');
            Route::get('google/modal/asignacion/firmantes/usuarios', [GoogleController::class, 'getModalUsuariosParaFirma'])->name('google.usuariosFirmantes');//NO
            Route::get('google/modal/asignacion/firmantes/usuarios/save/{solicitudFirmaId?}/{usua_id?}', [GoogleController::class, 'saveUsuariosAsignacion'])->name('google.usuariosFirmanteSave');
            Route::post('google/certificada/fec/', [GoogleController::class, 'firmaElectronica'])->name('google.firma_certificada_firmar');
            Route::get('validadorFEC', [GoogleController::class, 'viewValidadorFEC'])->name('fec.validador');
   
   
            //Nueva ruta, apaulino
            Route::get('solicitudes-firma/ajax/buscar', [GoogleController::class, 'buscarMisSolicitudesAjax'])->name('mis-solicitudes.ajax.buscar');    
            //  Ruta para la carga inicial de la página con la lógica AJAX correcta.
            Route::get('mis-solicitudes/vista', [GoogleController::class, 'vistaMisSolicitudes'])->name('mis-solicitudes.vista');
            //  Ruta que ya creamos para las peticiones AJAX de búsqueda/paginación.
            Route::get('mis-solicitudes/ajax/buscar', [GoogleController::class, 'buscarMisSolicitudesAjax'])->name('mis-solicitudes.ajax.buscar');

            // ▼▼▼ AÑADIR ESTAS DOS NUEVAS RUTAS PARA LA BANDEJA DE FIRMAS ▼▼▼
    
            // 1. Ruta para la VISTA principal de la bandeja de firmas.
            Route::get('bandeja-de-firmas', [GoogleController::class, 'vistaBandejaDeFirmas'])->name('bandeja-firmas.vista');

            // 2. Ruta para las peticiones AJAX de la bandeja.
            Route::get('bandeja-de-firmas/ajax/buscar', [GoogleController::class, 'buscarEnBandejaAjax'])->name('bandeja-firmas.ajax.buscar');


            
            //FIRMA CERTIFICADA//


        ////////////--------------------------------CATEGORIZACION---------------------------------------////////////

        Route::get('/pia/index/', [CategorizacionController::class, 'index'])->name('pia.index');
        Route::get('/pia/escenarios/{idCategoriaPia}/', [CategorizacionController::class, 'modalEscenariosPia'])->name('pia.escenarios');
        Route::get('/isa/index/', [CategorizacionController::class, 'obtenerIsa'])->name('isa.index');
        Route::get('/rai/resultado/{idProyecto?}/', [CategorizacionController::class, 'obtenerRaiVerificar'])->name('rai.resultado');
        Route::get('/isa/consultaEspacial', [CategorizacionController::class, 'consultaEspacial'])->name('isa.espacial');
        Route::get('/pia/escenarios/tabla/{idCategoriaPia?}',[CategorizacionController::class, 'escenariosPia'])->name('escenarios-tabla');
        Route::get('/pia/calcular/{sumatoria}',[CategorizacionController::class, 'calcularPia'])->name('pia-calculo');
        Route::get('/pia/valores/escenarios/saved',[CategorizacionController::class, 'guardarEscenariosPia'])->name('guardarEscenarios.pia');

        Route::get('/isa/analisis/generar',[CategorizacionController::class, 'obtenerAnalisisIsa'])->name('analisis.obtener');


        Route::get('/ina/index/obtener',[CategorizacionController::class, 'indexIna'])->name('index_ina');
        Route::post('/categorizacion/generales/guardar/{accion?}',[CategorizacionController::class, 'saveGeneralesProyecto'])->name('guardarDatosGenerales');
        Route::get('/ina/categorias/obtener/',[CategorizacionController::class, 'guardarActividadesIna'])->name('ina-save-actividades');
        Route::get('/ina/secciones/divisiones/{idSeccion?}',[CategorizacionController::class, 'obtenerDivisionesIna'])->name('ina-secciones-divisiones');
        Route::get('/ina/secciones/divisiones/clases/{idDivision?}',[CategorizacionController::class, 'obtenerClasesIna'])->name('ina-secciones-divisiones-clases');
        Route::get('/ina/secciones/divisiones/clases/actividades/{idIna?}',[CategorizacionController::class, 'obtenerSubActividadesIna'])->name('ina-secciones-divisiones-clases-actividades');
        Route::get('/ina/secciones/divisiones/clases/actividades/busqueda/{terminoBusqueda?}',[CategorizacionController::class, 'obtenerSubActividadesInaPorNombreOClase'])->name('ina-secciones-divisiones-clases-actividades-busqueda');
        Route::get('/ina/secciones/divisiones/clases/subActividad/{subActividad?}',[CategorizacionController::class, 'obtenerClaseIna'])->name('subActividad-obtener-clase');
        Route::get('/ina/secciones/divisiones/clases/subActividad/identificadores/ina/{idSubActividad?}',[CategorizacionController::class, 'getIdentificadorActividadesClasesIna'])->name('identificadores-subActividad');
        Route::get('/ina/secciones/divisiones/clases/identificadores/{ina?}',[CategorizacionController::class, 'obtenerIdsClases'])->name('identificadores-subClase');
        Route::get('/ina/secciones/divisiones/clases/identificar/ina/{subActividad?}',[CategorizacionController::class, 'obtenerIdIna'])->name('obtener-ina');
        Route::get('/ina/escenarios/{idActividad?}',[CategorizacionController::class, 'obtenerEscenariosIna'])->name('ina-escenarios');
        Route::get('/ina/guardar/escenarios',[CategorizacionController::class, 'guardarEscenariosIna'])->name('guardar.escenarios');
        Route::get('/ina/escenarios/cargar/actividades',[CategorizacionController::class, 'cargarEscenariosActividadesIna'])->name('cargar-escenarios-ina');
        Route::get('/orquestar/vista/seguimiento/{idProyecto?}',[CategorizacionController::class, 'orquestadorView'])->name('seguimiento.orquestar');

        Route::get('/municipios/{departamentoId}', [CategorizacionController::class, 'obtenerMunicipios'])->name('distritosPorDepartamento');


        ///Subir Documento////
        Route::post('documentos/categorizacion/documento/subir', [CategorizacionController::class, 'subirDocumento'])->name('documento.subir');
        //Rutas de anulación
        Route::post('documentos/categorizacion/documento/solicitar-anulacion', [CategorizacionController::class, 'solicitarAnulacionDocumento'])->name('documento.solicitar-anulacion');
        Route::post('documentos/categorizacion/documento/procesar-anulacion', [CategorizacionController::class, 'procesarAnulacionDocumento'])->name('documento.procesar-anulacion');
        Route::get('ventanilla/documentos-aprobados/{id}', [CategorizacionController::class, 'obtenerDocumentosAprobados'])->name('ventanilla.docs.aprobados');
        // ______________________________________
        
        
        Route::get('/proyecto/reporte/pdf', [CategorizacionController::class, 'exportarPDF'])->name('reporte.pdf');

        Route::get('documentos/categorizacion/documento/verDocumento/{identificador?}/{tipo?}', [CategorizacionController::class, 'showDocument'])->name('show.document');

        Route::get('generadorDocumentos/{idProyecto?}/{categoria?}/{evaluacion?}', [CategorizacionController::class, 'generarDocumentacionTecnica'])->name('generar_documentos');

        //presentar informacion ambiental
        Route::get('/proyecto/categorizacion/presentar/informacion/ambiental', [CategorizacionController::class, 'presentarDocumentacion'])->name('presentar.info');



        Route::get('/proyecto/categorizacion/index', [CategorizacionController::class, 'ViewProyectosCategorizacion'])->name('categorizacion.generales-index');
        Route::get('/proyecto/categorizacion/index/generales/{proceso?}/{idProyecto?}', [CategorizacionController::class, 'FormDatosGeneralesCategorizacion'])->name('categorizacion.generales-form');

        //gestionTitularesProyecto
        Route::get('/proyecto/categorizacion/titularidad/{idProyecto?}',[CategorizacionController::class, 'obtenerTitularesPorUsuario'])->name('agregar.titularidad');
        Route::get('/proyecto/categorizacion/save/titularidad',[CategorizacionController::class, 'guardarTitularProyecto'])->name('guardar.titularidad');


        //Ventanilla verificación documentos.
        Route::get('/proyecto/ventanilla/verificacion/documentos', [VentanillaController::class, 'indexVentanillaCategorizacion'])->name('ventanilla_verificacion.index');
        Route::get('/proyecto/ventanilla/buscar-en-ventanilla-categorizacion/verificacion/documentos/{palabra?}', [VentanillaController::class, 'BuscarCategorizacion'])->name('buscar-ventanilla-categorizacion');
        Route::get('/proyecto/ventanilla/documentos/verificacion/{idProyecto?}', [VentanillaController::class, 'getVistaDocumentosCategorizacion'])->name('documentos.proyecto');
        Route::post('documentos/categorizacion/documento/observar', [VentanillaController::class, 'observarDocumento'])->name('documento.observar');

        Route::get('documentos/categorizacion/documento/notificar/observaciones', [VentanillaController::class, 'notificarObservacionesUsuario'])->name('notificar.observaciones-documentacion');
        Route::get('documentos/categorizacion/documento/notificar/aprobacion/documentos', [VentanillaController::class, 'notificarProcesoEvaluacionUsuario'])->name('notificar.aprobacion-documentacion');
        // --- INICIO: NUEVAS RUTAS DE REVISIÓN TÉCNICA ---
        Route::get('/ventanilla/revision-documentos/{idProyecto?}', [VentanillaController::class, 'vistaRevisionDocumentos'])
        ->name('ventanilla.revision.view');

        Route::post('/ventanilla/procesar-documento', [VentanillaController::class, 'procesarEstadoDocumento'])
        ->name('ventanilla.documento.procesar');

        Route::post('/ventanilla/dictaminar-ingreso', [VentanillaController::class, 'dictaminarIngreso'])
        ->name('ventanilla.dictaminar.ingreso');
        // --- FIN NUEVAS RUTAS ---


       //Ventanilla verificación de proyectos///
       Route::get('/proyecto/ventanilla/verificacion/proyectos', [VentanillaController::class, 'indexVentanillaCategorizacionProyectos'])->name('ventanilla_verificacion_proyectos.index');
       Route::get('/proyecto/ventanilla/buscar/categorizacion/verificacion/proyectos/{palabra?}', [VentanillaController::class, 'buscarCategorizacionProyectos'])->name('buscar-ventanilla-categorizacion-proyectos');
       Route::get('documentos/categorizacion/proyecto/aprobar/ingreso/documentacion', [VentanillaController::class, 'notificarAprobacionIngresoDocumentos'])->name('notificar.aprobacion-proyecto');
        //  AÑADE ESTA NUEVA RUTA 
       Route::post('documentos/categorizacion/proyecto/aceptar-y-asignar', [VentanillaController::class, 'AsignarIdentificador'])->name('categorizacion.aceptar-asignar');
    
       Route::post('documentos/categorizacion/proyecto/rechazar', [VentanillaController::class, 'notificarRechazoProyecto'])->name('notificar.rechazo-proyecto');

      
        ////////////-------------------------------CATEGORIZACION---------------------------------------////////////

        ////////////-------------------------------MATPEL---------------------------------------////////////

        //Ventanilla verificación de tramites
        Route::get('/proyecto/ventanilla/verificacion/matpel', [MatpelController::class, 'indexVentanillaTramitesMatpel'])->name('ventanilla_verificacion_tramites_matpel.index');
        Route::get('/proyecto/ventanilla/buscar/verificacion/matpel/{palabra?}', [MatpelController::class, 'buscarTramiteMatpel'])->name('buscar-ventanilla-tramites-matpel');

        //Vista de datos tramites matpel
        Route::get('proyecto/view/tramites/matpel/{idTramite?}', [MatpelController::class, 'viewTramiteIndex'])->name('view-tramites-matpel');
        //Route::get('proyecto/view/tramites-autorizados/matpel/{idTramite?}', [MatpelController::class, 'viewTramiteAurorizado'])->name('view-tramites-autorizados-matpel');
        
        //Vista archivo de factura de tramite
        Route::get('proyecto/matpel/factura/pdf/{id}', [MatpelController::class, 'verPdf'])->name('factura.pdf');
        Route::get('proyecto/matpel/material/pdf/{id}', [MatpelController::class, 'verPdfSeguridad'])->name('material.pdf');

        //Conexión APIs CIEX - Registros de tramites
        Route::post('proyecto/matpel/tramite/accion',[MatpelController::class, 'accionTramite'])->name('matpel.tramite.accion');
        Route::post('proyecto/matpel/tramite/accion-api', [MatpelController::class, 'accionTramiteSoloApi'])->name('matpel.tramite.accion_api');
        Route::get('test-obtener-token', [MatpelController::class, 'obtenerTokenCiex'])->name('matpel.token');
        Route::get('/test-ciex-token', function() {
            return app(App\Http\Controllers\MatpelController::class)
                ->obtenerTokenCiex();
        });

        ////////////-------------------------------MATPEL---------------------------------------////////////

        //RUTAS CHATBOT DE ASISTENCIA VIRTUAL IA
       Route::get('chatbot/', [VentanillaController::class, 'asistenteVirtual'])->name('chatbot');

});



            //VISUALIZADOR CATEGORIZACION
            Route::get('/visualizador/categorizacion/{idProyecto?}', [CategorizacionController::class, 'visualizadorProyectosCategorizacion'])->name('visualizador.categorizacion-proyecto');


            //VISUALIZADOR DE DOCUMENTOS FIRMA RESOLUCIONES
            Route::get('visualizador/documentos/firma/{idEvaluacion?}', [proyectoCont::class, 'visualizarDocumentoFirma'])->name('visualizador.firma');
            Route::get('documento/noCargado', [proyectoCont::class, 'documentoNoCargado'])->name('visualizador.sinDocumento');
            Route::post('firmar/documento/electronica/', [proyectoCont::class, 'firmarDocumento'])->name('firma.electronica');
            Route::get('firma/documento/credenciales', [usuarioCont::class, 'modalCredenciales'])->name('firma.credenciales');
            Route::post('firma/save', [usuarioCont::class, 'saveCredentials'])->name('credenciales.guardar');
            Route::get('firma/modal/pin/{idEval?}', [proyectoCont::class, 'ingresarPinFirma'])->name('modal.pin');

            //VISUALIZADOR DE OBSERVACIONES
            Route::get('visualizador/observaciones/firma/{idObservacion?}', [observacionController::class, 'visualizadorObservacionesFirma'])->name('visualizadorObservacion.firma');

            //VISUALIZADOR DE CONSULTA PUBLICA
            Route::get('visualizador/consultaPublica/firma/{idConsultaPublica?}', [ConsultaPublicaController::class, 'visualizadorConsultaPublicaFirma'])->name('visualizadorCosultaPublica.firma');

            //VISUALIZADOR DE FIANZA
            Route::get('visualizador/fianza/firma/{idFianza?}', [SolicitudFianzaController::class, 'visualizadorFianzaFirma'])->name('visualizadorFianza.firma');

            //VISUALIZADOR DOCUMENTOS DE SALIDA NO AUTOMÁTICOS
            Route::get('visualizador/otros/documentos/firma/{idDocumento?}', [proyectoCont::class, 'visualizarOtrosDocumentosFirma'])->name('visualizadorDocumentosManuales.firma');


            //RUTAS PARA MODULO DE DOCUMENTACION
            Route::get('documentacion/proyecto/obtener/{idProyecto}', [DocumentoController::class, 'obtenerEvaluaciones'])->name('obtener.documentacion-proyecto');
            Route::get('documentacion/proyecto/obtener/documentos/{idEvaluacion}', [DocumentoController::class, 'obtenerDocumentosPorEvaluacion'])->name('obtener.documentosPorEvaluacion');
            Route::get('/obtener/documento/{urlArchivo?}', [proyectoCont::class, 'obtenerDocumento'])->name('obtener.documentoExterno');


            //RUTAS VISUALIZADOR DE DOCUMENTOS VARIOS - GENERADOR QRS
            Route::get('documentos/varios/documento/obtener/{idDocumento}', [DocumentoController::class, 'verDocumento'])->name('obtener.documento-varios');
            Route::get('visualizador/varios/documentos/firma/{idDocumentoVario?}', [DocumentoController::class, 'visualizadorDocumentoVarios'])->name('visualizadorDocumentosVarios.firma');



            Route::get('notificaciones', [inicioCont::class, 'Notificaciones'])->name('notificaciones');
            Route::get('paginador-notificaciones', [inicioCont::class, 'PagerNoty'])->name('pager-notificacion');

            Route::get('informacion-poligonos', [ApiController::class, 'poligonos'])->name('api.poligonos');
            Route::get('informacion-puntos', [ApiController::class, 'proyectos'])->name('api.puntos');
            Route::get('proximity-denuncias', [ApiController::class, 'DenunciaProximity'])->name('api.denuncias.proximity');
            Route::get('informacion-poligonos-finalizados', [ApiController::class, 'poligonosEnded'])->name('api.poligonos-ended');
            Route::get('informacion-puntos-finalizados', [ApiController::class, 'proyectosEnded'])->name('api.puntos-ended');
            Route::get('obtener-resolucion-proyecto/{id}', [ApiController::class, 'GetResolucion'])->name('api.resolucion');

            Route::get('informacion-planlaguna', [ApiController::class,'planLagunaInventario'])->name('api.planlaguna');
            Route::get('eltunco',[ApiController::class, 'playaTuncoInventario'])->name('api.tunco');
            Route::get('lagocoatepeque',[ApiController::class, 'lagoCoatepequeInventario'])->name('api.coatepeque');

            Route::get('backend/api/tramite/{id_proyecto?}',[ApiController::class, 'getInfoProyectosApiTramites'])->name('api.proyectos-ventanilla');//api-ventanilla-transporte
            Route::get('get/catalogosMatpel',[ApiController::class, 'getCatalogosMatpel'])->name('api.catalogosMatpel');//catalogo ventanilla-transporte

            Route::get('descargar-doc-titular/{Evaluacion}/{Url}/{IdDoc}/{Email}/{confirmar?}/{tipo?}', [titularCont::class, 'DescargarFile'])->name('descargar.descargarFile');
            Route::post('ver-doc-request', [titularCont::class, 'GuardarProceso'])->name('ver-doc-request');

            Route::get('olvido-pass', [inicioCont::class, 'GetModalPass'])->name('olvido.pass');
            Route::post('olvido-pass-mail', [inicioCont::class, 'CambiarPass'])->name('olvido-pass.mail');



route::group(['prefix' => 'administrar', 'middleware' => ['auth', 'admin', 'dobleFactor']], function () {


    route::group(['middleware' => ['routeIn:paises']], function () {
        Route::get('paises', [paisesCont::class, 'index'])->name('paises');
        Route::get('paises/buscador/{palabra?}', [paisesCont::class, 'buscador'])->name('paises.buscador');
        Route::get('paises/refrescar', [paisesCont::class, 'refrescar'])->name('paises.refrescar');
        Route::post('paises/crear', [paisesCont::class, 'crear'])->name('paises.crear');
        Route::put('paises/{id}/editar', [paisesCont::class, 'editar'])->name('paises.editar');
        Route::post('pais/guardar', [paisesCont::class, 'guardar'])->name('pais.guardar');
        Route::put('paises/{id}', [paisesCont::class, 'actualizar'])->name('paises.actualizar');
        Route::post('paises/eliminar-pais', [paisesCont::class, 'EliminarPais'])->name('paises.delete-pais');

    });

    route::group(['middleware' => ['routeIn:departamentos']], function () {
        Route::get('departamentos', [departamentosCont::class, 'index'])->name('departamentos');
        Route::get('departamentos/buscador/{palabra?}', [departamentosCont::class, 'buscador'])->name('departamentos.buscador');
        Route::get('departamentos/refrescar', [departamentosCont::class, 'refrescar'])->name('departamentos.refrescar');
        Route::post('departamentos/crear', [departamentosCont::class, 'crear'])->name('departamentos.crear');
        Route::put('departamentos/{id}/editar', [departamentosCont::class, 'editar'])->name('departamentos.editar');
        Route::post('departamentos/guardar', [departamentosCont::class, 'guardar'])->name('departamentos.guardar');
        Route::put('departamentos/{id}', [departamentosCont::class, 'actualizar'])->name('departamentos.actualizar');
        Route::post('departamentos/eliminar-departamento', [departamentosCont::class, 'EliminarDepartamento'])->name('departamentos.delete-departamento');
    });

    route::group(['middleware' => ['routeIn:municipios']], function () {
        Route::get('municipios', [municipiosCont::class, 'index'])->name('municipios');
        Route::get('municipios/buscador/{palabra?}', [municipiosCont::class, 'buscador'])->name('municipios.buscador');
        Route::get('municipios/refrescar', [municipiosCont::class, 'refrescar'])->name('municipios.refrescar');
        Route::post('municipios/crear', [municipiosCont::class, 'crear'])->name('municipios.crear');
        Route::post('municipios/guardar', [municipiosCont::class, 'guardar'])->name('municipios.guardar');
        Route::put('municipios/{id}', [municipiosCont::class, 'actualizar'])->name('municipios.actualizar');
        Route::post('municipios/eliminar-municipio', [municipiosCont::class, 'EliminarMunicipio'])->name('municipios.delete-municipio');
    });

    route::group(['middleware' => ['routeIn:perfiles']], function () {
        Route::get('perfiles', [rolesCont::class, 'index'])->name('perfiles');
        Route::get('perfiles/buscador/{palabra?}', [rolesCont::class, 'buscador'])->name('perfiles.buscador');
        Route::get('perfiles/refrescar', [rolesCont::class, 'refrescar'])->name('perfiles.refrescar');
        Route::post('perfiles/editar', [rolesCont::class, 'ShowEditModal'])->name('perfiles.editar');
        Route::post('perfiles/guardar', [rolesCont::class, 'EditRol'])->name('perfiles.guardar');
        Route::post('perfiles/menus', [rolesCont::class, 'ShowMenus'])->name('perfiles.menus');
        Route::post('perfiles/edit_permiso', [rolesCont::class, 'EditPermiso'])->name('perfiles.edit_permiso');
        Route::post('perfiles/get_privilegios', [rolesCont::class, 'GetPermisosByMenu'])->name('perfiles.get_privilegios');
        Route::post('perfiles/edit_privilegio', [rolesCont::class, 'EditarPrivilegio'])->name('perfiles.edit_privilegio');
        Route::post('perfiles-eliminar', [rolesCont::class, 'EliminarRol'])->name('perfiles.delete');
    });

    Route::get('usuarios', [usuariosCont::class, 'index'])->name('usuarios');
    Route::get('usuarios/buscador', [usuariosCont::class, 'buscador'])->name('usuarios.buscador');
    Route::get('usuarios/refrescar', [usuariosCont::class, 'refrescar'])->name('usuarios.refrescar');
    Route::post('usuarios/crear', [usuariosCont::class, 'crear'])->name('usuarios.crear');
    Route::put('usuarios/{id}/editar', [usuariosCont::class, 'editar'])->name('usuarios.editar');
    Route::post('usuarios', [usuariosCont::class, 'guardar'])->name('usuarios.guardar');
    Route::put('usuarios/{id}', [usuariosCont::class, 'actualizar'])->name('usuarios.actualizar');
    Route::delete('usuarios/{id}/eliminar', [usuariosCont::class, 'eliminar'])->name('usuarios.eliminar');


    Route::post('cambiar-password-login', [usuarioCont::class, 'ChangePass'])->name('change-pass');

    route::group(['middleware' => ['routeIn:usuario']], function () {
        Route::get('usuario', [usuarioCont::class, 'index'])->name('usuario');
        Route::get('usuario/buscador/{tipo?}/{palabra?}', [usuarioCont::class, 'buscador'])->name('usuario.buscador');
        Route::get('usuario/refrescar', [usuarioCont::class, 'refrescar'])->name('usuario.refrescar');
        Route::get('cambiarPassword', [usuarioCont::class, 'mostrarCambiarPassView'])->name('usuario.changePass');
        Route::post('usuario/modal-editar', [usuarioCont::class, 'ShowModal'])->name('usuario.modal');
        Route::post('usuario/guardar', [usuarioCont::class, 'guardar'])->name('usuario.guardar');

    });

    route::group(['middleware' => ['routeIn:titulares']], function () {
        Route::get('titulares', [titularCont::class, 'index'])->name('titulares');
        Route::get('titulares/buscador/{palabra?}', [titularCont::class, 'buscador'])->name('titulares.buscador');
        Route::get('titulares/refrescar', [titularCont::class, 'refrescar'])->name('titulares.refrescar');
        Route::post('titulares/crear', [titularCont::class, 'crear'])->name('titulares.crear');
        Route::put('titulares/{id}/editar', [titularCont::class, 'editar'])->name('titulares.editar');
        Route::put('titulares/{id}/detalle', [titularCont::class, 'detalle'])->name('titulares.detalle');
        Route::get('/titulares-obtener/documentos/{IdTitular?}/{urlArchivo?}', [titularCont::class, 'UrlDocumentoTitular'])->name('obtener.documentosTitularesAWS');//obtener docs titular AWS
        Route::post('titulares/{id}/aprobar', [titularCont::class, 'aprobar'])->name('titulares.aprobar');
        Route::post('titulares-rechazar', [titularCont::class, 'rechazar'])->name('titulares.rechazar');
        Route::post('titulares', [titularCont::class, 'guardar'])->name('titulares.guardar');
        Route::put('titulares/{id}', [titularCont::class, 'actualizar'])->name('titulares.actualizar');
        Route::delete('titulares/{id}/eliminar', [titularCont::class, 'eliminar'])->name('titulares.eliminar');
        Route::post('titulares/vincular/usuario', [titularCont::class, 'vincular'])->name('titulares.vincular');
        Route::post('titulares/guardar/vinculacion', [titularCont::class, 'guardarVincular'])->name('titulares.guardarVinculacion');
    });

    Route::get('tipo-titular', [tipotitularCont::class, 'index'])->name('tipo-titular');
    Route::get('tipo-titular/buscador/{palabra?}', [tipotitularCont::class, 'buscador'])->name('tipo-titular.buscador');
    Route::get('tipo-titular/refrescar', [tipotitularCont::class, 'refrescar'])->name('tipo-titular.refrescar');
    Route::post('tipo-titular/crear', [tipotitularCont::class, 'crear'])->name('tipo_titular.crear');
    Route::post('tipo_titular/guardar', [tipotitularCont::class, 'guardar'])->name('tipo_titular.guardar');
    Route::post('tipo-titular/eliminar-tipo', [tipotitularCont::class, 'EliminarTipotitular'])->name('tipo_titular.delete-tipo');

    Route::get('titular-estado', [titularestadoCont::class, 'index'])->name('titular-estado');
    Route::get('titular-estado/buscador', [titularestadoCont::class, 'buscador'])->name('titular-estado.buscador');
    Route::get('titular-estado/refrescar', [titularestadoCont::class, 'refrescar'])->name('titular-estado.refrescar');
    Route::post('titular-estado/crear', [titularestadoCont::class, 'crear'])->name('titular-estado.crear');
    Route::put('titular-estado/{id}/editar', [titularestadoCont::class, 'editar'])->name('titular-estado.editar');
    Route::post('titular-estado', [titularestadoCont::class, 'guardar'])->name('titular-estado.guardar');
    Route::put('titular-estado/{id}', [titularestadoCont::class, 'actualizar'])->name('titular-estado.actualizar');
    Route::delete('titular-estado/{id}/eliminar', [titularestadoCont::class, 'eliminar'])->name('titular-estado.eliminar');

    Route::get('tipo-titular-datos', [tipotitulardatosCont::class, 'index'])->name('tipo-titular-datos');
    Route::get('tipo-titular-datos/buscador', [tipotitulardatosCont::class, 'buscador'])->name('tipo-titular-datos.buscador');
    Route::get('tipo-titular-datos/refrescar', [tipotitulardatosCont::class, 'refrescar'])->name('tipo-titular-datos.refrescar');
    Route::post('tipo-titular-datos/crear', [tipotitulardatosCont::class, 'crear'])->name('tipo-titular-datos.crear');
    Route::put('tipo-titular-datos/{id}/editar', [tipotitulardatosCont::class, 'editar'])->name('tipo-titular-datos.editar');
    Route::post('tipo-titular-datos', [tipotitulardatosCont::class, 'guardar'])->name('tipo-titular-datos.guardar');
    Route::put('tipo-titular-datos/{id}', [tipotitulardatosCont::class, 'actualizar'])->name('tipo-titular-datos.actualizar');
    Route::delete('tipo-titular-datos/{id}/eliminar', [tipotitulardatosCont::class, 'eliminar'])->name('tipo-titular-datos.eliminar');

    Route::get('oficinas', [oficinaController::class, 'index'])->name('oficinas');
    Route::get('oficinas/buscador', [oficinaController::class, 'buscador'])->name('oficinas.buscador');
    Route::get('oficinas/refrescar', [oficinaController::class, 'refrescar'])->name('oficinas.refrescar');
    Route::post('oficinas/crear', [oficinaController::class, 'crear'])->name('oficinas.crear');
    Route::put('oficinas/{id}/editar', [oficinaController::class, 'editar'])->name('oficinas.editar');
    Route::post('oficinas', [oficinaController::class, 'guardar'])->name('oficinas.guardar');
    Route::put('oficinas/{id}', [oficinaController::class, 'actualizar'])->name('oficinas.actualizar');
    Route::delete('oficinas/{id}/eliminar', [oficinaController::class, 'eliminar'])->name('oficinas.eliminar');

    route::group(['middleware' => ['routeIn:plantillas']], function () {
        Route::get('plantillas_correo', [plantillasCont::class, 'index'])->name('plantillas');
        Route::get('plantillas_correo/buscador/{palabra?}', [plantillasCont::class, 'buscador'])->name('plantillas.buscador');
        Route::post('plantillas_correo/modal', [plantillasCont::class, 'crear'])->name('plantillas.modal');
        Route::post('plantillas_correo/guardar', [plantillasCont::class, 'guardar'])->name('plantillas.guardar');
    });

    route::group(['middleware' => ['routeIn:grupo_evaluador']], function () {
        Route::get('grupo_evaluador', [grupoEvaluadorCont::class, 'index'])->name('grupo_evaluador');
        Route::get('grupo_evaluador/buscador/{palabra?}', [grupoEvaluadorCont::class, 'buscador'])->name('grupo_evaluador.buscador');
        Route::get('grupo_evaluador/refrescar', [grupoEvaluadorCont::class, 'refrescar'])->name('grupo_evaluador.refrescar');
        Route::post('grupo_evaluador/crear', [grupoEvaluadorCont::class, 'ShowModal'])->name('grupo_evaluador.crear');
        Route::post('grupo_evaluador/guardar', [grupoEvaluadorCont::class, 'guardar'])->name('grupo.guardar');
        Route::put('grupo_evaluador/{id}', [grupoEvaluadorCont::class, 'actualizar'])->name('grupo_evaluador.actualizar');
        Route::post('grupo_evaluador/eliminar-grupo', [grupoEvaluadorCont::class, 'EliminarGrupo'])->name('grupo_evaluador.delete-grupo');
    });

    Route::get('tipo_asignacion', [tipoAsignacionCont::class, 'index'])->name('tipo_asignacion');
    Route::get('tipo_asignacion/buscador', [tipoAsignacionCont::class, 'buscador'])->name('tipo_asignacion.buscador');
    Route::get('tipo_asignacion/refrescar', [tipoAsignacionCont::class, 'refrescar'])->name('tipo_asignacion.refrescar');
    Route::post('tipo_asignacion/crear', [tipoAsignacionCont::class, 'crear'])->name('tipo_asignacion.crear');
    Route::put('tipo_asignacion/{id}/editar', [tipoAsignacionCont::class, 'editar'])->name('tipo_asignacion.editar');
    Route::post('tipo_asignacion', [tipoAsignacionCont::class, 'guardar'])->name('tipo_asignacion.guardar');
    Route::put('tipo_asignacion/{id}', [tipoAsignacionCont::class, 'actualizar'])->name('tipo_asignacion.actualizar');
    Route::delete('tipo_asignacion/{id}/eliminar', [tipoAsignacionCont::class, 'eliminar'])->name('tipo_asignacion.eliminar');

    route::group(['middleware' => ['routeIn:tecnicos']], function () {
        Route::get('tecnicos', [tecnicoCont::class, 'index'])->name('tecnicos');
        Route::get('tecnicos/buscador/{palabra?}', [tecnicoCont::class, 'buscador'])->name('tecnicos.buscador');
        Route::get('tecnicos/refrescar', [tecnicoCont::class, 'refrescar'])->name('tecnicos.refrescar');
        Route::post('tecnicos/crear', [tecnicoCont::class, 'crear'])->name('tecnicos.crear');
        Route::post('tecnicos/guardar', [tecnicoCont::class, 'guardar'])->name('tecnico.guardar');
        Route::put('tecnicos/{id}/editar', [tecnicoCont::class, 'editar'])->name('tecnicos.editar');
        Route::post('tecnicos', [tecnicoCont::class, 'guardar'])->name('tecnicos.guardar');
        Route::put('tecnicos/{id}', [tecnicoCont::class, 'actualizar'])->name('tecnicos.actualizar');
        Route::post('tecnicos/eliminar-grupo', [tecnicoCont::class, 'EliminarTecnico'])->name('tecnicos.delete-tecnico');
    });

    Route::get('modulos', [modulosCont::class, 'index'])->name('modulos');
    Route::get('modulos/buscador', [modulosCont::class, 'buscador'])->name('modulos.buscador');
    Route::get('modulos/refrescar', [modulosCont::class, 'refrescar'])->name('modulos.refrescar');
    Route::post('modulos/crear', [modulosCont::class, 'crear'])->name('modulos.crear');
    Route::put('modulos/{id}/editar', [modulosCont::class, 'editar'])->name('modulos.editar');
    Route::post('modulos', [modulosCont::class, 'guardar'])->name('modulos.guardar');
    Route::put('modulos/{id}', [modulosCont::class, 'actualizar'])->name('modulos.actualizar');
    Route::delete('modulos/{id}/eliminar', [modulosCont::class, 'eliminar'])->name('modulos.eliminar');

    Route::get('recursos', [recursosCont::class, 'index'])->name('recursos');
    Route::get('recursos/buscador', [recursosCont::class, 'buscador'])->name('recursos.buscador');
    Route::get('recursos/refrescar', [recursosCont::class, 'refrescar'])->name('recursos.refrescar');
    Route::post('recursos/crear', [recursosCont::class, 'crear'])->name('recursos.crear');
    Route::put('recursos/{id}/editar', [recursosCont::class, 'editar'])->name('recursos.editar');
    Route::post('recursos', [recursosCont::class, 'guardar'])->name('recursos.guardar');
    Route::put('recursos/{id}', [recursosCont::class, 'actualizar'])->name('recursos.actualizar');
    Route::delete('recursos/{id}/eliminar', [recursosCont::class, 'eliminar'])->name('recursos.eliminar');

    route::group(['middleware' => ['routeIn:seccion_formulario']], function () {
        Route::get('seccion_formulario', [seccionFormularioCont::class, 'index'])->name('seccion_formulario');
        Route::get('seccion_formulario/buscador/{palabra?}', [seccionFormularioCont::class, 'buscador'])->name('seccion_formulario.buscador');
        Route::get('seccion_formulario/refrescar', [seccionFormularioCont::class, 'refrescar'])->name('seccion_formulario.refrescar');
        Route::post('seccion_formulario/modal', [seccionFormularioCont::class, 'ShowModal'])->name('seccion_formulario.modal');
        Route::put('seccion_formulario/{id}/editar', [seccionFormularioCont::class, 'editar'])->name('seccion_formulario.editar');
        Route::post('seccion_formulario/guardar', [seccionFormularioCont::class, 'guardar'])->name('seccion_formulario.guardar');
        Route::put('seccion_formulario/{id}', [seccionFormularioCont::class, 'actualizar'])->name('seccion_formulario.actualizar');
        Route::post('seccion_formulario-eliminar', [seccionFormularioCont::class, 'eliminar'])->name('seccion_formulario.eliminar');
    });

    route::group(['middleware' => ['routeIn:proyectos']], function () {

            Route::post('proyectos/pendientes-asignacion', [proyectoCont::class, 'filtrarPendientesAsignacion'])->name('cambiar-pendiente-asignacion');
            Route::post('proyectos/no-asignados', [proyectoCont::class, 'NoAsignados'])->name('cambiar-noasignados');
            
            Route::prefix('evaluacion')->group(function () {
            Route::get('proyectos/detalle-tab-resolucion/{id}', [EvaluacionController::class, 'tabResolucion'])->name('proyectos.detalle-tab-resolucion');
            Route::post('modal-editar', [EvaluacionController::class, 'ShowModalEdit'])->name('modal-edit-resolucion');
            Route::post('modal-agregar-documento-evaluacion', [EvaluacionController::class, 'ModalDocumento'])->name('evaluacion-nuevo-doc');
            Route::post('proyectos/detalle-tab-resolucion/modal-resolucion', [EvaluacionController::class, 'addNumeroResolucion'])->name('proyecto-detalle-tab-resolucion-modal-resolucion');
            Route::post('proyectos/detalle-tab-resolucion/actualizarEncabezado', [EvaluacionController::class, 'actualizar'])->name('resolucion-actualizar');
            Route::get('info/evaluacion/{idEval?}',[EvaluacionController::class, 'getEvaluacion'])->name('info.evaluacion');
            Route::post('info/evaluacion/save',[EvaluacionController::class, 'saveEvaluacion'])->name('info-evaluacion.save');
            Route::post('info/evaluacion/active',[EvaluacionController::class, 'setEvaluacionActiva'])->name('info-evaluacion.save-active');
            });

        Route::get('proyectos', [proyectoCont::class, 'index'])->name('proyectos');
        Route::get('proyectos/detalle/categorizacion/{IdProyecto}', [proyectoCont::class, 'detallecate'])->name('proyectos.detalle.cate');
        Route::get('proyectos-buscador/{estado?}/{actividad?}/{fecha?}/{categoria?}/{palabra?}', [proyectoCont::class, 'buscador'])->name('proyectos.buscador');
        Route::get('proyectos/refrescar', [proyectoCont::class, 'refrescar'])->name('proyectos.refrescar');
        Route::post('proyectos/crear', [proyectoCont::class, 'crear'])->name('proyectos.crear');
        Route::put('proyectos/{id}/editar', [proyectoCont::class, 'editar'])->name('proyectos.editar');
        Route::post('proyectos', [proyectoCont::class, 'guardar'])->name('proyectos.guardar');
        Route::put('proyectos/{id}', [proyectoCont::class, 'actualizar'])->name('proyectos.actualizar');
        Route::delete('proyectos/{id}/eliminar', [proyectoCont::class, 'eliminar'])->name('proyectos.eliminar');
        Route::get('proyectos/detalle/{id}', [proyectoCont::class, 'detalle'])->name('proyectos.detalle');
        Route::get('proyectos/cambiarPrioridad/{idProyecto}/{prioridad}', [proyectoCont::class, 'prioridadProyecto'])->name('prioridad-proyecto');









        Route::get('proyectos/detalle-tab-observaciones/{id}', [observacionController::class, 'tabObservaciones'])->name('proyectos.detalle-tab-observaciones');
        Route::get('proyectos/detalles-de-observaciones/{Info}', [observacionController::class, 'GetDetalle'])->name('get-observaciones-detalle');
        Route::post('proyectos/detalle-tab-observaciones/Editar', [observacionController::class, 'ShowModal'])->name('proyectos.detalle-tab-observaciones-modal');
        Route::post('proyectos/modificar-observacion', [observacionController::class, 'ModificarObservacion'])->name('proyectos.observacion-modificar');
        Route::post('proyectos/agrgar-nuevo-detalle-de-observacion', [observacionController::class, 'DetalleObse'])->name('save-detalle-obse');

        Route::get('proyectos/observacion/configurar/{obseId?}', [observacionController::class, 'loadModalConfigObse'])->name('proyecto-observacion.configurar');
        Route::post('proyectos/observacion/configurar/save', [observacionController::class, 'saveConfigObse'])->name('proyectos-observacion-saveConfig');

        Route::get('proyectos/detalle-tab-fianza/{id}', [SolicitudFianzaController::class, 'tabFianza'])->name('proyectos.detalle-tab-fianza');
        Route::post('proyectos/fianza-modal', [SolicitudFianzaController::class, 'GetModalFianza'])->name('proyectos.fianza-modal-edit');
        Route::post('solicitud-fianza/actualizar', [SolicitudFianzaController::class, 'actualizar'])->name('solicitud-fianza.actualizar');


        Route::get('proyectos/solf/configurar/{solfId?}', [SolicitudFianzaController::class, 'loadModalSolf'])->name('proyecto-solf.configurar');
        Route::post('proyectos/solf/save/configuracion', [SolicitudFianzaController::class, 'saveConfigSolf'])->name('proyecto-solf.save-configurar');


        Route::get('proyectos/detalle-tab-evaluacion-ambiental/{id}', [proyectoCont::class, 'tabEvaluacionAmbiental'])->name('proyectos.detalle-tab-evaluacion-ambiental');
        Route::get('proyectos/detalle-tab-consulta-publica/{id}', [ConsultaPublicaController::class, 'tabConsultaPublica'])->name('proyectos.detalle-tab-consulta-publica');
        Route::get('modal-consulta-publica/{id}', [ConsultaPublicaController::class, 'ModalConsulta'])->name('modal-consulta-publica');

        Route::get('proyectos/detalle-tab-modificacion/{id}', [proyectoCont::class, 'tabModificacion'])->name('proyectos.detalle-tab-modificacion');
        Route::post('proyectos/detalle-eliminar-tecnico', [proyectoCont::class, 'EliminarTecnico'])->name('proyectos.detalle-delete-tecn');
        Route::get('proyectos/detalle-tab-modificacion/{id}', [proyectoCont::class, 'tabModificacion'])->name('proyectos.detalle-tab-modificacion');
        Route::get('proyectos/detalle-tab-auditoria/{id}', [proyectoCont::class, 'tabAuditoria'])->name('proyectos.detalle-tab-auditoria');
        Route::get('proyectos/detalle-tab-documentos/{id}/{evaluacion?}', [proyectoCont::class, 'tabDocumentos'])->name('proyectos.detalle-tab-documentos');
        Route::get('proyectos/detalle-tab-helpdesk/{id}', [proyectoCont::class, 'tabHelpDesk'])->name('proyectos.detalle-tab-helpdesk');
        Route::get('proyectos/ubicacion', [proyectoCont::class, 'ModalUbicacion'])->name('modal-ubicacion');

        Route::post('proyectos/detalle-tab-modificacion/cambio-nombre-proyecto', [proyectoCont::class, 'cambiarNombreProyecto'])->name('cambiar-nombre-proyecto');
        Route::post('informacion-del-proyecto', [proyectoCont::class, 'GetPdfView'])->name('ver-datos-pdf');

        Route::post('proyectos/get-busqueda-prestadores', [PrestadorController::class, 'BuscarEnProyecto'])->name('buscar-proyecto-prestador');
        Route::post('proyectos/cambiar-prestadores', [PrestadorController::class, 'CambiarPrestador'])->name('cambiar-prestador');

       // Route::post('proyectos/mostrar-preanalisis', [proyectoCont::class, 'PreAnalisis'])->name('cambiar-preanalisis');
       // Route::post('proyectos/no-asignados', [proyectoCont::class, 'NoAsignados'])->name('cambiar-noasignados');
       // Route::post('proyectos/vuc', [proyectoCont::class, 'filtrarVuc'])->name('cambiar-vuc');
        Route::get('proyectos/generar-kml', [proyectoCont::class, 'GenerarKml'])->name('generar-kml');
        Route::get('proyectos/descargar-kml', [proyectoCont::class, 'DescargarKml'])->name('descargar-kml');
        Route::post('proyectos/detalle-eliminar-actividad', [proyectoCont::class, 'EliminarActividad'])->name('proyectos.detalle-delete-actividad');
        Route::post('proyectos/guardar', [histoActividadController::class, 'GuardarActividad'])->name('proyectos.guardar-actividad');
        Route::post('eliminar-historial', [histoActividadController::class, 'EliminarHistorial'])->name('eliminar-historial');
        Route::post('proyectos/guardar-comentarios', [proyectoCont::class, 'guardarActividad'])->name('proyectos.guardar-comentario');
        Route::get('proyectos/actividad-por-proyecto/{id?}', [proyectoCont::class, 'actividadesProyecto'])->name('actividad-por-proyecto');
        Route::post('proyectos-actividad/crearActividad/{id?}', [proyectoCont::class, 'crearActividad'])->name('proyecto-actividad.crearactividad');
        Route::post('cambiar-evaluacion', [proyectoCont::class, 'CambiarEvaluacion'])->name('cambiar-evaluacion');
        Route::get('proyectos-operaciones/crearOperacion/{tipo}', [proyectoCont::class, 'crearOperacion'])->name('proyecto-operaciones');
        Route::get('proyectos-operaciones/obtener-vuc', [proyectoCont::class, 'obtenerProyectosVuc'])->name('obtener-vuc');

    });

    Route::prefix('documentos')->group(function () {
        Route::post('proyectos/detalle-tab-docs/guardar-entrada', [DocumentoController::class, 'GuardarDocsEntrada'])->name('tabDocs-saveEntrada');
        Route::post('proyectos/detalle-tab-docs/guardar-salida', [DocumentoController::class, 'GuardarDocsSalida'])->name('tabDocs-saveSalida');
        Route::post('proyectos/detalle-tab-auditoria/guardar', [DocumentoController::class, 'GuardarDocsAuditoria'])->name('tabAuditoria-guardar');
        Route::post('proyectos/detalle-tab-docs/modificar-item', [DocumentoController::class, 'EditarDocumento'])->name('tabDocs-modificar');
        Route::post('proyectos/detalle-tab-docs/modal', [DocumentoController::class, 'ShowModal'])->name('tabDocs-modal');
        Route::post('proyectos/detalle-tab-docs/modal-evaluacion', [DocumentoController::class, 'ModalEvaluacion'])->name('tabEval-modal');
        Route::post('proyectos/detalle-tab-auditoria/modal', [DocumentoController::class, 'ShowModalAuditoria'])->name('tabAuditoria-modal');
        Route::post('proyectos/detalle-eliminar-documento', [DocumentoController::class, 'EliminarDocumento'])->name('proyectos.detalle-delete-documento');
        Route::post('documento/guardar', [DocumentoController::class, 'guardar'])->name('documento.guardar');
        Route::get('ver-documento/{evaluacion}/{migrado}/{url}/{tipo}/{urlFull?}', [DocumentoController::class, 'TrackingDocumento'])->name('ver-documento');

        Route::get('proyectos/documento/configurar/{docuId?}', [DocumentoController::class, 'loadModalConfigDocu'])->name('proyecto-documento.configurar');
        Route::post('proyectos/documento/save/configuracion', [DocumentoController::class, 'saveConfigDocu'])->name('proyecto-documento.save-configurar');
        
        Route::get('documentos/historial-visualizacion/{idDocumento?}', [DocumentoController::class, 'verHistorialVisualizacion'])
        ->name('documentos.historial-visualizacion');


    });

    Route::get('proyectos/detalle-tab-resolucion/tipo-respuesta/{id}', [TipoRespuestaController::class, 'getLstRespuestas'])->name('proyectos.detalle-tab-resolucion-tipo-respuesta');

    Route::post('proyectos/detalle-tab-help-desk/guardar', [ProyectoHelpDeskController::class, 'guardar'])->name('proyecto-help-desk.guardar');
    Route::post('proyectos/detalle-tab-help-desk/modal', [ProyectoHelpDeskController::class, 'ShowModal'])->name('tabHelpDesk-modal');

    Route::get('proyecto/Detalle/Accion/{IdProyecto}/{Accion?}]', [histoActividadController::class, 'GetAccion'])->name('detalle-proyecto-accion');
    Route::get('proyecto/delete-modificacion-evaluacion/{Item}]', [histoActividadController::class, 'DeleteModificacion'])->name('modificacion-evaluacion-delete');
    Route::post('proyecto/add-modificacion]', [histoActividadController::class, 'AddModificacion'])->name('modificacion-evaluacion-item');
    Route::post('historial/Actividad/Guardar', [histoActividadController::class, 'SaveActionProyect'])->name('guardar-proyecto-accion');

    Route::get('cita/calendario', [CitaController::class, 'index'])->name('cita-vista');
    Route::get('cita/eventos', [CitaController::class, 'GetEventos'])->name('calendar-getEventos');
    Route::post('cita/modal', [CitaController::class, 'ShowModal'])->name('cita-modal');
    Route::post('cita/cambio-horario', [CitaController::class, 'NuevoHorario'])->name('cita-nuevo-horario');
    Route::post('cita/agregar', [CitaController::class, 'AgregarCita'])->name('cita-agregar');
    Route::post('cita/editar', [CitaController::class, 'EditarCita'])->name('cita-editar');
    Route::post('cita/eliminar', [CitaController::class, 'EliminarCita'])->name('cita-eliminar');

    route::group(['middleware' => ['routeIn:sea_access']], function () {
        Route::get('sea_access', [seaAccessCont::class, 'index'])->name('sea_access');
        Route::get('sea_access/buscador', [seaAccessCont::class, 'buscador'])->name('sea_access.buscador');
        Route::get('sea_access/refrescar', [seaAccessCont::class, 'refrescar'])->name('sea_access.refrescar');
        Route::post('sea_access/crear', [seaAccessCont::class, 'crear'])->name('sea_access.crear');
        Route::put('sea_access/{id}/editar', [seaAccessCont::class, 'editar'])->name('sea_access.editar');
        Route::post('sea_access', [seaAccessCont::class, 'guardar'])->name('sea_access.guardar');
        Route::put('sea_access/{id}', [seaAccessCont::class, 'actualizar'])->name('sea_access.actualizar');
        Route::delete('sea_access/{id}/eliminar', [seaAccessCont::class, 'eliminar'])->name('sea_access.eliminar');
    });

    route::group(['middleware' => ['routeIn:sector']], function () {
        Route::get('sector', [sectorCont::class, 'index'])->name('sector');
        Route::get('sector/refrescar', [sectorCont::class, 'refrescar'])->name('sector.refrescar');
        Route::put('sector/{id}', [sectorCont::class, 'actualizar'])->name('sector.actualizar');

        Route::get('sector/buscador/{palabra?}', [sectorCont::class, 'buscador'])->name('sector.buscador');
        Route::post('sector/editar', [sectorCont::class, 'ShowEditModal'])->name('sector.editar');
        Route::post('sector/editarp', [sectorCont::class, 'ShowEditModalp'])->name('sector.editarp');
        Route::post('sector/guardar', [sectorCont::class, 'EditSector'])->name('sector.guardar');
        Route::post('sector/guardarp', [sectorCont::class, 'EditSectorp'])->name('sector.guardarp');
        Route::delete('sector/{id}/eliminar', [sectorCont::class, 'eliminar'])->name('sector.eliminar');
    });

    route::group(['middleware' => ['routeIn:preguntas.index']], function () {
        Route::get('preguntas', [PreguntasController::class, 'index'])->name('preguntas.index');
        Route::get('preguntas/hijos/{id}', [PreguntasController::class, 'show'])->name('preguntas.show');
        Route::get('preguntas/detalle/{id}', [PreguntasController::class, 'detalle'])->name('preguntas.detalle');
        Route::get('preguntas/detalle/configuracion/{id}', [PreguntasController::class, 'configuracion'])->name('preguntas.configuracion');
        Route::post('preguntas/detalle/configuracion/editar/{id}', [PreguntasController::class, 'editar'])->name('preguntas.editar');
        Route::post('preguntas/actualizar', [PreguntasController::class, 'actualizar'])->name('preguntas.actualizar');
        Route::post('preguntas/preguntas_hijas/{id}', [PreguntasController::class, 'preguntas_hijas'])->name('preguntas.preguntas_hijas');
        Route::get('preguntas/vista-previa/{id}', [PreguntasController::class, 'vista_previa'])->name('preguntas.vista-previa');
        Route::get('preguntas/eliminar/{id}', [PreguntasController::class, 'eliminar'])->name('preguntas.eliminar');
        Route::post('preguntas/eliminar-confirmacion', [PreguntasController::class, 'eliminar_confirmacion'])->name('preguntas.eliminar-confirmacion');
        Route::post('preguntas/preguntas-sector', [PreguntasController::class, 'preguntas_sector'])->name('preguntas-sector');
    });

    Route::get('preguntas-categorizacion/crear/{id?}', [PreguntasCategorizacionController::class, 'crear'])->name('preguntas-categorizacion.crear');
    Route::post('preguntas-categorizacion/guardar', [PreguntasCategorizacionController::class, 'guardar'])->name('preguntas-categorizacion.guardar');
    Route::get('preguntas-categorizacion/editar/{id?}', [PreguntasCategorizacionController::class, 'editar'])->name('preguntas-categorizacion.editar');
    Route::post('preguntas-categorizacion/actualizar', [PreguntasCategorizacionController::class, 'actualizar'])->name('preguntas-categorizacion.actualizar');

    Route::get('preguntas-opcion/crear/{id?}', [PreguntasOpcionController::class, 'crear'])->name('preguntas-opcion.crear');
    Route::post('preguntas-opcion/guardar', [PreguntasOpcionController::class, 'guardar'])->name('preguntas-opcion.guardar');
    Route::get('preguntas-opcion/editar/{id?}', [PreguntasOpcionController::class, 'editar'])->name('preguntas-opcion.editar');
    Route::post('preguntas-opcion/actualizar', [PreguntasOpcionController::class, 'actualizar'])->name('preguntas-opcion.actualizar');

    route::group(['middleware' => ['routeIn:aviso_noti.index']], function () {
        Route::get('aviso-notificacion', [avisoNotiController::class, 'index'])->name('aviso_noti.index');
        Route::get('buscar-aviso-notificacion/{Pagina?}/{Busqueda?}', [avisoNotiController::class, 'buscador'])->name('aviso_noti.buscar');
        Route::get('aviso-modal/{IdProyecto}/{Accion}/{Usuario}/{NItem?}', [avisoNotiController::class, 'ShowModal'])->name('aviso_noti.modal');
        Route::get('aviso-modal-titular/{IdProyecto}/{IdCate}/{IdActividad}/{Accion}/{NItem}/{TipoDoc}/{Usuario}/{IdDoc}', [avisoNotiController::class, 'ModalDocsTitular'])->name('aviso_noti.modalTitular');
        Route::get('ventanilla-virtual', [avisoNotiController::class, 'ViewVentanillaVirtual'])->name('aviso_noti.ViewVentanillaVirtual');
        Route::post('info-documento', [avisoNotiController::class, 'GuardarProceso'])->name('aviso_noti.GuardarInfo');
    });

    Route::get('ventanilla-aviso', [VentanillaController::class, 'index'])->name('aviso_ventani.index');
    Route::get('buscar-en-ventanilla/{palabra?}', [VentanillaController::class, 'Buscar'])->name('buscar-ventanilla');

    Route::post('cambiar-proyecto', [avisoNotiController::class, 'CambiarProyecto'])->name('cambiar-proyecto');

    Route::post('info-documento-titular', [avisoNotiController::class, 'GuardarDocsTitular'])->name('aviso_noti.GuardarInfoTitular');
    Route::get('aviso-modal-titular/procesos-por-tipo/{Id?}/{IdActi?}', [avisoNotiController::class, 'ProcesosporTipo'])->name('procesos-por-tipo');

    Route::post('tecnico-proyecto/crear/{id?}', [TecnicoProyectoController::class, 'crear'])->name('tecnico-proyecto.crear');
    Route::post('tecnico-proyecto/actualizar', [TecnicoProyectoController::class, 'guardar'])->name('tecnico-proyecto.guardar');
    Route::get('tecnico-proyecto/tecnicos-por-grupo/{id?}', [TecnicoProyectoController::class, 'tecnicosGrupo'])->name('tecnicos-por-grupo');

    Route::post('consulta-publica/actualizar/{id}', [ConsultaPublicaController::class, 'actualizar'])->name('consulta-publica.actualizar');
    Route::post('moda-editar', [ConsultaPublicaController::class, 'ModaEdit'])->name('consulta-publica.modal');

    Route::get('proyectos/cpub/configurar/{cpubId?}', [ConsultaPublicaController::class, 'loadModalCpub'])->name('proyecto-cpub.configurar');
    Route::post('proyectos/documento/save/configuracion', [ConsultaPublicaController::class, 'saveConfigCpub'])->name('proyecto-cpub.save-configurar');




    Route::get('/videos-ayuda', function () {
        return view('main.videos_ayuda.index');
    })->name('VideosAyuda.index');

    //Reportes
    Route::post('reporte-proyectos/proyectos', [ReporteProyecto::class, 'proyectos'])->name('reporte-proyectos.proyectos');
    Route::post('reporte-titulares/titulares', [ReporteTitular::class, 'titulares'])->name('reporte-titulares.titulares');
    Route::post('reporte-tecnico/tecnicos', [ReporteTecnicos::class, 'tecnicos'])->name('reporte-tecnicos.tecnicos');
    Route::post('reporte-prestadores/prestadores', [ReportePrestadoresServicios::class, 'prestadores'])->name('reporte-prestadores.prestadores');
    Route::get('reporte-ejecutivo/ejecutivo', [ReporteEjecutivoProyecto::class, 'ejecutivo'])->name('reporte-ejecutivo.ejecutivo');

    Route::get('materiales-peligrosos', function () {
        return view('main.materiales_peligrosos');
    })->name('materiales-peligrosos');

    Route::get('modalproyecto', [ReporteProyecto::class, 'modal'])->name('modalfiltrosp');
    Route::get('modaltitular', [ReporteTitular::class, 'modal'])->name('modalfiltrost');
    Route::get('modalprestadores', [ReportePrestadoresServicios::class, 'modal'])->name('modalfiltrospres');
    Route::get('modaltecnicos', [ReporteTecnicos::class, 'modal'])->name('modalfiltrostec');
    Route::get('modalejecutivo', [ReporteEjecutivoProyecto::class, 'modal'])->name('modalfiltroseje');

    Route::post('inicio/modal', [inicioCont::class, 'verModal'])->name('inicio.modal');
    Route::post('inicio/modaln', [inicioCont::class, 'verModaln'])->name('inicio.modaln');
    Route::post('inicio/modalc', [inicioCont::class, 'verModalc'])->name('inicio.modalc');
    Route::get('ver-notificacion-mail/{info}', [inicioCont::class, 'VerNotificacion'])->name('ver-notificacion-mail');

    route::group(['middleware' => ['routeIn:menus']], function () {
        Route::get('menus', [MenuCont::class, 'index'])->name('menus');
        Route::get('menus/buscador/{palabra?}', [MenuCont::class, 'buscador'])->name('menus.buscador');
        Route::get('menus/refrescar', [MenuCont::class, 'refrescar'])->name('menus.refrescar');
        Route::post('menus/modal', [MenuCont::class, 'verModal'])->name('menus.modal');
        Route::put('menus/{id}/editar', [MenuCont::class, 'editar'])->name('menus.editar');
        Route::post('menus/guardar', [MenuCont::class, 'guardar'])->name('menus.guardar');
        Route::put('menus/{id}', [MenuCont::class, 'actualizar'])->name('menus.actualizar');
        Route::post('menus-eliminar', [MenuCont::class, 'eliminar'])->name('menus.eliminar');
    });

    route::group(['middleware' => ['routeIn:bolsonTrabajo']], function () {
        Route::get('BolsonTrabajo', [proyectoCont::class, 'GetBolsonGrupo'])->name('bolsonTrabajo');
    });

    route::group(['middleware' => ['routeIn:prestadores']], function () {
        Route::get('prestadores-servicios', [PrestadorController::class, 'GetList'])->name('prestadores');
        Route::get('prestadores-buscar/{palabra?}', [PrestadorController::class, 'Buscar'])->name('prestadores.buscador');
        Route::post('prestadores-formulario', [PrestadorController::class, 'GetForm'])->name('prestadores.form');
        Route::post('prestadores-guardar', [PrestadorController::class, 'SaveData'])->name('prestadores.guardar');
    });

    Route::post('prestadores-proyecto', [PrestadorController::class, 'SaveDataPrestador'])->name('prestadores-proyectos.guardar');
    Route::post('prestadores-proyecto/crear/{id?}', [PrestadorController::class, 'AbrirModal'])->name('prestadores-proyecto.crear');
    Route::post('prestadores-calificacion/calificacion', [PrestadorController::class, 'GetModalCalificaciones'])->name('prestador-calificacion.modal');
    Route::post('proyectos/detalle-eliminar-prestador', [PrestadorController::class, 'EliminarPrestador'])->name('proyectos.detalle-delete-prestador');

    Route::post('prestadores-calificacion', [PrestadorController::class, 'CalificarPrestadores'])->name('prestadores-calificacion.guardar');

    route::group(['middleware' => ['routeIn:cargatrabajo']], function () {
        Route::get('cargatrabajo', [CargaTrabajoController::class, 'index'])->name('cargatrabajo');
        Route::get('cargatrabajo/descargar-excel/{palabra?}', [CargaTrabajoController::class, 'ExportarExcel'])->name('cargatrabajo.excel');
        Route::get('cargatrabajo/descargar-word/{palabra?}', [CargaTrabajoController::class, 'ExportarWord'])->name('cargatrabajo.word');
        Route::get('cargatrabajo-buscar/{palabra?}', [CargaTrabajoController::class, 'Buscar'])->name('cargatrabajo.buscar');
        Route::get('cargatrabajo-modal/{Info?}', [CargaTrabajoController::class, 'Modal'])->name('cargatrabajo.modal');
        Route::post('save-info/{palabra?}', [CargaTrabajoController::class, 'EditData'])->name('cargatrabajo.save');
    });

    Route::get('proyectos-para-actualizar', [ProyectosActualizarController::class, 'index'])->name('proyectosactualizar');
    Route::get('buscar-proyectos-para-actualizar/{palabra?}', [ProyectosActualizarController::class, 'Buscar'])->name('proyectosactualizar.buscar');
    Route::get('editar-proyectos-para-actualizar/{Info?}', [ProyectosActualizarController::class, 'ModalEditar'])->name('proyectosactualizar.modal-editar');
    Route::post('editar-proyectos-para-actualizar-guardar', [ProyectosActualizarController::class, 'EditInfo'])->name('proyectosactualizar.guardar');

});
