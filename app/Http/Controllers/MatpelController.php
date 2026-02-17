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


    public function accionTramite(Request $request)
    {
        /* Accion de asignar NFA a tramite */
        $accion = $request->accion;
        $numeroSolicitud = $request->numeroSolicitud;
        $proyectoId = $request->proyectoId;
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

                return response()->json([
                    'success' => true,
                    'message' => 'Trámite rechazado correctamente'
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
        
        /* Accion de APIs CIEX */
        Log::info('REQUEST ACCION', $request->all());

        $request->validate([
            'accion' => 'required|in:aprobar,rechazar',
            'numeroSolicitud' => 'required|string'
        ]);

        Log::info('ANTES DE OBTENER TOKEN');

        // 1️⃣ Obtener token CIEX
        $tokenData = $this->obtenerTokenCIEX();

        Log::info('DESPUES DE OBTENER TOKEN', $token ?? []);

        if (!$tokenData) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo obtener token de CIEX'
            ], 500);
        }

        // 2️⃣ Autorizar solicitud
        $estado = $request->accion === 'aprobar' ? 1 : 2;

        $response = $this->autorizarSolicitudCIEX(
            $tokenData['access_token'],
            $request->numeroSolicitud,
            $estado
        );

        if (!$response) {
            return response()->json([
                'success' => false,
                'message' => 'Error al autorizar la solicitud en CIEX'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Solicitud procesada correctamente'
        ]);
    }

    private function obtenerTokenCIEX()
    {
        try {
            $response = Http::asForm()->post(
                'https://keycloakqa.ciexelsalvador.gob.sv:8443/realms/sfce-uat/protocol/openid-connect/token',
                [
                    'client_id'     => 'sfce-autorizar-solicitud',
                    'client_secret' => 'TH6A7maubc95F1joUFqjO70IG6dM1Yc3',
                    'grant_type'    => 'password',
                    'username'      => 'marn',
                    'password'      => 'marn2025'
                ]
            );

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();

            // Guardar token
            DB::table('sea.ciex_tokens')->insert([
                'access_token'       => $data['access_token'],
                'expires_in'         => $data['expires_in'],
                'refresh_expires_in' => $data['refresh_expires_in'],
                'refresh_token'      => $data['refresh_token'],
                'token_type'         => $data['token_type'],
                'not_before_policy'  => $data['not-before-policy'],
                'session_state'      => $data['session_state'],
                'scope'              => $data['scope'],
                'created_at'         => now()
            ]);

            return $data;

        } catch (\Exception $e) {
            return null;
        }
    }

    private function autorizarSolicitudCIEX($accessToken, $numeroSolicitud, $codigoEstado)
    {
        try {
            $response = Http::withToken($accessToken)
                ->post('https://qasfce.ciexelsalvador.gob.sv:9443/api/marn/autorizarSolicitud', [
                    'numeroSolicitud'       => $numeroSolicitud,
                    'numeroMandamientoPago' => null,
                    'monto'                 => null,
                    'codigoEstado'          => $codigoEstado,
                    'estado'                => $codigoEstado == 1 ? 'Aprobado' : 'Rechazado',
                    'observada'             => 'No',
                    'codigoDeBarra'         => null,
                    'mandamiento'           => null
                ]);

            return $response->successful();

        } catch (\Exception $e) {
            return false;
        }
    }


}
