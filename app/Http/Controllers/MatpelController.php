<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\SitioAlmacenamientoMatpel;
use App\Models\TramiteCompuestoMercurio;
use App\Models\TramiteMatpel;
use App\Models\TramiteMaterialesMatpel;
use App\Models\TramiteVehiculosMatpel;
use App\Models\TramiteConductoresMatpel;
use App\Models\TramiteFacturaMatpel;
use App\Models\CiexToken;
use App\Services\CiexTokenService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use SebastianBergmann\Environment\Console;
use Carbon\Carbon;

class MatpelController extends Controller
{
    //
    public function indexVentanillaTramitesMatpel() {

        $proyectos = $this->getTramitesVerificar();
        return view('main.matpel.ventanilla_tramites_index', compact('proyectos'));

    }

    public function getTramitesVerificar($palabra = "") {

        $info = DB::table('tramite_matpel')
            ->where('APROBADO', 0)
            ->orderBy('ID_TRAMITE', 'desc');


        if ($palabra) {
            $info->where(function ($query) use ($palabra) {
                $query->where('NOMBRE_TITULAR', 'like', "%$palabra%")
                    ->orWhere('ID_TRAMITE', 'like', "%$palabra%")
                    ->orWhere('NUMERO_CONTROL_INTERNO', 'like', "%$palabra%");
            });
        }

        return $info
            ->paginate(25)
            ->withPath(route('buscar-ventanilla-tramites-matpel', [$palabra]));
    }

    public function buscarTramiteMatpel($palabra = "") {

        $proyectos = $this->getTramitesVerificar($palabra);

        return view('main.matpel.viewListTramitesMatpel', compact('proyectos'));


    }

    public function viewTramiteIndex($idTramite = 0) {

        $dataTramite = TramiteMatpel::where('ID_TRAMITE', $idTramite)->first();
        $dataMateriales = TramiteMaterialesMatpel::where('ID_TRAMITE', $idTramite)->get();
        $dataVehiculo = TramiteVehiculosMatpel::where('COD_TRAMITE', $idTramite)->get();
        $dataConductores = TramiteConductoresMatpel::where('COD_TRAMITE', $idTramite)->get();
        $dataSitioAlmacen = SitioAlmacenamientoMatpel::where('ID_TRAMITE', $idTramite)->get();
        $dataFactura = TramiteFacturaMatpel::where('ID_TRAMITE', $idTramite)->get();
        $dataMercurio = TramiteCompuestoMercurio::where('ID_TRAMITE', $idTramite)->get();
        $dataProyecto = Proyecto::where('ID_TRAMITE_MATPEL', $idTramite)->first();

        /*print("DATOS DE TRAMITE:".$dataTramite."<br>");
        print("DATOS DE MATERIALES:".$dataMateriales."<br>");
        print("DATOS DE VEHICULO:".$dataVehiculo."<br>");
        print("DATOS DE CONDUCTORES:".$dataConductores."<br>");
        print("DATOS DE SITIO:".$dataSitioAlmacen."<br>");
        print("DATOS DE FACTURAS:".$dataFactura."<br>");
        print("DATOS DE COMPUESTO MERCURIO:".$dataMercurio."<br>");
        print("DATOS DE PROYECTO:".$dataProyecto."<br>");*/
        return view('main.matpel.indexDataMatpel', compact(
          'dataTramite',
          'dataMateriales',
          'dataVehiculo',
          'dataConductores',
          'dataSitioAlmacen',
          'dataFactura',
          'dataMercurio',
          'dataProyecto'
      ));
    }

    public function verPdf($id)
    {
        $factura = TramiteFacturaMatpel::where('ID_FACTURA', $id)->firstOrFail();

        $base64 = preg_replace('/\s+/', '', $factura->ADJUNTO_FACTURA);

        if (str_starts_with($base64, 'data:')) {
            $base64 = explode(',', $base64)[1];
        }

        $pdf = base64_decode($base64);

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="factura.pdf"');
    }

    public function verPdfSeguridad($id)
    {
        // 1. Buscamos el material por su ID
        $material = TramiteMaterialesMatpel::findOrFail($id);

        // 2. Obtenemos el contenido Base64
        $base64Data = $material->ADJUNTO_DATOS_SEGURIDAD;

        // 3. Decodificamos el contenido
        $pdfContent = base64_decode($base64Data);

        // 4. Retornamos la respuesta indicando que es un PDF para que el navegador lo renderice
        return response($pdfContent)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="hoja_seguridad.pdf"');
    }

    public function accionTramite(Request $request)
    {
        /* Accion de asignar NFA a tramite */
        $accion = $request->accion;
        $numeroSolicitud = $request->numeroSolicitud;
        $proyectoId = $request->proyectoId;
        $observacion = $request->observacion ?? "No"; // Recibimos la observación del técnico
        
        $mapeoEstados = [
            'aprobar' => ['codigo' => 1, 'texto' => 'Autorizado'],
            'observado' => ['codigo' => 2, 'texto' => 'Observado'],
            'rechazar' => ['codigo' => 3, 'texto' => 'Rechazado']
        ];

        $config = $mapeoEstados[$accion] ?? $mapeoEstados['observado'];
        $codigoEstado = $config['codigo'];
        $estadoTexto = $config['texto'];

        Log::info($accion);

        if ($accion === 'aprobar') {

            DB::beginTransaction();

            try {

                // 1️⃣ Obtener trámite
                $tramite = TramiteMatpel::where('ID_TRAMITE', $numeroSolicitud)
                    ->lockForUpdate()
                    ->firstOrFail();

                $anio = Carbon::now()->year;
                $fechaActualizacion = Carbon::now();

                // 2️⃣ Determinar tipo entrada (CIEX o VUT)
                $tipoEntrada = "NFA-MATPEL"; // CIEX o VUT

                // 3️⃣ Obtener correlativo con LOCK
                $correlativo = DB::table('numero_correlativo')
                    ->where('NUMC_INICIAL', $tipoEntrada)
                    ->where('NUMC_ANIO', $anio)
                    ->lockForUpdate()
                    ->first();

                if (!$correlativo) {
                    throw new \Exception("No existe correlativo configurado para $tipoEntrada - $anio");
                }

                $nuevoNumero = $correlativo->NUMC_CORRELATIVO + 1;

                // 4️⃣ Actualizar PROYECTO
                DB::table('proyecto')
                    ->where('ID_TRAMITE_MATPEL', $tramite->ID_TRAMITE)
                    ->update([
                        'PROY_INICIALIDENTIFICADOR' => $correlativo->NUMC_INICIAL,
                        'PROY_IDENTIFICADOR' => $nuevoNumero,
                        'PROY_ANIOIDENTIFICADOR' => $anio,
                        'PROY_FACTIVIDAD' => $fechaActualizacion
                    ]);

                // 5️⃣ Actualizar correlativo
                DB::table('numero_correlativo')
                    ->where('NUMC_ID', $correlativo->NUMC_ID)
                    ->update([
                        'NUMC_CORRELATIVO' => $nuevoNumero
                    ]);

                // 5️⃣ Actualizar tramite a aprobado
                DB::table('tramite_matpel')
                    ->where('ID_TRAMITE', $tramite->ID_TRAMITE)
                    ->update([
                        'APROBADO' => 1
                    ]);

                DB::commit();

                /* ===== NUEVO: CONSUMIR CIEX TOKEN ===== */
                $token = $this->obtenerTokenCiex();

                if (!$token) {
                    Log::error('No se pudo obtener token CIEX para tramite', [
                        'tramite' => $tramite->ID_TRAMITE
                    ]);
                }
                /* ===================================== */

                return response()->json([
                    'success' => true,
                    'message' => 'Trámite aprobado correctamente'
                ]);

            } catch (\Exception $e) {

                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
        }
        else{
            try{
                $tramite = TramiteMatpel::where('ID_TRAMITE', $numeroSolicitud)
                    ->lockForUpdate()
                    ->firstOrFail();
                
                $proy = Proyecto::where('PROY_ID', $proyectoId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $fechaActualizacion = Carbon::now();

                // 5️⃣ Actualizar tramite a rechazado
                DB::table('tramite_matpel')
                    ->where('ID_TRAMITE', $tramite->ID_TRAMITE)
                    ->update([
                        'APROBADO' => 2
                    ]);

                DB::table('proyecto')
                    ->where('PROY_ID', $proy->PROY_ID)
                    ->update([
                        'ACTI_ID' => 43,
                        'ESTP_ID' => 9,
                        'PROY_FACTIVIDAD' => $fechaActualizacion
                    ]);

                DB::table('evaluacion')
                    ->where('PROY_ID', $proy->PROY_ID)
                    ->update([
                        'ACTI_ID' => 43,
                        'EVAL_FECHAACTIVIDAD' => $fechaActualizacion
                    ]);

                DB::commit();

                /* ===== NUEVO: CONSUMIR CIEX TOKEN ===== */
                $token = $this->obtenerTokenCiex();

                if (!$token) {
                    Log::error('No se pudo obtener token CIEX para tramite', [
                        'tramite' => $tramite->ID_TRAMITE
                    ]);
                }
                /* ===================================== */

                /* ===== NUEVO: CONSUMIR CIEX AUTORIZAR  ===== */
                $tokenData = $this->obtenerTokenCiex();

                if($tokenData && isset($tokenData['access_token'])) {
                    $this->enviarAutorizacionCiex($tokenData['access_token'], $numeroSolicitud, $estadoTexto, $codigoEstado, $observacion);
                } else {
                    Log::error("No se pudo proceder con CIEX: Error al obtener Token.");
                }

                /* ===================================== */

                return response()->json([
                    'success' => true,
                    'message' => 'Trámite $numeroSolicitud rechazado correctamente'
                ]);

            }
            catch (\Exception $e) {

                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
            
        }
        
    }

    public function obtenerTokenCiex()
    {
        try {

            $response = Http::asForm()
                ->withoutVerifying() // IMPORTANTE por self signed SSL
                ->timeout(60)
                ->post(config('services.ciex.token_url'), [
                    'client_id' => config('services.ciex.client_id'),
                    'client_secret' => config('services.ciex.client_secret'),
                    'grant_type' => 'password',
                    'username' => config('services.ciex.username'),
                    'password' => config('services.ciex.password'),
                ]);

            if (!$response->successful()) {
                Log::error('CIEX TOKEN ERROR', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return null;
            }

            $data = $response->json();
            Log::info('ANTES INSERT TOKEN');

            DB::table('ciex_tokens')->insert([
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'token_type' => $data['token_type'],
                'expires_in' => $data['expires_in'],
                'refresh_expires_in' => $data['refresh_expires_in'],
                'not_before_policy' => $data['not-before-policy'] ?? 0,
                'session_state' => $data['session_state'] ?? null,
                'scope' => $data['scope'] ?? null,
                'created_at' => now()
            ]);

            DB::commit();

            // Guardar en BD

            Log::info('DESPUES INSERT TOKEN');

            return $data;

        } catch (\Exception $e) {

            /*Log::error('CIEX TOKEN EXCEPTION', [
                'message' => $e->getMessage()
            ]);

            return null;*/
            dd($e->getMessage());
        }
    }

    public function enviarAutorizacionCiex($token, $numeroSolicitud, $estadoTexto, $codigoEstado, $observacion)
    {
        try {
            $response = Http::withToken($token)
                ->withoutVerifying() // Requerido por el puerto 9443/SSL Self-signed [cite: 346]
                ->post(config('services.ciex.autorizacion_url'), [
                    "numeroSolicitud" => $numeroSolicitud,
                    "numeroMandamientoPago" => null,
                    "monto" => null,
                    "codigoEstado" => $codigoEstado,
                    "estado" => $estadoTexto,
                    "observada" => $observacion,
                    "codigoDeBarra" => null,
                    "mandamiento" => null
                ]);

            if (!$response->successful()) {
                Log::error('CIEX AUTORIZACION ERROR', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error en petición de autorización CIEX: ' . $e->getMessage());
        }
    }


}
