<?php

namespace App\Http\Controllers;


use Exception;
use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\CategoriaPia;
use App\Models\EscenariosPia;
use App\Models\SeccionIna;
use App\Models\TablaActividadIna;
use App\Models\TablaIndicesIna;
use App\Models\CatalogoExpresoN3;
use App\Models\AnalisisIsa;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PDF;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\Permission;


use App\Models\InaProyecto;
use App\Models\Titulares;
use App\Models\InaProyectoDetalle;
use App\Models\IsaCategoria;
use App\Models\SubActividadesClasesIna;
use App\Models\ActividadesPorProyecto;
use App\Models\IsaProyectoDetalle;
use App\Models\PiaProyecto;
use App\Models\PiaProyectoDetalle;
use App\Models\Titular;
use App\Models\PositivosNegativos;
use App\Models\DocumentoCategorizacion;
use App\Models\RequisitosDocumentosCategorizacion;

use App\Models\Departamento;
use App\Models\Municipio;
use App\ClasesExternas\MetodosGenerales;
use App\Models\CategorizacionPorProyecto;
use App\Models\Evaluacion;
use App\Models\Documento;
use App\Models\Documentos_varios;
use App\Models\SolicitudFirmaGoogle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Seguimiento;
use App\Models\TablaAnalisis;
use Dom\Document;
use PhpParser\Node\Stmt\Foreach_;

use function PHPSTORM_META\map;


class CategorizacionController extends Controller {

private $Proyecto;
private $baseUrlVIGEA = 'http://mapas.marn.gob.sv/arcgis/rest/services/VIGEA/VIGEALayers/MapServer/exts/VIGEA/SpatialAnalysis?coords=';

public function index() {

    $datosCompletados = $this->validarActividadesIna();


    if($datosCompletados==0) {

         return 0;

    } else {

        $this->guardarCategoriasPia();
        return $this->obtenerCategoriasPia();

    }
}


public function orquestadorView($idProyecto) {
    //agregamos el PROY_ID en una variable de sesión.
    session()->put('nuevoProyectoCategorizado',$idProyecto);


    $datosSeguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();

    if($datosSeguimiento->GENERALES == 1 && $datosSeguimiento->ACTIVIDADES == 0 && $datosSeguimiento->INA == 0 && $datosSeguimiento->ISA == 0 && $datosSeguimiento->PIA ==0 && $datosSeguimiento->ASIGNACION_TITULAR == 0) {
        return $this->indexIna();
    } elseif ($datosSeguimiento->GENERALES == 1 && $datosSeguimiento->ACTIVIDADES == 1 && $datosSeguimiento->INA == 0 && $datosSeguimiento->ISA == 0 && $datosSeguimiento->PIA ==0 && $datosSeguimiento->ASIGNACION_TITULAR == 0) {
        //rutina para verificar análisis ISA
        $this->verificacionAnalisisIsa();
        return $this->cargarEscenariosActividadesIna();
    } elseif ($datosSeguimiento->GENERALES == 1 && $datosSeguimiento->ACTIVIDADES == 1 && $datosSeguimiento->INA == 1 && $datosSeguimiento->ISA == 0 && $datosSeguimiento->PIA ==0 && $datosSeguimiento->ASIGNACION_TITULAR == 0) {
        //rutina para verificar análisis ISA
        $this->verificacionAnalisisIsa();
        return  $this->index();
    } elseif ($datosSeguimiento->GENERALES == 1 && $datosSeguimiento->ACTIVIDADES == 1 && $datosSeguimiento->INA == 1 && $datosSeguimiento->ISA == 0 && $datosSeguimiento->PIA == 1 && $datosSeguimiento->ASIGNACION_TITULAR == 0) {
          return $this->obtenerTitularesPorUsuario($idProyecto);

    }

}

//Guardando datos generales del proyecto

    public function saveGeneralesProyecto(Request $request, $accion) {

        switch($accion) {
            case 1:
                    $this->Proyecto = new Proyecto();
                    $seguimiento = new Seguimiento();

                    $requiereConstruccion = $request->input('requiereConstruccion', 0);
                    $requierePreparacionTerreno = $request->input('requierePreparacionTerreno', 0);

                    $datosGenerales = $request->all();
                    session()->put('datosGenerales', $datosGenerales);

                    $timestamp = now()->timestamp;
                    $this->Proyecto->PROY_NOMBRE = $request-> NombreActividad;
                    $this->Proyecto->PROY_MONTO =  $request-> MontoProyecto;
                    $this->Proyecto->PROY_DESCRIPCION = $request-> DescripcionProyecto;
                    $this->Proyecto->MUNI_ID  = $request-> Distrito;
                    $this->Proyecto->DEPA_ID = $request-> Departamento;
                    $this->Proyecto->PROY_DIRECCION= $request-> DireccionExacta;
                    $this->Proyecto->PROY_UBICACION= $request-> coordenadasProyecto;
                    $this->Proyecto->AREA = $request-> AreaProyectoGuardar;
                    $this->Proyecto->TITU_ID = 93;
                    $this->Proyecto->ACTI_ID = 99;
                    $this->Proyecto->ESTP_ID = 4;
                    $this->Proyecto->COD_ANALISIS = $timestamp;
                    $this->Proyecto->USUA_ID = Session::get('User')->USUA_ID;
                    $this->Proyecto->RCONSTRUCCION = $requiereConstruccion;
                    $this->Proyecto->RPREPARACION_TERRENO = $requierePreparacionTerreno;
                    $this->Proyecto->PROY_FCREACION = now()->toDateTimeString();


                    $this->Proyecto->save();

                    //GUARDANDO DATOS DE SEGUIMIENTO
                    $seguimiento->ID_USUARIO = Session::get('User')->USUA_ID;
                    $seguimiento->PROY_ID = $this->Proyecto->PROY_ID;
                    $seguimiento->GENERALES = 1;
                    $seguimiento->save();

                    session()->put('nuevoProyectoCategorizado', $this->Proyecto->PROY_ID);

                    Log::info($this->Proyecto->PROY_ID);

                    $this->solicitudAnalisisEspacial($request,$timestamp);
                    $this->GuardarReponseVIGEA($request,$timestamp);

                    //guardar datos en seguimiento categorizacion

                    $categorizacion = new CategorizacionPorProyecto();
                    $categorizacion->PROY_ID = $this->Proyecto->PROY_ID;
                    $categorizacion->save();

                    $proyecto = $this->Proyecto->PROY_ID;


                    return view('generalesCategorizacion.datosGeneralesGuardados',compact('proyecto'));

                break;

            case 2:
                $proyectoModificar = Proyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('proyecto.*')->first();

                     $timestamp = now()->timestamp;
                     $requiereConstruccion = $request->input('requiereConstruccion', 0);
                     $requierePreparacionTerreno = $request->input('requierePreparacionTerreno', 0);

                     $proyectoModificar->PROY_NOMBRE = $request-> NombreActividad;
                     $proyectoModificar->PROY_MONTO =  $request-> MontoProyecto;
                     $proyectoModificar->PROY_DESCRIPCION = $request-> DescripcionProyecto;
                     $proyectoModificar->MUNI_ID  = $request-> Distrito;
                     $proyectoModificar->DEPA_ID = $request-> Departamento;
                     $proyectoModificar->PROY_DIRECCION= $request-> DireccionExacta;
                     $proyectoModificar->RCONSTRUCCION = $requiereConstruccion;
                     $proyectoModificar->RPREPARACION_TERRENO = $requierePreparacionTerreno;

                     if($proyectoModificar->PROY_UBICACION != $request->coordenadasProyecto) {

                        $proyectoModificar->PROY_UBICACION= $request-> coordenadasProyecto;
                        $proyectoModificar->AREA = $request-> AreaProyectoGuardar;
                        $proyectoModificar->COD_ANALISIS = $timestamp;
                        $this->solicitudAnalisisEspacial($request, $timestamp);
                        $this->GuardarReponseVIGEA($request,$timestamp);
                        //resetAnalisisISA
                        $this->setActivoCero();

                        //restablecer seguimiento del proyecto

                        $datosSeguimiento = Seguimiento::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('ID_SEGUIMIENTO')->first();
                        $seguimientoActualizar = Seguimiento::where('ID_SEGUIMIENTO', $datosSeguimiento->ID_SEGUIMIENTO)->first();
                        $seguimientoActualizar->GENERALES = 1;
                        $seguimientoActualizar->ACTIVIDADES = 0;
                        $seguimientoActualizar->INA = 0;
                        $seguimientoActualizar->ISA = 0;
                        $seguimientoActualizar->PIA = 0;
                        $seguimientoActualizar->ASIGNACION_TITULAR = 0;
                        $seguimientoActualizar->save();


                        $proyectoModificar->USUA_ID = Session::get('User')->USUA_ID;
                        //$proyectoModificar->CATEGORIZACION = 1;
                        $proyectoModificar->save();

                        return view('generalesCategorizacion.datosGeneralesGuardados');

                     } else {

                        $seguimiento = Seguimiento::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('tabla_seguimiento_proyecto_categorizacion.*')->first();

                        $proyectoModificar->USUA_ID = Session::get('User')->USUA_ID;
                        //$proyectoModificar->CATEGORIZACION = 1;
                        $proyectoModificar->save();

                        if($seguimiento->GENERALES ==1 && $seguimiento->ACTIVIDADES==1 && $seguimiento->INA == 1) {
                            return $this->obtenerRai(Session::get('nuevoProyectoCategorizado'));
                        } else {

                            return $this->indexIna();
                        }

                     }

                break;

                case 3 :

                    $this->Proyecto = new Proyecto();
                    $seguimiento = new Seguimiento();

                    $requiereConstruccion = $request->input('requiereConstruccion', 0);
                    $requierePreparacionTerreno = $request->input('requierePreparacionTerreno', 0);

                    $datosGenerales = $request->all();
                    session()->put('datosGenerales', $datosGenerales);

                    $timestamp = now()->timestamp;
                    $this->Proyecto->PROY_NOMBRE = $request-> NombreActividad;
                    $this->Proyecto->PROY_MONTO =  $request-> MontoProyecto;
                    $this->Proyecto->PROY_DESCRIPCION = $request-> DescripcionProyecto;
                    $this->Proyecto->MUNI_ID  = $request-> Distrito;
                    $this->Proyecto->DEPA_ID = $request-> Departamento;
                    $this->Proyecto->PROY_DIRECCION= $request-> DireccionExacta;
                    $this->Proyecto->PROY_UBICACION= $request-> coordenadasProyecto;
                    $this->Proyecto->AREA = $request-> AreaProyectoGuardar;
                    $this->Proyecto->PROY_IDMODF = $request->identificadorModificacion;
                    $this->Proyecto->TITU_ID = 93;
                    $this->Proyecto->ACTI_ID = 99;
                    $this->Proyecto->ESTP_ID = 4;
                    $this->Proyecto->COD_ANALISIS = $timestamp;
                    $this->Proyecto->USUA_ID = Session::get('User')->USUA_ID;
                    $this->Proyecto->RCONSTRUCCION = $requiereConstruccion;
                    $this->Proyecto->RPREPARACION_TERRENO = $requierePreparacionTerreno;
                    $this->Proyecto->PROY_FCREACION = now()->toDateTimeString();


                    $this->Proyecto->save();

                    //GUARDANDO DATOS DE SEGUIMIENTO
                    $seguimiento->ID_USUARIO = Session::get('User')->USUA_ID;
                    $seguimiento->PROY_ID = $this->Proyecto->PROY_ID;
                    $seguimiento->GENERALES = 1;
                    $seguimiento->save();

                    session()->put('nuevoProyectoCategorizado', $this->Proyecto->PROY_ID);

                    Log::info($this->Proyecto->PROY_ID);

                    $this->solicitudAnalisisEspacial($request,$timestamp);
                    $this->GuardarReponseVIGEA($request,$timestamp);

                    //guardar datos en seguimiento categorizacion

                    $categorizacion = new CategorizacionPorProyecto();
                    $categorizacion->PROY_ID = $this->Proyecto->PROY_ID;
                    $categorizacion->save();

                    $proyecto = $this->Proyecto->PROY_ID;


                    return view('generalesCategorizacion.datosGeneralesGuardados',compact('proyecto'));

                    break;

        }

    }



//Potencial de Impacto Ambiental (PIA)

    public function guardarCategoriasPia() {

        $identificadoresPia = [];
        $proyecto = PiaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->count();
        Log::info($proyecto);

        if($proyecto == 0 ) {

            $categoriasPiaGuardar = CategoriaPia::all();
            Log::info($categoriasPiaGuardar);

            foreach($categoriasPiaGuardar as $categoria) {

                $identificadoresPia[] = $categoria->ID_PIA;

            }


            for($i=0; $i<count($identificadoresPia); $i++) {

                $piaProyecto = new PiaProyecto();

                $piaProyecto-> PROY_ID = Session::get('nuevoProyectoCategorizado');
                $piaProyecto ->ID_PIA = $identificadoresPia[$i];
                $piaProyecto->save();

            }
             //Guardando seguimiento de proyecto

             $datosSeguimiento = Seguimiento::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('ID_SEGUIMIENTO')->first();
             $seguimientoActualizar = Seguimiento::where('ID_SEGUIMIENTO', $datosSeguimiento->ID_SEGUIMIENTO)->first();
             $seguimientoActualizar->INA = 1;
             $seguimientoActualizar->save();

        }

    }

    public function buscarPiaPosiPorPia ($idPia) {
        $escenariosPositivos = [];
        $escenariosBuscar = EscenariosPia::where('ID_PIA', $idPia)->where('POSITIVO',1)->select('ID_ESCENARIO')->get();
        foreach($escenariosBuscar as $escenario) {
            $escenariosPositivos[] = $escenario->ID_ESCENARIO;
        }
        return $escenariosPositivos;
    }

    public function buscarEscenarioNegativo($escenario) {
      $escenarioNegativo = PositivosNegativos::where('ID_ESCENARIO', $escenario)->select('ID_ESCENARIO_NEGATIVO')->first();
      return $escenarioNegativo->ID_ESCENARIO_NEGATIVO;
    }

    public function buscarEscenariosPorNegativo($escenarioNegativo) {
        $escenarios = [];
        $escenariosBuscar = PositivosNegativos::where('ID_ESCENARIO_NEGATIVO', $escenarioNegativo)->select('ID_ESCENARIO')->get();
        foreach($escenariosBuscar as $escenario) {
            $escenarios[] = $escenario->ID_ESCENARIO;
        }
        return $escenarios;
    }

    public function buscarEscenariosNegativosPorPia($idPia) {
        $escenariosNegativos = [];
        $escenariosBuscar = EscenariosPia::where( 'ID_PIA', $idPia)->where('POSITIVO',0)->select('ID_ESCENARIO')->get();
        foreach($escenariosBuscar as $escenario) {
            $escenariosNegativos[] = $escenario->ID_ESCENARIO;
        }
        return $escenariosNegativos;
    }


    public function guardarEscenariosPia(Request $request) {

        //escenarios marcados
        $escenarios = $request->input('escenariosPia');
        $idPia = $request->input('id');



        //encontrando escenarios guardados en detalle
        $escenariosGuardados = PiaProyectoDetalle::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ID_PIA', $idPia)->select('ID_ESCENARIO')->get();
        $listadoEscenariosGuardados = [];

        foreach($escenariosGuardados as $escenario) {
            $listadoEscenariosGuardados[] = $escenario->ID_ESCENARIO;
        }

        Log::info("Escenarios guardados en detalle:", $listadoEscenariosGuardados);

        if(!empty($escenarios)) {
            //Desactivando positivos que no vienen
            $escenariosPositivosDesactivar = $this->buscarPiaPosiPorPia($idPia);

            for($i=0;$i<count($escenariosPositivosDesactivar);$i++) {
                if(!in_array($escenariosPositivosDesactivar[$i], $escenarios)) {
                    $escenariosDesactivar = PiaProyectoDetalle::where('ID_ESCENARIO', $escenariosPositivosDesactivar[$i])->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                    if($escenariosDesactivar != null) {
                        $escenariosDesactivar->ACTIVO = 0;
                        $escenariosDesactivar->save();
                    }
                }
            }
        }


        if (empty($escenarios)) {
            Log::info("Ingresando cuando no ha seleccionado ningún escenario");
            $escenariosNegativos = $this->buscarEscenariosNegativosPorPia($idPia);
            $escenariosPositivos = $this->buscarPiaPosiPorPia($idPia);


            //trabajando con positivos
            for($i=0;$i<count($escenariosPositivos);$i++) {
                if(in_array($escenariosPositivos[$i], $listadoEscenariosGuardados)) {
                    $desactivarPositivo = PiaProyectoDetalle::where('ID_ESCENARIO', $escenariosPositivos[$i])->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                    $desactivarPositivo->ACTIVO = 0;
                    $desactivarPositivo->save();
                }
            }

            //trabajando con negativos
            for($i=0;$i<count($escenariosNegativos);$i++) {

                if(in_array($escenariosNegativos[$i], $listadoEscenariosGuardados)) {

                    $activarNegativo = PiaProyectoDetalle::where('ID_ESCENARIO', $escenariosNegativos[$i])->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                    $activarNegativo->ACTIVO = 1;
                    $activarNegativo->save();

                } else {

                    $piaProyectoDetalle = new PiaProyectoDetalle();
                    $ponderacion = EscenariosPia::where('ID_ESCENARIO', $escenariosNegativos[$i])->select('PONDERACION')->first();
                    $piaProyectoDetalle->PROY_ID = Session::get('nuevoProyectoCategorizado');
                    $piaProyectoDetalle->ID_PIA = $idPia;
                    $piaProyectoDetalle->ID_ESCENARIO = $escenariosNegativos[$i];
                    $piaProyectoDetalle->VALOR = $ponderacion->PONDERACION;
                    $piaProyectoDetalle->save();

                }

            }

        } else {
            ///cuando el se ha seleccionado algún escenario///
            //guardando nuevos escenarios si existen
                for($i=0;$i<count($escenarios);$i++) {

                    if(!in_array($escenarios[$i], $listadoEscenariosGuardados)) {

                        $piaProyectoDetalle = new PiaProyectoDetalle();
                        $ponderacion = EscenariosPia::where('ID_ESCENARIO', $escenarios[$i])->select('PONDERACION')->first();
                        $piaProyectoDetalle->PROY_ID = Session::get('nuevoProyectoCategorizado');
                        $piaProyectoDetalle->ID_PIA = $idPia;
                        $piaProyectoDetalle->ID_ESCENARIO = $escenarios[$i];
                        $piaProyectoDetalle->VALOR = $ponderacion->PONDERACION;
                        $piaProyectoDetalle->save();

                        // verificar si el escenario negativo ya está para desactivarlo //

                        //escenarioNegativo
                        $escenarioNegativo = $this->buscarEscenarioNegativo($escenarios[$i]);

                        if(in_array($escenarioNegativo,$listadoEscenariosGuardados)) {
                            //escenarios positivos por escenario negativo
                            $positivosPorNegativos = $this->buscarEscenariosPorNegativo($escenarioNegativo);
                            $detallePositivosActivos = PiaProyectoDetalle::where('ID_PIA', $idPia)->where('ACTIVO',1)->select('ID_ESCENARIO')->get();
                            $positivosActivos = [];

                            foreach($detallePositivosActivos as $detalle) {
                                $positivosActivos[] = $detalle->ID_ESCENARIO;
                            }

                            $interceptarPositivos = array_intersect($positivosActivos, $positivosPorNegativos);

                            if(count($interceptarPositivos) > 0) {

                                $desactivarNegativo = PiaProyectoDetalle::where('ID_ESCENARIO', $escenarioNegativo)->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                                $desactivarNegativo->ACTIVO = 0;
                                $desactivarNegativo->save();

                            }

                        }


                    } else {

                        $piaProyectoDetalleActivar = PiaProyectoDetalle::where('ID_ESCENARIO', $escenarios[$i])->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                        $piaProyectoDetalleActivar->ACTIVO = 1;
                        $piaProyectoDetalleActivar->save();

                        //Buscar escenario negativo para desactivar
                        $escenarioNegativo = $this->buscarEscenarioNegativo($escenarios[$i]);

                        if($escenarioNegativo != 0 && in_array($escenarioNegativo,$listadoEscenariosGuardados)) {
                            $piaProyectoDetalleDesactivar = PiaProyectoDetalle::where('ID_ESCENARIO', $escenarioNegativo)->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                            $piaProyectoDetalleDesactivar->ACTIVO = 0;
                            $piaProyectoDetalleDesactivar->save();
                        }
                    }
                }


                //Buscamos diferencia de escenarios positivos seleccionados
                    $escenariosPositivos = $this->buscarPiaPosiPorPia($idPia);
                    $diffPositivos = array_diff($escenariosPositivos, $escenarios);
                    $diffEscenariosValores = array_values($diffPositivos);

                    if (count($diffEscenariosValores) > 0) {

                        for ($i=0;$i<count($diffEscenariosValores);$i++) {
                            $escenariosDetalleBuscar = [];
                            $escenarioNegativo = $this->buscarEscenarioNegativo($diffEscenariosValores[$i]);
                            $escenariosDetalle = PiaProyectoDetalle::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ID_PIA', $idPia)->select('ID_ESCENARIO')->get();

                            foreach($escenariosDetalle as $detalle) {
                                $escenariosDetalleBuscar[] = $detalle->ID_ESCENARIO;
                            }


                            //$positivosPorNegativo = $this->buscarEscenariosPorNegativo($escenarioNegativo);

                            if(!in_array($escenarioNegativo, $escenariosDetalleBuscar)) {

                                $piaProyectoDetalleNegativos = new PiaProyectoDetalle();
                                $piaProyectoDetalleNegativos->PROY_ID = Session::get('nuevoProyectoCategorizado');
                                $piaProyectoDetalleNegativos->ID_PIA = $idPia;
                                $piaProyectoDetalleNegativos->ID_ESCENARIO = $this->buscarEscenarioNegativo( $diffEscenariosValores[$i]);
                                $piaProyectoDetalleNegativos->VALOR = EscenariosPia::where('ID_ESCENARIO', $this->buscarEscenarioNegativo( $diffEscenariosValores[$i]))->select('PONDERACION')->first()->PONDERACION;
                                $piaProyectoDetalleNegativos->ACTIVO = 1;
                                $piaProyectoDetalleNegativos->save();


                            }

                        }

                    } else {

                        //Desactivar positivos y activar todos los negativos

                    }

        }

        //calculos finales//
        $ponderaciones = [];
        $escenario = PiaProyectoDetalle::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ID_PIA', $idPia)->where('ACTIVO',1)->select('VALOR')->get();

        foreach ($escenario as $detalle) {
            $ponderaciones[] = $detalle->VALOR;
        }

        $ponderacionMayorEscenario = max($ponderaciones);

        $actividadesPia = PiaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ID_PIA', $idPia)->first();

        $actividadesPia->VALOR = $ponderacionMayorEscenario;
        $actividadesPia->COMPLETADO = 1;
        $actividadesPia->save();

        $valoresPia = [];
        $piaPonderacionProyecto = PiaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('VALOR')->get();

        foreach ($piaPonderacionProyecto as $ponderacion) {
           $valoresPia[] = $ponderacion->VALOR;
        }

        $sumatoria = array_sum($valoresPia);
        $valorPiaProyecto = $this->calcularPia($sumatoria);

        $valoresPia = [];

        $valoresPia[] = $sumatoria;
        $valoresPia[] = $valorPiaProyecto;

        //guardando seguimiento proyecto
        $guardarSeguimiento = CategorizacionPorProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
        $guardarSeguimiento->valorPIA = $valorPiaProyecto;
        $guardarSeguimiento->valorPIAA = $sumatoria;
        $guardarSeguimiento->save();

        //verificando analisis ISA

        $valorIsaVerificado = $this->verificacionAnalisisIsa();

        $valoresPia[] = $valorIsaVerificado;

        return $valoresPia;

    }


    public function obtenerCategoriasPia() {

        $identificadores= [];
        $ids = PiaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('ID_PIA')->get();
        $seguimiento = $this->getValoresCategorizacion(Session::get('nuevoProyectoCategorizado'));
        $datosProyecto = Proyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('AREA')->first();
        $area = $datosProyecto->AREA;

        foreach($ids as $id) {
            $identificadores[] = $id->ID_PIA;
        }

        $categorias = CategoriaPia::wherein('ID_PIA', $identificadores)->select('ID_PIA', 'ELEMENTO', 'COMPONENTE', 'CATEGORIA', 'DESCRIPCION', 'ESTADO')
        ->addSelect(['COMPLETADO' => PiaProyecto::select('COMPLETADO')
                ->whereIn('ID_PIA', $identificadores)
                ->whereColumn('pia_proyecto.ID_PIA', 'tabla_categoria_pia.ID_PIA')
                ->where('pia_proyecto.PROY_ID', Session::get('nuevoProyectoCategorizado'))
                ->limit(1)])
        ->addSelect(['VALOR' => PiaProyecto::select('VALOR')
                ->whereIn('ID_PIA', $identificadores)
                ->whereColumn('pia_proyecto.ID_PIA', 'tabla_categoria_pia.ID_PIA')
                ->where('pia_proyecto.PROY_ID', Session::get('nuevoProyectoCategorizado'))
                ->limit(1)])
        ->get();

        $seguimientoPia = Seguimiento::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('PIA')->first();
        $seguimientoPia = $seguimientoPia->PIA;

       return view('pia.index', compact('categorias','seguimiento','area','seguimientoPia'));

    }



    public function modalEscenariosPia($idCategoriaPia) {

        $escenariosPia = EscenariosPia::where('ID_PIA', $idCategoriaPia)->orderByDesc('PONDERACION')->get();
        $categoria = CategoriaPia::where('ID_PIA',$idCategoriaPia)->select('CATEGORIA', 'ID_PIA')->first();
        return view('modals.escenarios_pia', compact('escenariosPia', 'categoria'));

    }

    /*public function escenariosPia($idCategoria) {
        $escenariosPia = EscenariosPia::where('ID_PIA', $idCategoria)->WHERE('POSITIVO',1)->orderByDesc('PONDERACION')
        ->addSelect(['ACTIVO' => PiaProyectoDetalle::select('ACTIVO')
           ->where('ID_PIA', $idCategoria)
           ->whereColumn('pia_proyecto_detalle.ID_ESCENARIO','tabla_escenarios_pia.ID_ESCENARIO')
           ->where('pia_proyecto_detalle.PROY_ID', Session::get('nuevoProyectoCategorizado'))
           ->limit(1)])
        ->get();

        Log::info($escenariosPia);

        return $escenariosPia;
    }*/

    public function escenariosPia($idCategoria){
            $proyectoId = Session::get('nuevoProyectoCategorizado');

            $escenariosPia = DB::table('tabla_aspecto_ambiental_pia as aa')
                ->join('tabla_aspecto_ambiental_escenario_pia as eae', 'aa.ID_ASAM', '=', 'eae.ID_ASAM')
                ->join('tabla_escenarios_pia as ep', 'ep.ID_ESCENARIO', '=', 'eae.ID_ESCENARIO')
                ->leftJoin('pia_proyecto_detalle as ppd', function ($join) use ($idCategoria, $proyectoId) {
                    $join->on('ppd.ID_ESCENARIO', '=', 'ep.ID_ESCENARIO')
                        ->where('ppd.ID_PIA', '=', $idCategoria)
                        ->where('ppd.PROY_ID', '=', $proyectoId);
                })
                ->where('ep.ID_PIA', $idCategoria)
                ->where('ep.POSITIVO', 1)
                ->orderBy('aa.ASPECTO_AMBIENTAL')
                ->orderBy('ep.PONDERACION','ASC')
                ->select(
                    'aa.ID_ASAM',
                    'aa.ASPECTO_AMBIENTAL',
                    'ep.ID_ESCENARIO',
                    'ep.ESCENARIO',
                    'ep.ID_PIA',
                    'ep.PONDERACION',
                    'eae.LETRA',
                    'eae.OBSERVACIONES',
                    DB::raw('IFNULL(ppd.ACTIVO, 0) as ACTIVO')
                )
                ->get();

            // Agrupamos por aspecto ambiental
            $agrupado = $escenariosPia->groupBy('ASPECTO_AMBIENTAL');

            return response()->json($agrupado);
    }


    public function calcularPia($sumatoria) {

        if ($sumatoria >=1 && $sumatoria <=10) {
            $calculoPia = 1;
        } elseif ($sumatoria >=11 && $sumatoria <=19) {
            $calculoPia = 2;
        } elseif ($sumatoria >=20 && $sumatoria <=30) {
            $calculoPia = 3;
        } elseif ($sumatoria >=31 && $sumatoria <=39) {
            $calculoPia = 4;
        } else {
            $calculoPia = 4;
        }

        return $calculoPia;
    }


    public function getValoresCategorizacion($idProyecto) {

     $valores = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('valorINA','valorPIA','valorISA', 'valorRAI', 'valorPIAA', 'CATE_ID', 'PROY_ID')->first();

     return $valores;

    }


    public function validarCategoriasPia() {
        $datosCompletados = PiaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('COMPLETADO')->get();
        $actividadesCompletadas = [];
        $valorBuscado = 0;

        foreach($datosCompletados as $completado){

            $actividadesCompletadas[] = $completado->COMPLETADO;

        }

        if (in_array($valorBuscado, $actividadesCompletadas)) {
            return 0;
        } else {
            return 1;
        }

    }


//Indice de Significancia Ambiental (ISA)


    public function solicitudAnalisisEspacial($valores,$codigoAnalisis) {

            $proyNombre = $valores->NombreActividad;
            $email = Session::get('User')->USUA_LOGIN;
            $poligono = $valores->coordenadasProyectoIsa;

            $url = 'https://h63cv9btz9.execute-api.us-east-1.amazonaws.com/v1?ProyId=' . $codigoAnalisis . '&ProyNombre=' . $proyNombre . '&Email=' . $email . '&Poligono=' . $poligono;
            $response = Http::get($url);

            Log::info($response);

    }



    public function obtenerAnalisisIsa() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $codigoAnalisis = Proyecto::where('PROY_ID',$idProyecto )->select('COD_ANALISIS')->first();
        $areaProyecto = Proyecto::where('PROY_ID', $idProyecto)->select('AREA')->first();
        $analisisIsaPorProyecto = IsaProyectoDetalle::where('PROY_ID', $idProyecto)->where('COD_ANALISIS', $codigoAnalisis->COD_ANALISIS)->Where('ACTIVO',1)->count();

        if(!$analisisIsaPorProyecto > 0) {

                $jsonString = 'https://h9n5rzefni.execute-api.us-east-1.amazonaws.com/v1?codigo=' . $codigoAnalisis->COD_ANALISIS;
                $obtenerJson = file_get_contents($jsonString);

                $proyecto = json_decode($obtenerJson, true);

                $proyId = $proyecto['proyecto'][0]['proy_id'];
                $proyNombre = $proyecto['proyecto'][0]['proy_nombre'];
                $proyEmail = $proyecto['proyecto'][0]['proy_email'];
                $coordenadas = $proyecto['proyecto'][0]['coordenadas'];

                $resultadoAnalisisISA = $proyecto['proyecto'][0]['Resultado_analisis_ISA'];
                $resultadoAnalisisPIA = $proyecto['proyecto'][0]['Resultado_analisis_PIA'];

                if(!empty($resultadoAnalisisISA)) {

                    foreach ($resultadoAnalisisISA as $resultado) {
                        $tipoISA = $resultado['TIPO_ISA'];
                        $claseISA = $resultado['CLASE'];
                        $valorCriterioISA = $resultado['VALOR_CRITERIO'];
                        $resultadoISA = $resultado['RESULTADO'];
                        $idISASEA = $resultado['ID_ISA_SEA'];
                        $area = $resultado['AREA'];
                        $porcentajeArea = $resultado['PORCENTAJE_AREA'];
                        $dateInsertISA = $resultado['DATE_INSERT'];

                        if($resultadoISA == "SI") {

                            $actividadesSeleccionadas = $this->obtenerSubactividadesSeleccionadas($idProyecto);
                            $actividadesConservanPaisaje = $this->getActividadesAtribPaisaje($idISASEA);

                            $interseccion = array_intersect($actividadesSeleccionadas, $actividadesConservanPaisaje);
                            $cantidadCoincidencias = count($interseccion);

                            if ($cantidadCoincidencias > 0) {

                                foreach ($actividadesSeleccionadas as $actividad) {
                                    if (in_array($actividad, $actividadesConservanPaisaje)) {

                                        $isaProyectoDetalle = new IsaProyectoDetalle();
                                        $isaProyectoDetalle->PROY_ID = $idProyecto;
                                        $isaProyectoDetalle->ID_ISA_CATEGORIA = $idISASEA;
                                        $isaProyectoDetalle->ID_SUB_ACTIVIDAD = $actividad;
                                        $isaProyectoDetalle->VALOR = $this->getValorCategoriaIsaPaisaje($actividad,$idISASEA);
                                        $isaProyectoDetalle->AREA = $area;
                                        $isaProyectoDetalle->PORCENTAJE_AREA = $porcentajeArea;
                                        $isaProyectoDetalle->COD_ANALISIS = $codigoAnalisis->COD_ANALISIS;

                                        $isaProyectoDetalle->save();
                                    }
                                }

                            } else {

                                $isaProyectoDetalle = new IsaProyectoDetalle();
                                $isaProyectoDetalle->PROY_ID = $idProyecto;
                                $isaProyectoDetalle->ID_ISA_CATEGORIA = $idISASEA;
                                $isaProyectoDetalle->VALOR = $this->getValorCategoriaIsa($idISASEA);
                                $isaProyectoDetalle->AREA = $area;
                                $isaProyectoDetalle->PORCENTAJE_AREA = $porcentajeArea;
                                $isaProyectoDetalle->COD_ANALISIS = $codigoAnalisis->COD_ANALISIS;
                                $isaProyectoDetalle->save();
                            }

                        }

                    }


                    //Desactivando todos los registros de análisis ISA anteriores para recalcular categorización
                    $codigosDesactivar = IsaProyectoDetalle::where('PROY_ID', $idProyecto)->whereNotIn('COD_ANALISIS', [$codigoAnalisis->COD_ANALISIS])->update(['ACTIVO' => 0]);
                    return 'ok';


                } else {
                    return 0;
                }

       } else {
          return 0;
       }

    }

    //Rutina para verificar el análisis ISA realizado, en varias etapas de la categorización para establecer su valor
    public function verificacionAnalisisIsa() {

        $valorVerificacion = $this->obtenerAnalisisIsa();
        Log::info($valorVerificacion);

        if($valorVerificacion == 0) {
            Log::info("Estoy en if de verificación de ISA");
            return 0;

        } else {
            $idProyecto = Session::get('nuevoProyectoCategorizado');
            $isaProyecto = $this->calcularIsaFinal($idProyecto);

            //Guardando calculo en seguimiento general del proyecto}
            $seguimientoProyecto = CategorizacionPorProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
            $seguimientoProyecto->valorISA = $isaProyecto;
            $seguimientoProyecto->save();

            Log::info("Estoy en ELSE de verificación de ISA");

            return $isaProyecto;

        }


    }

    //establecer activo 0 en IsaProyectoDetalle
    public function setActivoCero() {
        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $registros = IsaProyectoDetalle::where('PROY_ID', $idProyecto)
                                    ->where('ACTIVO', 1)
                                    ->get();

    foreach ($registros as $registro) {
        $registro->ACTIVO = 0;
        $registro->save();
    }

    }

    //actividades seleccionadas por el usuario por proyecto
    public function obtenerSubactividadesSeleccionadas($idProyecto) {

        $actividades = [];
        $actividadesSeleccionadas = ActividadesPorProyecto::where('PROY_ID', $idProyecto)->where('ACTIVO',1)->select('ID_SUB_ACTIVIDAD')->get();

        foreach($actividadesSeleccionadas as $actividad) {
            $actividades[] = $actividad->ID_SUB_ACTIVIDAD;
        }

        return $actividades;

    }

    //actividades que conservan atributos del paisaje para una categoria ISA específica
    public function getActividadesAtribPaisaje($idCategoria) {

       $actividadesAtributosPaisaje = [];
       $actividadesPaisaje = AnalisisIsa::where('ID_ISA_CATEGORIA', $idCategoria)->where('CONSERVA_ATRIBUTO',1)->select('ID_SUB_ACTIVIDAD')->get();

       foreach($actividadesPaisaje as $actividad) {
        $actividadesAtributosPaisaje[] = $actividad->ID_SUB_ACTIVIDAD;
       }

       return $actividadesAtributosPaisaje;

    }

    //obtener valor de categoria cuando no se conserva el atributo del paisaje
    public function getValorCategoriaIsa($idCategoria) {

        $valorCategoriaIsa = IsaCategoria::where('ID_ISA_CATEGORIA', $idCategoria)->select('NIVEL_SIGNIFICANCIA')->first();

        return $valorCategoriaIsa->NIVEL_SIGNIFICANCIA;

    }

    //obtener valor de ISA cuando se conserva el atributo del paisaje
    public function getValorCategoriaIsaPaisaje($idActividad,$categoria) {
        $valorIsa = AnalisisIsa::where('ID_SUB_ACTIVIDAD', $idActividad)->where('ID_ISA_CATEGORIA', $categoria)->where('CONSERVA_ATRIBUTO',1)->select('VALOR')->first();
        return $valorIsa->VALOR;
    }


    public function calcularIsaProyecto($categoria,$area) {
        $area = $area->AREA;
        $isaProyecto = 0;


            if ($categoria == 1) {
                $isaProyecto = 1;
            }

            elseif (($categoria == 2) && ($area < 50000)) {
                $isaProyecto = 1;
            }

            elseif (($categoria == 2) && ($area >= 50000)) {
                $isaProyecto = 2;
            }


            elseif (($categoria == 3) && ($area < 50000)) {
                $isaProyecto = 2;
            }

            elseif (($categoria == 3) && ($area >= 50000)) {
                $isaProyecto = 3;
            }

            elseif ($categoria == 4) {
                $isaProyecto = 3;
            }

            elseif (($categoria == 5) && ($area < 50000)) {
                $isaProyecto = 3;
            }

            elseif (($categoria == 5) && ($area >= 50000)) {
                $isaProyecto = 4;
            }

            elseif (($categoria == 6) && ($area < 50000)) {
                $isaProyecto = 3;
            }


            elseif (($categoria == 6) && ($area >= 50000)) {
                $isaProyecto = 4;
            }


            elseif ($categoria == 7 ) {
                $isaProyecto = 4;
            }


            elseif ($categoria == 8 ) {
                $isaProyecto = 4;
            }


            elseif ($categoria == 9 ) {
                $isaProyecto = 4;
            }


            elseif ($categoria == 10 ) {
                $isaProyecto = 4;
            }


            return $isaProyecto;

    }


    public function consultaEspacial() {

        $results = DB::connection('pgsql')->select('select fid,"CatISA" from public."ISA_MAPS_28062023" as isa
        where st_intersects(st_makepoint(-88.24403026542959, 13.252128962563294)::geography, isa.geom)');

    return response()->json($results);

    }



//Relevancia Ambiental de Impactos (RAI)

    public function obtenerRai($idProyecto = 0) {

        if($idProyecto == 0) {
            $idProyecto = Session::get('nuevoProyectoCategorizado');

        } else {
            Session::put('nuevoProyectoCategorizado', $idProyecto);
        }

        $valoresCompletados = $this->validarCategoriasPia();

        if($valoresCompletados == 0) {

            return 0;

        } else {

            $datosGenerales = Proyecto::where('PROY_ID', $idProyecto)->select('PROY_NOMBRE','PROY_MONTO','PROY_DESCRIPCION','PROY_UBICACION','PROY_DIRECCION','MUNI_ID','AREA','PROY_ID','ESTP_ID','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','COD_ANALISIS','RCONSTRUCCION','RPREPARACION_TERRENO','CIERRE')->first();
            $municipio = Municipio::where('MUNI_ID',$datosGenerales->MUNI_ID)->select('MUNI_NOMBRE','DEPA_ID')->first();
            $departamento = Departamento::where('DEPA_ID', $municipio->DEPA_ID)->select('DEPA_NOMBRE')->first();
            $actividadesInaSeleccionadas = $this->obtenerActividadesInaSeleccionadas($idProyecto);
            $subActividadesGuardadas = $this->obtenerSubActividadesSeleccinadas($idProyecto);
            $categoriasIsa = $this->obtenerActividadesIsa($idProyecto);
            $inaProyecto = $this->calcularInaFinal($idProyecto);
            $piaProyecto = $this->calcularPiaFinal($idProyecto);
            $isaProyecto = $this->calcularIsaFinal($idProyecto);
            $detalleIna = $this->obtenerIndicesPorInaDetalle($idProyecto);
            $detallePia = $this->obtenerIndicesPorPiaDetalle($idProyecto);
            $detalleIsa = $this->obtenerIndicesPorIsaDetalle($idProyecto);
            $conservanIsa = $detalleIsa['conservan'];
            $noConservanIsa = $detalleIsa['noConservan'];
            $documentosTecnicos = [];

            $documentosTecnicos = $this->mostrarDocumentosPorProyecto($idProyecto);

            $requisitosLegalesFactibilidades = $this->obtenerRequisitosDocumentos($idProyecto, 0);
            $estudioImpactoAmbiental = $this->obtenerRequisitosDocumentos($idProyecto, 1);

            $ria = $inaProyecto + $piaProyecto + $isaProyecto;

            $categorizacion = $this->calcularCategorizacionFinal($ria);

            //guardando seguimiento de proyecto en tabla de valores generales
            $valorCate = 0;
            $datosGeneral = CategorizacionPorProyecto::where('PROY_ID',$idProyecto)->select('categorizacion_por_proyecto.*')->first();
            $datosGeneral->valorISA = $isaProyecto;
            $datosGeneral->valorRAI = $ria;

            switch($categorizacion) {

                case 'N1' :
                    $valorCate = 1;
                    break;

                case 'N2' :
                    $valorCate= 7;
                    break;

                case 'N3' :
                    $valorCate = 3;
                    break;

            }

            $datosGeneral->CATE_ID = $valorCate;
            $datosGeneral->save();

            //Generando Seguimiento de proceso
             $datosSeguimiento = Seguimiento::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('ID_SEGUIMIENTO')->first();
             $seguimientoActualizar = Seguimiento::where('ID_SEGUIMIENTO', $datosSeguimiento->ID_SEGUIMIENTO)->first();

             if($seguimientoActualizar->PIA != 1) {
                $seguimientoActualizar->PIA = 1;
                $seguimientoActualizar->save();
             }

            $seguimientoCategorizacion = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();

            $Coor = explode('),(', $datosGenerales->PROY_UBICACION);
            $Coor[0] = str_replace("(",'', $Coor[0]);
            $Coor[count($Coor) - 1] = str_replace(')','',$Coor[count($Coor) - 1]);

            $Coordenadas = '';
            try{

                foreach($Coor as $Item){
                    $Data = explode(', ', $Item);
                    $Coordenadas .= $Data[1] . ',' . $Data[0] . ',';
                }
                $Coordenadas = substr($Coordenadas, 0, -1);
            }catch(Exception $ex){

            }


            return view('rai.categorizacionInterna', compact('seguimientoCategorizacion','datosGenerales','inaProyecto','piaProyecto','isaProyecto','ria',
             'categorizacion', 'categoriasIsa','municipio','departamento','actividadesInaSeleccionadas','subActividadesGuardadas',
             'detalleIna','detallePia','conservanIsa','noConservanIsa','documentosTecnicos','requisitosLegalesFactibilidades','estudioImpactoAmbiental','Coordenadas'));

        }

    }


    //Relevancia Ambiental de Impactos (RAI)

    public function obtenerRaiVerificar($idProyecto = 0) {

    if($idProyecto == 0) {
      $idProyecto = Session::get('nuevoProyectoCategorizado');
    } else {
      Session::put('nuevoProyectoCategorizado', $idProyecto);
    }

    // =======================================================================
    // NUEVO BLOQUE: AUDITORÍA Y CONTROL DE REVISIONES
    // =======================================================================
    
    // 1. Contar cuántas veces el proyecto ha sido devuelto a subsanar (Estado 4)
    // Esto sirve para mostrar la alerta de "Strike 5" en la vista.
    $conteoRevisiones = DB::table('proyecto_estp_audit')
        ->where('proy_id', $idProyecto)
        ->where('estp_id_nuevo', 4) 
        ->whereIn('estp_id_anterior', [6, 7]) // Desde verificación
        ->count();

    // 2. Obtener TODO EL HISTORIAL DE OBSERVACIONES
    // Traemos todos los rechazos (a estado 4 o 9) que tengan comentario.
    // Usamos get() para recorrerlos en el foreach de la vista.
    $historialObservaciones = DB::table('proyecto_estp_audit')
        ->where('proy_id', $idProyecto)
        ->whereIn('estp_id_nuevo', [4, 9]) // Estados: Subsanar o No Admitido
        ->whereNotNull('detalle_adicional') // Que tenga comentario guardado
        ->orderBy('fecha_ejecucion', 'desc') // El más reciente primero
        ->get();

    // =======================================================================

    $valoresCompletados = $this->validarCategoriasPia();

    if($valoresCompletados == 0) {

      return 0;

    } else {

      $datosGenerales = Proyecto::where('PROY_ID', $idProyecto)->select('PROY_NOMBRE','PROY_MONTO','PROY_DESCRIPCION','PROY_UBICACION','PROY_DIRECCION','MUNI_ID','AREA','PROY_ID','ESTP_ID','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','COD_ANALISIS','PROY_IDMODF','RCONSTRUCCION','RPREPARACION_TERRENO','CIERRE')->first();
      $municipio = Municipio::where('MUNI_ID',$datosGenerales->MUNI_ID)->select('MUNI_NOMBRE','DEPA_ID')->first();
      $departamento = Departamento::where('DEPA_ID', $municipio->DEPA_ID)->select('DEPA_NOMBRE')->first();
      $actividadesInaSeleccionadas = $this->obtenerActividadesInaSeleccionadas($idProyecto);
      $subActividadesGuardadas = $this->obtenerSubActividadesSeleccinadas($idProyecto);
      $categoriasIsa = $this->obtenerActividadesIsa($idProyecto);
      $inaProyecto = $this->calcularInaFinal($idProyecto);
      $piaProyecto = $this->calcularPiaFinal($idProyecto);
      $isaProyecto = $this->calcularIsaFinal($idProyecto);
      $detalleIna = $this->obtenerIndicesPorInaDetalle($idProyecto);
      $detallePia = $this->obtenerIndicesPorPiaDetalle($idProyecto);
      $detalleIsa = $this->obtenerIndicesPorIsaDetalle($idProyecto);
      $conservanIsa = $detalleIsa['conservan'];
      $noConservanIsa = $detalleIsa['noConservan'];
      $documentosTecnicos = [];

      if($datosGenerales->ESTP_ID == 4 || $datosGenerales->ESTP_ID == 7) {
        $documentosTecnicos = $this->mostrarDocumentosAntesGuardar($idProyecto);
      } else {
        $documentosTecnicos = $this->mostrarDocumentosPorProyecto($idProyecto);
      }

      $requisitosLegalesFactibilidades = $this->obtenerRequisitosDocumentos($idProyecto, 0);
      $estudioImpactoAmbiental = $this->obtenerRequisitosDocumentos($idProyecto, 1);

      $ria = $inaProyecto + $piaProyecto + $isaProyecto;

      $categorizacion = $this->calcularCategorizacionFinal($ria);

      // Guardando seguimiento de proyecto en tabla de valores generales
      $valorCate = 0;
      $datosGeneral = CategorizacionPorProyecto::where('PROY_ID',$idProyecto)->select('categorizacion_por_proyecto.*')->first();
      $datosGeneral->valorISA = $isaProyecto;
      $datosGeneral->valorRAI = $ria;

      switch($categorizacion) {
        case 'N1' :
          $valorCate = 1;
          break;
        case 'N2' :
          $valorCate= 7;
          break;
        case 'N3' :
          $valorCate = 3;
          break;
      }

      $datosGeneral->CATE_ID = $valorCate;
      $datosGeneral->save();

      // Generando Seguimiento de proceso
       $datosSeguimiento = Seguimiento::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('ID_SEGUIMIENTO')->first();
       $seguimientoActualizar = Seguimiento::where('ID_SEGUIMIENTO', $datosSeguimiento->ID_SEGUIMIENTO)->first();

       if($seguimientoActualizar->PIA != 1) {
        $seguimientoActualizar->PIA = 1;
        $seguimientoActualizar->save();
       }

      $seguimientoCategorizacion = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();

      // Obteniendo datos si el proyecto es una modificación
      if($datosGenerales->PROY_IDMODF != null) {
        $proyectoModificacion = Proyecto::where('PROY_ID', $datosGenerales->PROY_IDMODF)->select('PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','PROY_ID','PROY_IDMODF')->first();;
      } else {
        $proyectoModificacion = (object) [
          'PROY_INICIALIDENTIFICADOR' => null,
          'PROY_IDENTIFICADOR' => null,
          'PROY_ANIOIDENTIFICADOR' => null,
          'PROY_ID' => 0,
          'PROY_IDMODF' => 0,
        ];
      }

      // RETORNO DE LA VISTA CON VARIABLES ADICIONALES
      return view('rai.index', compact(
          'seguimientoCategorizacion',
          'proyectoModificacion',
          'datosGenerales',
          'inaProyecto',
          'piaProyecto',
          'isaProyecto',
          'ria',
          'categorizacion', 
          'categoriasIsa',
          'municipio',
          'departamento',
          'actividadesInaSeleccionadas',
          'subActividadesGuardadas',
          'detalleIna',
          'detallePia',
          'conservanIsa',
          'noConservanIsa',
          'documentosTecnicos',
          'requisitosLegalesFactibilidades',
          'estudioImpactoAmbiental',
          'conteoRevisiones', // Variable: Cantidad de intentos (INT)
          'historialObservaciones' // Variable: Colección de todas las observaciones (ARRAY/COLLECTION)
      ));

    }

  }


    public function obtenerRequisitosDocumentos($idProyecto, $tipo) {
        // Filtrar tipos según el valor recibido
        $tiposFiltrados = $tipo == 0 ? [1, 2] : [3];

        $requisitos = DB::table('tabla_requisitos_documentos_categorizacion as rdc')
            ->join('tabla_tipo_documento_categorizacion as tdc', 'rdc.ID_TIPO_DOC_CATE', '=', 'tdc.ID_TIPO_DOC_CATE')
            ->where('rdc.PROY_ID', $idProyecto)
            ->whereIn('rdc.ID_TIPO_DOC_CATE', $tiposFiltrados)
            ->select(
                'rdc.ID_REQ_DOC_CATE',
                'rdc.MOTIVO_ANULACION',           // <--- AGREGADO 
                'rdc.USUARIO_SOLICITO_ANULACION', // <--- AGREGADO 
                'rdc.PROY_ID',
                'rdc.ID_ESTADO_DOC',
                'rdc.PROY_ID',
                'rdc.ID_ESTADO_DOC',
                'tdc.TIPO_DOCUMENTO',
                'tdc.ID_TIPO_DOC_CATE',
                'rdc.COMENTARIOS_USUARIO',
                'rdc.FECHA_CARGA'
            )
            ->get()
            ->groupBy('TIPO_DOCUMENTO'); // Agrupa para la vista

        return $requisitos;
    }

    public function obtenerIndicesPorInaDetalle($idProyecto) {

        $detalles = DB::table('ina_proyecto_detalle as ipd')
            ->join('tabla_actividad_ina as tai', 'ipd.ID_INA', '=', 'tai.ID_INA')
            ->join('tabla_indices_ina as tii', function($join) {
                $join->on('ipd.ID_INDICE', '=', 'tii.ID_INDICE')
                    ->on('ipd.ID_INA', '=', 'tii.ID_INA');
            })
            ->where('ipd.PROY_ID', $idProyecto)
            ->where('ipd.ACTIVO', 1)
            ->select(
                'tai.ID_INA',
                'tai.ACTIVIDAD',
                'tai.GRUPO',
                'tai.CLASE',
                'tii.INDICE',
                'ipd.PONDERACION'
            )
            ->get()
            ->groupBy('ID_INA');

        $idsConDetalle = $detalles->keys()->toArray();

        $directos = DB::table('ina_proyecto as ip')
            ->join('tabla_actividad_ina as tai', 'ip.ID_INA', '=', 'tai.ID_INA')
            ->where('ip.PROY_ID', $idProyecto)
            ->where('ip.INA_DIRECTO', 1)
            ->where('ip.ACTIVO', 1)
            ->whereNotIn('ip.ID_INA', $idsConDetalle)
            ->select(
                'tai.ID_INA',
                'tai.ACTIVIDAD',
                'tai.GRUPO',
                'tai.CLASE',
                'ip.VALOR'
            )
            ->get();

        // Preparar arreglo unificado
        $reporte = [];

        // Primero agregamos los que tienen índices
        foreach ($detalles as $inaId => $grupo) {
            $reporte[] = [
                'ID_INA' => $inaId,
                'ACTIVIDAD' => $grupo->first()->ACTIVIDAD,
                'GRUPO' => $grupo->first()->GRUPO,
                'CLASE' => $grupo->first()->CLASE,
                'tipo' => 'con_indices',
                'indices' => $grupo->map(function ($item) {
                    return [
                        'INDICE' => $item->INDICE,
                        'PONDERACION' => $item->PONDERACION,
                    ];
                })->toArray()
            ];
        }

        // Luego los directos
        foreach ($directos as $item) {
            $reporte[] = [
                'ID_INA' => $item->ID_INA,
                'ACTIVIDAD' => $item->ACTIVIDAD,
                'GRUPO' => $item->GRUPO,
                'CLASE' => $item->CLASE,
                'tipo' => 'valor_directo',
                'VALOR' => $item->VALOR
            ];
        }

        return $reporte;

    }


    public function obtenerIndicesPorPiaDetalle($idProyecto) {

        $detallePia = DB::table('pia_proyecto_detalle as ppd')
            ->join('tabla_escenarios_pia as tep', 'ppd.ID_ESCENARIO', '=', 'tep.ID_ESCENARIO')
            ->join('tabla_categoria_pia as tcp', 'tep.ID_PIA', '=', 'tcp.ID_PIA')
            ->where('ppd.PROY_ID', $idProyecto)
            ->where('ppd.ACTIVO', 1)
            ->select(
                'tcp.CATEGORIA',
                'tep.ESCENARIO',
                'ppd.VALOR'
            )
            ->orderBy('ppd.ID_PIA', 'asc')
            ->get()
            ->groupBy('CATEGORIA')
            ->map(function ($items) {
                return $items->map(function ($item) {
                    return [
                        'ESCENARIO' => $item->ESCENARIO,
                        'VALOR' => $item->VALOR,
                    ];
                });
            });

        return $detallePia;
    }


    public function obtenerIndicesPorIsaDetalle($idProyecto) {

                // Obtener los que conservan atributos del paisaje
            $conservan = DB::table('isa_proyecto_detalle as ipd')
            ->join('isa_categoria as ic', 'ipd.ID_ISA_CATEGORIA', '=', 'ic.ID_ISA_CATEGORIA')
            ->join('tabla_subactividades_ina as ts', 'ipd.ID_SUB_ACTIVIDAD', '=', 'ts.ID_SUB_ACTIVIDAD')
            ->whereNotNull('ipd.ID_SUB_ACTIVIDAD')
            ->where('ipd.PROY_ID', $idProyecto)
            ->where('ipd.ACTIVO', 1)
            ->select(
                'ic.CATEGORIA_SIGNIFICANCIA',
                'ic.NIVEL_SIGNIFICANCIA',
                'ts.SUBACTIVIDAD',
                'ipd.VALOR',
                'ipd.AREA',
                'ipd.PORCENTAJE_AREA'
            )
            ->get()
            ->groupBy('CATEGORIA_SIGNIFICANCIA');

        // Obtener los que NO conservan atributos del paisaje
        $noConservan = DB::table('isa_proyecto_detalle as ipd')
            ->join('isa_categoria as ic', 'ipd.ID_ISA_CATEGORIA', '=', 'ic.ID_ISA_CATEGORIA')
            ->whereNull('ipd.ID_SUB_ACTIVIDAD')
            ->where('ipd.PROY_ID', $idProyecto)
            ->where('ipd.ACTIVO', 1)
            ->select(
                'ic.CATEGORIA_SIGNIFICANCIA',
                'ic.NIVEL_SIGNIFICANCIA',
                'ipd.VALOR',
                'ipd.AREA',
                'ipd.PORCENTAJE_AREA'
            )
            ->get()
            ->groupBy('CATEGORIA_SIGNIFICANCIA');

        // Retornar como array para usar en otra función
        return [
            'conservan' => $conservan,
            'noConservan' => $noConservan
        ];

    }

    /*public function mostrarDocumentosPorProyecto($idProyecto) {

        $escenariosDocumentos = DB::table('pia_proyecto_detalle as ppd')
            ->join('tabla_documentos_escenarios_pia as tdep', 'ppd.ID_ESCENARIO', '=', 'tdep.ID_ESCENARIO')
            ->join('tabla_documentos_tecnicos_categorizacion as tdtc', 'tdep.ID_DOCAT', '=', 'tdtc.ID_DOCAT')
            ->join('tabla_aspecto_ambiental_escenario_pia as taep', 'ppd.ID_ESCENARIO', '=', 'taep.ID_ESCENARIO')
            ->join('tabla_aspecto_ambiental_pia as taap', 'taep.ID_ASAM', '=', 'taap.ID_ASAM')
            ->where('ppd.ACTIVO', 1)
            ->where('tdep.ACTIVO', 1)
            ->where('ppd.PROY_ID', $idProyecto)
            ->select(
                'ppd.ID_ESCENARIO',
                'taep.ID_ASAM',
                'taep.LETRA',
                'tdtc.NOMBRE_DOCUMENTO',
                'taap.ASPECTO_AMBIENTAL',
                'tdep.ID_DOCAT',
                DB::raw("CONCAT(taep.ID_ASAM, '-', taep.LETRA, '-',ppd.ID_ESCENARIO, '-', tdep.ID_DOCAT) as CODIGO")
            )
            ->distinct()
            ->get()
            ->groupBy('ASPECTO_AMBIENTAL');

        return $escenariosDocumentos;
    }*/


    public function mostrarDocumentosAntesGuardar($idProyecto) {

    $escenariosDocumentos = DB::table('pia_proyecto_detalle as ppd')
        ->join('tabla_documentos_escenarios_pia as tdep', 'ppd.ID_ESCENARIO', '=', 'tdep.ID_ESCENARIO')
        ->join('tabla_documentos_tecnicos_categorizacion as tdtc', 'tdep.ID_DOCAT', '=', 'tdtc.ID_DOCAT')
        ->join('tabla_aspecto_ambiental_escenario_pia as taep', 'ppd.ID_ESCENARIO', '=', 'taep.ID_ESCENARIO')
        ->join('tabla_aspecto_ambiental_pia as taap', 'taep.ID_ASAM', '=', 'taap.ID_ASAM')
        //  JOIN AGREGADO PARA CORREGIR EL ERROR 
        ->leftJoin('tabla_documentos_categorizacion as tdc', function ($join) use ($idProyecto) {
            $join->on('taep.ID_ASAM', '=', 'tdc.ID_ASAM')
                 ->where('tdc.PROY_ID', '=', $idProyecto);
        })
        // FIN DEL JOIN AGREGADO 
        ->where('ppd.ACTIVO', 1)
        ->where('tdep.ACTIVO', 1)
        ->where('ppd.PROY_ID', $idProyecto)
        ->select(
            'tdc.DOC_CAT_ID',
            'tdc.MOTIVO_ANULACION',
            'tdc.USUARIO_SOLICITO_ANULACION',
            'tdc.ID_ESTADO_DOC',
            'tdc.COMENTARIOS_USUARIO',
            'tdc.COMENTARIOS_REVISION',
            'tdc.FECHA_CARGA',
            'ppd.ID_ESCENARIO',
            'taep.ID_ASAM',
            'taep.LETRA',
            'tdtc.NOMBRE_DOCUMENTO',
            'taap.ASPECTO_AMBIENTAL',
            'tdep.ID_DOCAT',
            DB::raw("CONCAT(taep.ID_ASAM, '-', taep.LETRA, '-',ppd.ID_ESCENARIO, '-', tdep.ID_DOCAT) as CODIGO")
        )
        ->distinct()
        ->get()
        ->groupBy('ASPECTO_AMBIENTAL');

    return $escenariosDocumentos;
}


    public function mostrarDocumentosPorProyecto($idProyecto) {

    $escenariosDocumentos = DB::table('pia_proyecto_detalle as ppd')
        ->join('tabla_documentos_escenarios_pia as tdep', 'ppd.ID_ESCENARIO', '=', 'tdep.ID_ESCENARIO')
        ->join('tabla_documentos_tecnicos_categorizacion as tdtc', 'tdep.ID_DOCAT', '=', 'tdtc.ID_DOCAT')
        ->join('tabla_aspecto_ambiental_escenario_pia as taep', 'ppd.ID_ESCENARIO', '=', 'taep.ID_ESCENARIO')
        ->join('tabla_aspecto_ambiental_pia as taap', 'taep.ID_ASAM', '=', 'taap.ID_ASAM')
        
        // JOIN CON LA NUEVA TABLA DE HISTORIAL DE EXENCIONES
        // Usamos el ID_ASAM como referencia
        ->leftJoin('tabla_historial_exenciones_documentos as hist', function ($join) use ($idProyecto) {
            $join->on('taep.ID_ASAM', '=', 'hist.ID_REFERENCIA')
                 ->where('hist.PROY_ID', '=', $idProyecto)
                 ->where('hist.TIPO_DOCUMENTO', '=', 1); // 1 = Documento Técnico
        })

        ->where('ppd.ACTIVO', 1)
        ->where('tdep.ACTIVO', 1)
        ->where('ppd.PROY_ID', $idProyecto)
        ->select(
            'ppd.ID_ESCENARIO',
            'taep.ID_ASAM',
            'taep.LETRA',
            'tdtc.NOMBRE_DOCUMENTO',
            'taap.ASPECTO_AMBIENTAL',
            'tdep.ID_DOCAT',
            
            
            // CAMPOS CALCULADOS
            // El ID real del documento será NULL en esta etapa
            DB::raw('NULL as DOC_CAT_ID'), 
            DB::raw('NULL as FECHA_CARGA'),
            
            // Si hay historial, usamos su estado (6 o 7). Si no, por defecto 1 (Pendiente).
            DB::raw('COALESCE(hist.ID_ESTADO, 1) as ID_ESTADO_DOC'),
            
            'hist.MOTIVO_ANULACION',
            'hist.ID_USUARIO_SOLICITA as USUARIO_SOLICITO_ANULACION',
            'hist.OBSERVACIONES_REVISION as COMENTARIOS_REVISION',
            
            DB::raw("CONCAT(taep.ID_ASAM, '-', taep.LETRA, '-', ppd.ID_ESCENARIO, '-', tdep.ID_DOCAT) as CODIGO")
        )
        ->distinct()
        ->get()
        ->groupBy('ASPECTO_AMBIENTAL');

    return $escenariosDocumentos;
}


    public function obtenerAspectosPorProyecto($idProyecto) {

    return DB::table('pia_proyecto_detalle as ppd')
        ->join('tabla_documentos_escenarios_pia as tdep', 'ppd.ID_ESCENARIO', '=', 'tdep.ID_ESCENARIO')
        ->join('tabla_aspecto_ambiental_escenario_pia as taep', 'ppd.ID_ESCENARIO', '=', 'taep.ID_ESCENARIO')
        ->where('ppd.ACTIVO', 1)
        ->where('tdep.ACTIVO', 1)
        ->where('ppd.PROY_ID', $idProyecto)
        ->select('taep.ID_ASAM')
        ->distinct()
        ->get();
    }




    public function mostrarDocumentosDesdeCategorizacion($idEvaluacion) {
        $documentos = DB::table('tabla_documentos_categorizacion as dc')
            ->join('tabla_documentos_tecnicos_categorizacion as tdtc', 'dc.ID_DOCAT', '=', 'tdtc.ID_DOCAT')
            ->join('tabla_aspecto_ambiental_pia as taap', 'dc.ID_ASAM', '=', 'taap.ID_ASAM')
            ->where('dc.EVAL_ID', $idEvaluacion)
            ->select(
                'dc.DOC_CAT_ID',
                'dc.EVAL_ID',
                'dc.ID_ESCENARIO',
                'dc.ID_ASAM',
                'dc.LETRA',
                'dc.ID_DOCAT',
                'dc.CODIGO',
                'dc.ESTADO',
                'dc.RUTA_ARCHIVO',
                'tdtc.NOMBRE_DOCUMENTO',
                'taap.ASPECTO_AMBIENTAL'
            )
            ->get()
            ->groupBy('ASPECTO_AMBIENTAL');

        return $documentos;
    }




//Indice de la Naturaleza de la Actividad(INA)

    public function indexIna() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');

        // Actividades si existen
        $actividadesSeleccionadas = ActividadesPorProyecto::where('PROY_ID', $idProyecto)
        ->where('ACTIVO', 1)
        ->pluck('ID_SUB_ACTIVIDAD')
        ->toArray();

        // Clases INA (ID_INA) si existen
        $clasesSeleccionadas = InaProyecto::where('PROY_ID', $idProyecto)
        ->where('ACTIVO', 1)
        ->pluck('ID_INA')
        ->toArray();

        $proyecto = Proyecto::where('PROY_ID',$idProyecto)->select('RCONSTRUCCION','RPREPARACION_TERRENO')->first();
        $secciones = SeccionIna::all();

        $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('ACTIVIDADES','INA')->first();
        $seguimientoActividad = $seguimiento->ACTIVIDADES;
        $seguimientoIna = $seguimiento->INA;

        return view('ina.index_ina', compact('secciones','proyecto','actividadesSeleccionadas','clasesSeleccionadas','seguimientoActividad','seguimientoIna','idProyecto'));
    }


    public function obtenerClaseIna($subActividad) {

        $valorClase = SubActividadesClasesIna::where('ID_SUB_ACTIVIDAD', $subActividad)->select('CLASE','SUBACTIVIDAD','ID_SUB_ACTIVIDAD')->first();
        $nombreClase = TablaActividadIna::where('CLASE', $valorClase->CLASE)->select('ACTIVIDAD', 'ID_INA')->first();

        $resultados = [];

        $resultados [] = $nombreClase->ID_INA;
        $resultados [] = $valorClase->CLASE;
        $resultados [] = $nombreClase->ACTIVIDAD;
        $resultados [] = $valorClase->SUBACTIVIDAD;
        $resultados [] = $valorClase->ID_SUB_ACTIVIDAD;

        return $resultados;
    }


    public function getIdentificadorActividadesClasesIna($idSubActividad) {

        $ina = SubActividadesClasesIna::where('ID_SUB_ACTIVIDAD', $idSubActividad)->select('ID_INA')->first();

        if (!$ina) {
            return ['error' => 'ID_INA no encontrado'];
        }

       $identificadoresActividades = SubActividadesClasesIna::where('ID_INA', $ina->ID_INA)->pluck('ID_SUB_ACTIVIDAD')->toArray();

       return [
            'ID_INA' => $ina->ID_INA,
            'ID_SUB_ACTIVIDADES' => $identificadoresActividades
        ];


    }


    public function obtenerIdsClases($ina) {

        $idSubActividades = SubActividadesClasesIna::where('ID_INA', $ina)->select('ID_SUB_ACTIVIDAD')->get();
        $idSubActividadesArray = $idSubActividades->pluck('ID_SUB_ACTIVIDAD')->toArray();

        return $idSubActividadesArray;

    }

    public function obtenerIdIna($idSubActividad) {
        $idIna = SubActividadesClasesIna::where('ID_SUB_ACTIVIDAD', $idSubActividad)->select('ID_INA')->first();
        return $idIna->ID_INA;
    }


    public function getActividadesPorIna($idIna) {

        $actividadesPorIna = [];
        $subActividades = SubActividadesClasesIna::where('ID_INA', $idIna)
        ->select('ID_SUB_ACTIVIDAD')->get();

        foreach($subActividades as $subActividad) {
            $actividadesPorIna[] = $subActividad->ID_SUB_ACTIVIDAD;
        }

        return $actividadesPorIna;

    }

    //verificar valor escenario
    public function getValorEscenario($idSubActividad) {
        $valor = SubActividadesClasesIna::where('ID_SUB_ACTIVIDAD', $idSubActividad)->select('ESCENARIO')->first();
        return $valor->ESCENARIO;
    }

   /*public function guardarActividadesIna(Request $request) {

        $ids = $request->input('ids');
        $subactividadIds= $request->input('subactividadIds');
        $idProyecto = Session::get('nuevoProyectoCategorizado');

        //Guardando actividades por proyecto
        for ( $i = 0; $i < count($subactividadIds); $i++ ) {
            $actividadesPorProyecto = new ActividadesPorProyecto();
            $actividadesPorProyecto->PROY_ID = $idProyecto;
            $actividadesPorProyecto->ID_SUB_ACTIVIDAD = $subactividadIds[$i];
            $actividadesPorProyecto->ACTIVO = 1;
            $actividadesPorProyecto->save();
        }

        $actividadesInaSeleccionadas = $this->obtenerSubactividadesSeleccionadas($idProyecto);

        //Guardando clases INA
        for($i=0;$i<count($ids);$i++) {
            $inaProyecto = new InaProyecto();
            $variableControl = false;
            $actividadesPorIna = $this->getActividadesPorIna($ids[$i]);
            $interseccion = array_intersect($actividadesInaSeleccionadas, $actividadesPorIna);
            $soloValores = array_values($interseccion);


            for( $j = 0; $j < count($soloValores); $j++ ) {

                $valorEscenario = $this->getValorEscenario($soloValores[$j]);
                if($valorEscenario == 1) {
                    $variableControl = true;
                }

            }

            //verificando estado de variable de control luego del recorrido
            if($variableControl) {

                $inaProyecto->PROY_ID = $idProyecto;
                $inaProyecto->ID_INA = $ids[$i];
                $inaProyecto->INA_DIRECTO = 0;
                $inaProyecto->save();

            } else {

                $inaProyecto->PROY_ID = $idProyecto;
                $inaProyecto->ID_INA = $ids[$i];
                $inaProyecto->VALOR = $this->valorMayorInterceptado($interseccion) ;
                $inaProyecto->INA_DIRECTO = 1;
                $inaProyecto->COMPLETADO = 1;
                $inaProyecto->save();

            }

        }

        $actividadesInaSeleccionadas = TablaActividadIna::wherein('ID_INA', $ids)->select('ACTIVIDAD')->get();

        $datosSeguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('ID_SEGUIMIENTO')->first();
        $seguimientoActualizar = Seguimiento::where('ID_SEGUIMIENTO', $datosSeguimiento->ID_SEGUIMIENTO)->first();
        $seguimientoActualizar->ACTIVIDADES = 1;
        $seguimientoActualizar->save();

        return view('ina.actividades_ina_saved', compact('actividadesInaSeleccionadas'));
   }*/


   public function guardarActividadesIna(Request $request) {

    $proyecto = Proyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('RCONSTRUCCION','RPREPARACION_TERRENO')->first();
    $ids = $request->input('ids'); // IDs de INA
    $subactividadIds = $request->input('subactividadIds'); // IDs de subactividades
    $idProyecto = Session::get('nuevoProyectoCategorizado');
    $controlAnulacionIsa = false;

        if($proyecto->RCONSTRUCCION == 1 || $proyecto->RPREPARACION_TERRENO == 1) {

        $resultado = $this->comparacionConstPrep($subactividadIds);

        if($resultado == 'OK') {
                // Obtener subactividades actuales del proyecto
                    $subactividadesActuales = ActividadesPorProyecto::where('PROY_ID', $idProyecto)->get();

                    // Desactivar subactividades que ya no están
                    foreach ($subactividadesActuales as $actividad) {
                        if (!in_array($actividad->ID_SUB_ACTIVIDAD, $subactividadIds)) {
                            $actividad->ACTIVO = 0;
                            $actividad->save();
                            $controlAnulacionIsa = true;
                        }
                    }

                    // Insertar o reactivar subactividades
                    foreach ($subactividadIds as $subId) {
                        $actividad = ActividadesPorProyecto::firstOrNew([
                            'PROY_ID' => $idProyecto,
                            'ID_SUB_ACTIVIDAD' => $subId
                        ]);
                        $actividad->ACTIVO = 1;
                        $actividad->save();
                        $controlAnulacionIsa = true;
                    }

                    // Obtener subactividades activas actualizadas
                    $actividadesInaSeleccionadas = $this->obtenerSubactividadesSeleccionadas($idProyecto);

                    // Obtener INA actuales del proyecto
                    $inasActuales = InaProyecto::where('PROY_ID', $idProyecto)->get()->keyBy('ID_INA');
                    $inasProcesadas = [];

                    foreach ($ids as $idIna) {
                        $actividadesPorIna = $this->getActividadesPorIna($idIna);
                        $interseccion = array_intersect($actividadesInaSeleccionadas, $actividadesPorIna);
                        $soloValores = array_values($interseccion);

                        $variableControl = false;
                        foreach ($soloValores as $valor) {
                            if ($this->getValorEscenario($valor) == 1) {
                                $variableControl = true;
                                break;
                            }
                        }

                        $inaProyecto = InaProyecto::firstOrNew([
                            'PROY_ID' => $idProyecto,
                            'ID_INA' => $idIna
                        ]);

                        $esNuevo = !$inaProyecto->exists;
                        $yaEstabaCompletado = !$esNuevo && $inaProyecto->COMPLETADO == 1;

                        $inaProyecto->ACTIVO = 1;

                        if ($variableControl) {
                            if (!$yaEstabaCompletado) {
                                $inaProyecto->INA_DIRECTO = 0;
                                $inaProyecto->VALOR = null;
                                $inaProyecto->COMPLETADO = null;
                            }
                        } else {
                            if (!$yaEstabaCompletado) {
                                $inaProyecto->INA_DIRECTO = 1;
                                $inaProyecto->VALOR = $this->valorMayorInterceptado($interseccion);
                                $inaProyecto->COMPLETADO = 1;
                            }
                        }

                        $inaProyecto->save();
                        $controlAnulacionIsa = true;
                        $inasProcesadas[] = $idIna;
                    }

                    // Desactivar INA que ya no tienen relación con actividades activas o no vienen en el request
                    foreach ($inasActuales as $idIna => $inaProyecto) {
                        $desactivarPorFaltaDeInterseccion = false;

                        if (!in_array($idIna, $ids)) {
                            $desactivarPorFaltaDeInterseccion = true;
                        } else {
                            $actividadesPorIna = $this->getActividadesPorIna($idIna);
                            $interseccion = array_intersect($actividadesInaSeleccionadas, $actividadesPorIna);
                            if (count($interseccion) === 0) {
                                $desactivarPorFaltaDeInterseccion = true;
                            }
                        }

                        if ($desactivarPorFaltaDeInterseccion) {
                            $inaProyecto->ACTIVO = 0;
                            $inaProyecto->VALOR = 0;
                            $inaProyecto->INA_DIRECTO = 0;
                            $inaProyecto->COMPLETADO = 0;
                            $inaProyecto->save();
                        }
                    }

                    // Desactivar InaProyectoDetalle si el ID_INA ya no viene
                    InaProyectoDetalle::where('PROY_ID', $idProyecto)
                        ->whereNotIn('ID_INA', $inasProcesadas)
                        ->update(['ACTIVO' => 0]);

                    // Marcar seguimiento como completado
                    $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->first();
                    if ($seguimiento) {
                        $seguimiento->ACTIVIDADES = 1;
                        $seguimiento->save();
                    }

                    $this->resetSeguimiento($idProyecto,'ACTIVIDADES');

                    // Obtener nombres de actividades INA para mostrar
                    $actividadesInaSeleccionadas = TablaActividadIna::whereIn('ID_INA', $ids)
                        ->select('ACTIVIDAD')
                        ->get();

                    if ($controlAnulacionIsa) {
                        $this->setActivoCero();
                        $this->verificacionAnalisisIsa();
                    }

                    return view('ina.actividades_ina_saved', compact('actividadesInaSeleccionadas'));


        } else {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => $resultado
                ], 422);
        }

        } else {
              // Obtener subactividades actuales del proyecto
                $subactividadesActuales = ActividadesPorProyecto::where('PROY_ID', $idProyecto)->get();

                // Desactivar subactividades que ya no están
                foreach ($subactividadesActuales as $actividad) {
                    if (!in_array($actividad->ID_SUB_ACTIVIDAD, $subactividadIds)) {
                        $actividad->ACTIVO = 0;
                        $actividad->save();
                        $controlAnulacionIsa = true;
                    }
                }

                // Insertar o reactivar subactividades
                foreach ($subactividadIds as $subId) {
                    $actividad = ActividadesPorProyecto::firstOrNew([
                        'PROY_ID' => $idProyecto,
                        'ID_SUB_ACTIVIDAD' => $subId
                    ]);
                    $actividad->ACTIVO = 1;
                    $actividad->save();
                    $controlAnulacionIsa = true;
                }

                // Obtener subactividades activas actualizadas
                $actividadesInaSeleccionadas = $this->obtenerSubactividadesSeleccionadas($idProyecto);

                // Obtener INA actuales del proyecto
                $inasActuales = InaProyecto::where('PROY_ID', $idProyecto)->get()->keyBy('ID_INA');
                $inasProcesadas = [];

                foreach ($ids as $idIna) {
                    $actividadesPorIna = $this->getActividadesPorIna($idIna);
                    $interseccion = array_intersect($actividadesInaSeleccionadas, $actividadesPorIna);
                    $soloValores = array_values($interseccion);

                    $variableControl = false;
                    foreach ($soloValores as $valor) {
                        if ($this->getValorEscenario($valor) == 1) {
                            $variableControl = true;
                            break;
                        }
                    }

                    $inaProyecto = InaProyecto::firstOrNew([
                        'PROY_ID' => $idProyecto,
                        'ID_INA' => $idIna
                    ]);

                    $esNuevo = !$inaProyecto->exists;
                    $yaEstabaCompletado = !$esNuevo && $inaProyecto->COMPLETADO == 1;

                    $inaProyecto->ACTIVO = 1;

                    if ($variableControl) {
                        if (!$yaEstabaCompletado) {
                            $inaProyecto->INA_DIRECTO = 0;
                            $inaProyecto->VALOR = null;
                            $inaProyecto->COMPLETADO = null;
                        }
                    } else {
                        if (!$yaEstabaCompletado) {
                            $inaProyecto->INA_DIRECTO = 1;
                            $inaProyecto->VALOR = $this->valorMayorInterceptado($interseccion);
                            $inaProyecto->COMPLETADO = 1;
                        }
                    }

                    $inaProyecto->save();
                    $controlAnulacionIsa = true;
                    $inasProcesadas[] = $idIna;
                }

                // Desactivar INA que ya no tienen relación con actividades activas o no vienen en el request
                foreach ($inasActuales as $idIna => $inaProyecto) {
                    $desactivarPorFaltaDeInterseccion = false;

                    if (!in_array($idIna, $ids)) {
                        $desactivarPorFaltaDeInterseccion = true;
                    } else {
                        $actividadesPorIna = $this->getActividadesPorIna($idIna);
                        $interseccion = array_intersect($actividadesInaSeleccionadas, $actividadesPorIna);
                        if (count($interseccion) === 0) {
                            $desactivarPorFaltaDeInterseccion = true;
                        }
                    }

                    if ($desactivarPorFaltaDeInterseccion) {
                        $inaProyecto->ACTIVO = 0;
                        $inaProyecto->VALOR = 0;
                        $inaProyecto->INA_DIRECTO = 0;
                        $inaProyecto->COMPLETADO = 0;
                        $inaProyecto->save();
                    }
                }

                // Desactivar InaProyectoDetalle si el ID_INA ya no viene
                InaProyectoDetalle::where('PROY_ID', $idProyecto)
                    ->whereNotIn('ID_INA', $inasProcesadas)
                    ->update(['ACTIVO' => 0]);

                // Marcar seguimiento como completado
                $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->first();
                if ($seguimiento) {
                    $seguimiento->ACTIVIDADES = 1;
                    $seguimiento->save();
                }

                $this->resetSeguimiento($idProyecto,'ACTIVIDADES');

                // Obtener nombres de actividades INA para mostrar
                $actividadesInaSeleccionadas = TablaActividadIna::whereIn('ID_INA', $ids)
                    ->select('ACTIVIDAD')
                    ->get();

                if ($controlAnulacionIsa) {
                    $this->setActivoCero();
                    $this->verificacionAnalisisIsa();
                }

                return view('ina.actividades_ina_saved', compact('actividadesInaSeleccionadas'));


        }

    }


    public function obtenerSubActividadesConstruccion() {

     $actividadesConstruccion = SubActividadesClasesIna::where('CLASE', '4100')->pluck('ID_SUB_ACTIVIDAD')->toArray();
     return $actividadesConstruccion;

    }

    public function obtenerSubActividadesPreparacionTerreno () {

     $actividadesPreparacion = SubActividadesClasesIna::where('CLASE', '4312')->pluck('ID_SUB_ACTIVIDAD')->toArray();
     return $actividadesPreparacion;

    }

    public function compararConstruccion($valoresActividades) {
      $actividadesConstruccion = $this->obtenerSubActividadesConstruccion();

      foreach($valoresActividades as $construccion) {
        if (in_array($construccion, $actividadesConstruccion)) {
            return 1;
        }
      }

      return 0;

    }


    public function compararPreparacion($valoresActividades) {

        $actividadesPrepTerreno = $this->obtenerSubActividadesPreparacionTerreno();

        foreach($valoresActividades as $prep) {
          if (in_array($prep, $actividadesPrepTerreno)) {
              return 1;
          }
        }

        return 0;

    }

    public function comparacionConstPrep($valores) {
        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $proyecto = Proyecto::where('PROY_ID', $idProyecto)->select('RCONSTRUCCION','RPREPARACION_TERRENO')->first();

        $variableTerreno = 0;
        $variableConstruccion = 0;
        $mensaje = '';

        if ($proyecto->RCONSTRUCCION == 1) {
            $variableConstruccion = $this->compararConstruccion($valores);
        }

        if ($proyecto->RPREPARACION_TERRENO == 1) {
            $variableTerreno = $this->compararPreparacion($valores);
        }

        // Validaciones
        if ($proyecto->RCONSTRUCCION == 1 && $variableConstruccion == 0 &&
            $proyecto->RPREPARACION_TERRENO == 1 && $variableTerreno == 0) {

                $mensaje = 'Debe seleccionar al menos una actividad relacionada con Construcción y Preparación del Terreno.';

        } else {
            if ($proyecto->RCONSTRUCCION == 1 && $variableConstruccion == 0) {
                $mensaje = 'Debe seleccionar al menos una actividad relacionada con Construcción.';
            }

            if ($proyecto->RPREPARACION_TERRENO == 1 && $variableTerreno == 0) {
                $mensaje = 'Debe seleccionar al menos una actividad relacionada con Preparación del Terreno.';
            }
        }

        // Devolver mensajes como respuesta
        if ($mensaje != '') {
            return $mensaje;
        } else {

            return 'OK';
        }
}


    //Buscar valores Ina de actividades interceptadas
    public function valorMayorInterceptado($arrayInterceptados) {

        $valoresInaSubActividad = SubActividadesClasesIna::whereIn('ID_SUB_ACTIVIDAD', $arrayInterceptados)->pluck('INA');
        $valorMaximoIna = $valoresInaSubActividad->max();

        return $valorMaximoIna;

   }



   public function cargarEscenariosActividadesIna() {


        $identificadores = [] ;

        $ids = InaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ACTIVO',1)->select('ID_INA')->get();

        foreach($ids as $id){
            $identificadores[] = $id->ID_INA;
        }

        $actividadesIna = TablaActividadIna::whereIn('ID_INA', $identificadores)->select('ID_INA', 'GRUPO', 'CLASE', 'ACTIVIDAD', 'CRITERIO')
            ->addSelect(['COMPLETADO' => InaProyecto::select('COMPLETADO')
                ->whereIn('ID_INA', $identificadores)
                ->whereColumn('ina_proyecto.ID_INA', 'tabla_actividad_ina.ID_INA')
                ->where('ina_proyecto.PROY_ID', Session::get('nuevoProyectoCategorizado'))
                ->limit(1)])
            ->addSelect(['VALOR' => InaProyecto::select('VALOR')
                ->whereIn('ID_INA', $identificadores)
                ->whereColumn('ina_proyecto.ID_INA', 'tabla_actividad_ina.ID_INA')
                ->where('ina_proyecto.PROY_ID', Session::get('nuevoProyectoCategorizado'))
                ->limit(1)])
            ->addSelect(['INA_DIRECTO' => InaProyecto::select('INA_DIRECTO')
                ->whereIn('ID_INA', $identificadores)
                ->whereColumn('ina_proyecto.ID_INA', 'tabla_actividad_ina.ID_INA')
                ->where('ina_proyecto.PROY_ID', Session::get('nuevoProyectoCategorizado'))
                ->limit(1)])
            ->get();


         $this->calculoValorInaSeguimiento();

        //verificar seguimiento categorización ambiental
        $seguimiento = $this->getValoresCategorizacion(Session::get('nuevoProyectoCategorizado'));

        Log::info($seguimiento);

        $seguimientoIna = Seguimiento::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('INA')->first();
        $seguimientoIna = $seguimientoIna->INA;

        return view('ina.categoria_item_ina', compact('actividadesIna', 'seguimiento', 'seguimientoIna'));

   }


   public function obtenerEscenariosIna($idActividad) {
        $escenariosIna = TablaIndicesIna::where('ID_INA', $idActividad)->select('ID_INDICE','ID_INA','INDICE','PONDERACION')
        ->addSelect(['ACTIVO' => InaProyectoDetalle::select('ACTIVO')
           ->where('ID_INA', $idActividad)
           ->whereColumn('ina_proyecto_detalle.ID_INDICE','tabla_indices_ina.ID_INDICE')
           ->where('ina_proyecto_detalle.PROY_ID', Session::get('nuevoProyectoCategorizado'))
           ->limit(1)])
        ->get();

        Log::info($escenariosIna);

        return $escenariosIna;
   }


   public function obtenerDivisionesIna($idSeccion) {

        $divisiones = TablaActividadIna::where('ID_SECCION',$idSeccion)
        ->join('tabla_division_ina as td','td.ID_DIVISION','tabla_actividad_ina.ID_DIVISION')
        ->select('td.ID_DIVISION','td.NUM_DIVISION', 'td.NOMBRE_DIVISION')->distinct()->get();

        return $divisiones;

   }


   public function obtenerClasesIna($idDivision) {

        $clases = TablaActividadIna::where('ID_DIVISION',$idDivision)
        ->select('ID_INA','CLASE','ACTIVIDAD','DESCRIPCION')->get();

        return $clases;

   }


   public function obtenerSubActividadesIna($idIna) {
       $subActividades = SubActividadesClasesIna::where('ID_INA', $idIna)
       ->select('ID_SUB_ACTIVIDAD','ID_INA','CLASE','SUBACTIVIDAD', 'ID_CATEGORIA_CLASE_ACTIVIDAD')->get();

       return $subActividades;

   }

   public function obtenerSubActividadesInaPorNombreOClase($terminoBusqueda) {
    Log::info($terminoBusqueda);
       $subActividades = SubActividadesClasesIna::where('SUBACTIVIDAD', 'LIKE', "%{$terminoBusqueda}%")
          ->orWhere('CLASE', 'LIKE', "%{$terminoBusqueda}%")
          ->select('ID_SUB_ACTIVIDAD', 'ID_INA', 'CLASE', 'SUBACTIVIDAD', 'ID_CATEGORIA_CLASE_ACTIVIDAD')
          ->get();
      return $subActividades;
   }

   public function calculoValorInaSeguimiento() {

        $valoresIna = [];
        $inaPonderacionProyecto = InaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('VALOR')->get();

        foreach ($inaPonderacionProyecto as $ponderacion) {
            $valoresIna[] = $ponderacion->VALOR;
        }

        $valorInaProyecto = max($valoresIna);

        //actualizar valor ina en tabla seguimiento categorización
        $categorizacion = CategorizacionPorProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
        $categorizacion->valorINA = $valorInaProyecto;
        $categorizacion->save();

        return $valorInaProyecto;

   }


   public function guardarEscenariosIna(Request $request) {
           //escenarios marcados
            $escenarios = $request->input('escenarios');

            $idIna = $request->input('id');

            //encontrando escenarios guardados en detalle
            $escenariosGuardados = InaProyectoDetalle::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ID_INA', $idIna)->select('ID_INDICE')->get();
            $listadoEscenariosGuardados = [];
            $listadoEscenariosDesactivar = [];


            foreach($escenariosGuardados as $escenario) {
                $listadoEscenariosGuardados[] = $escenario->ID_INDICE;
            }

            Log::info($listadoEscenariosGuardados);


            //buscando escenarios a desactivar

            for($i=0;$i<count($listadoEscenariosGuardados);$i++) {
                   if(!in_array($listadoEscenariosGuardados[$i], $escenarios)) {
                         $listadoEscenariosDesactivar[] = $listadoEscenariosGuardados[$i];
                   }
            }

            Log::info($listadoEscenariosDesactivar);



             //guardando nuevos escenarios si existen
            for($i=0;$i<count($escenarios);$i++) {

                if(!in_array($escenarios[$i], $listadoEscenariosGuardados)) {

                    $inaProyectoDetalle = new InaProyectoDetalle();
                    $ponderacion = TablaIndicesIna::where('ID_INDICE', $escenarios[$i])->select('PONDERACION')->first();
                    $inaProyectoDetalle->PROY_ID = Session::get('nuevoProyectoCategorizado');
                    $inaProyectoDetalle->ID_INA = $idIna;
                    $inaProyectoDetalle->ID_INDICE = $escenarios[$i];
                    $inaProyectoDetalle->PONDERACION = $ponderacion->PONDERACION;
                    $inaProyectoDetalle->save();
                } else {

                    $inaProyectoDetalleActivar = InaProyectoDetalle::where('ID_INDICE', $escenarios[$i])->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                    $inaProyectoDetalleActivar->ACTIVO = 1;
                    $inaProyectoDetalleActivar->save();

                }
            }


            //Desactivando escenarios modificados

            for($i=0;$i<count($listadoEscenariosDesactivar);$i++) {

                $inaProyectoDetalle = InaProyectoDetalle::where('ID_INDICE', $listadoEscenariosDesactivar[$i])->where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
                $inaProyectoDetalle->ACTIVO = 0;
                $inaProyectoDetalle->save();

            }


            $ponderaciones = [];
            $escenario = InaProyectoDetalle::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ID_INA', $idIna)->where('ACTIVO',1)->select('PONDERACION')->get();

            foreach ($escenario as $detalle) {
                $ponderaciones[] = $detalle->PONDERACION;
            }

            $ponderacionMayorEscenario = max($ponderaciones);

            $actividadesIna = InaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ID_INA', $idIna)->first();

            $actividadesIna->VALOR = $ponderacionMayorEscenario;
            $actividadesIna->COMPLETADO = 1;
            $actividadesIna->save();

           /* $valoresIna = [];
            $inaPonderacionProyecto = InaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->select('VALOR')->get();

            foreach ($inaPonderacionProyecto as $ponderacion) {
                $valoresIna[] = $ponderacion->VALOR;
            }

            $valorInaProyecto = max($valoresIna);

            //actualizar valor ina en tabla seguimiento categorización
            $categorizacion = CategorizacionPorProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->first();
            $categorizacion->valorINA = $valorInaProyecto;
            $categorizacion->save(); */

            $valorInaProyecto = $this->calculoValorInaSeguimiento();

            //verificar y actualizar valor ISA
            $valorIsaVerificado = $this->verificacionAnalisisIsa();

            $valoresObtenidos = [];
            $valoresObtenidos[0] = $valorIsaVerificado;
            $valoresObtenidos[1] = $valorInaProyecto;


            return $valoresObtenidos;

    }


    public function validarActividadesIna() {

        $datosCompletados = InaProyecto::where('PROY_ID', Session::get('nuevoProyectoCategorizado'))->where('ACTIVO',1)->select('COMPLETADO')->get();
        $actividadesCompletadas = [];
        $valorBuscado = 0;

        foreach($datosCompletados as $completado){

            $actividadesCompletadas[] = $completado->COMPLETADO;

        }

        Log::info($actividadesCompletadas);

        if (in_array($valorBuscado, $actividadesCompletadas)) {
            return 0;
        } else {
            return 1;
        }

    }


    //METODOS CALCULOS GENERALES

    public function calcularPiaFinal($idProyecto) {

         $sumatoria = $this->calcularPiaAcumulado($idProyecto);
         $calculoPia = $this->calcularPia($sumatoria);

        return intval($calculoPia);

    }

    public function resetSeguimiento($idProyecto,$proceso) {
        $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->first();

        switch( $proceso ) {
            case 'GENERALES':
                $seguimiento->ACTIVIDADES = 0;
                $seguimiento->INA= 0;
                $seguimiento->PIA = 0;
                $seguimiento->save();
            break;
            case 'ACTIVIDADES':
                $seguimiento->INA = 0;
                $seguimiento->PIA = 0;
                $seguimiento->save();
            break;
            case 'PIA':
                $seguimiento->PIA = 0;
                $seguimiento->save();
            break;

        }
    }


    public function calcularPiaAcumulado($idProyecto) {

        $valoresPiaCalcular = [];
        $valoresPia = PiaProyecto::where('PROY_ID', $idProyecto)->select('VALOR')->get();

        foreach($valoresPia as $piaValor) {

            $valoresPiaCalcular[] = $piaValor->VALOR;

        }

        $sumatoria = array_sum($valoresPiaCalcular);

        return $sumatoria;


    }

   /* public function calcularIsaFinal($idProyecto) {

            $actividadesIsa = IsaProyectoDetalle::where('PROY_ID', $idProyecto)->where('ACTIVO',1)->select('VALOR')->get();

            $valoresIsa= [];

            foreach($actividadesIsa as $actividad){

                $valoresIsa[] = $actividad->VALOR;
            }

            $valorIsaProyecto = max($valoresIsa);

        return  intval($valorIsaProyecto);

    }*/

    //calculo de ISA-FINAL tomando en cuenta el porcentaje de áreas//
    public function calcularIsaFinal($idProyecto) {

        $valoresIsa = IsaProyectoDetalle::where('PROY_ID', $idProyecto)->where('ACTIVO', 1)->pluck('PORCENTAJE_AREA')->toArray();

        if (empty($valoresIsa)) {
            return 0.0;
        }

        $valorMayor = max($valoresIsa);
        $filasConPorcentajeEncontrado = IsaProyectoDetalle::where('PROY_ID', $idProyecto)->where('PORCENTAJE_AREA', $valorMayor)->pluck('VALOR')->toArray();

        if (empty($filasConPorcentajeEncontrado)) {
            return 0.0;
        }

        $valorIsaProyecto = max($filasConPorcentajeEncontrado);

        return intval($valorIsaProyecto);


    }

    public function calcularInaFinal($idProyecto) {

            $valoresInaCalcular = [];
            $valoresIna = InaProyecto::where('PROY_ID', $idProyecto)->where('ACTIVO',1)->select('VALOR')->get();

            if(empty($valoresIna)) {

                return 0;

            } else {

                foreach($valoresIna as $valores) {
                    $valoresInaCalcular [] = $valores->VALOR;
                }

                $valorInaProyecto= max($valoresInaCalcular);

                return intval($valorInaProyecto);
            }

    }


    public function calcularCategorizacionFinal($ria) {

        if($ria >= 3 && $ria <= 5) {
            $categorizacion = "N1";
        }elseif($ria >= 6 && $ria <= 8) {
            $categorizacion = "N2";
        } else {

            $categorizacion = "N3";
        }

      return $categorizacion;

    }


    public function obtenerActividadesInaSeleccionadas($idProyecto) {

        $idsIna = [];
        $actividadesIna = InaProyecto::where('PROY_ID', $idProyecto)->where('ACTIVO',1)->select('ID_INA')->get();

        foreach($actividadesIna as $actividad){
            $idsIna[] = $actividad->ID_INA;
        }

        $actividadesInaSeleccionadas = TablaActividadIna::wherein('ID_INA', $idsIna)->select('ACTIVIDAD')->get();

        return $actividadesInaSeleccionadas;
    }

    public function obtenerSubActividadesSeleccinadas($idProyecto) {

        $idsSub = [];
        $subActividades = ActividadesPorProyecto::where('PROY_ID', $idProyecto)->where('ACTIVO',1)->select('ID_SUB_ACTIVIDAD')->get();

        foreach($subActividades as $actividad){
            $idsSub[] = $actividad->ID_SUB_ACTIVIDAD;
        }

        $actividadesInaSeleccionadas = SubActividadesClasesIna::wherein('ID_SUB_ACTIVIDAD', $idsSub)->select('SUBACTIVIDAD')->get();

        return $actividadesInaSeleccionadas;
    }



    /*public function obtenerActividadesIsa($idProyecto) {

        $identificadores = IsaProyectoDetalle::where('PROY_ID', $idProyecto)->where('ACTIVO',1)->select('ID_ISA_CATEGORIA')->get();
        $identificadoresCategorias = [];
        foreach($identificadores as $elemento) {

            $identificadoresCategorias[] = $elemento->ID_ISA_CATEGORIA;

        }

        $categoriasIsa = IsaCategoria::wherein('ID_ISA_CATEGORIA', $identificadoresCategorias)->select('CATEGORIA_SIGNIFICANCIA')->get();

        return $categoriasIsa;
    }*/


    public function obtenerActividadesIsa($idProyecto) {
    // Obtener todos los detalles activos del proyecto con los campos necesarios
    $detalles = IsaProyectoDetalle::where('PROY_ID', $idProyecto)
    ->where('ACTIVO', 1)
    ->select('ID_ISA_CATEGORIA', 'PORCENTAJE_AREA')
    ->distinct()
    ->get();

    $categorias = [];

    foreach ($detalles as $detalle) {
        // Buscar la categoría relacionada
        $categoria = IsaCategoria::where('ID_ISA_CATEGORIA', $detalle->ID_ISA_CATEGORIA)
            ->select('CATEGORIA_SIGNIFICANCIA')
            ->first();

        if ($categoria) {
            $categorias[] = [
                'categoria' => $categoria->CATEGORIA_SIGNIFICANCIA,
                'porcentaje' => $detalle->PORCENTAJE_AREA,
            ];
        }
    }

    return $categorias;
}


    //MANEJADOR DE PROYECTOS

    public function ViewProyectosCategorizacion() {

        $Proyectos = self::getProyectos()->get();

        return view('generalesCategorizacion.indexcategorizacion', compact('Proyectos'));

    }


    public function getProyectos() {

        $info = Proyecto::where('proyecto.USUA_ID', Session::get('User')->USUA_ID)->where('CATEGORIZACION', 1)
            ->join('municipio', 'proyecto.MUNI_ID', 'municipio.MUNI_ID')
            ->join('tabla_seguimiento_proyecto_categorizacion as tspc' , 'proyecto.PROY_ID', 'tspc.PROY_ID')
            ->join('titular', 'proyecto.TITU_ID', 'titular.TITU_ID')
            ->join('estado_proyecto', 'proyecto.ESTP_ID', 'estado_proyecto.ESTP_ID')
            ->join('actividad', 'proyecto.ACTI_ID', 'actividad.ACTI_ID')
            ->select('proyecto.*', 'municipio.*', 'tspc.*', 'titular.*','actividad.*','estado_proyecto.*');

       return $info;

    }


    public function FormDatosGeneralesCategorizacion($proceso, $idProyecto= 0) {
        //proceso 1 = nuevo proyecto
        //proceso 2 = editar datos proyecto
        //proceso 3 = Modificación de proyectos con permiso ambiental
        //accion = 1 ->nuevo Proyecto
        //acccion = 2 -> Modificación de proyecto

        switch ($proceso) {
            case 1:
                $Departamentos = MetodosGenerales::GetDepartamentosCate();
                $catalogoN3= CatalogoExpresoN3::all();
                $emailUsuario= Session::get('User')->USUA_ID;
                $formulario = 'generalesCategorizacion.form_datosGeneralesCategorizacion';
                $titulo = "Crear Proyecto";
                $boton = "Guardar";
                $accion = 1;

                $seguimiento = new \stdClass();
                $seguimiento->GENERALES = 0;
                $seguimiento->ACTIVIDADES = 0;
                $seguimiento->INA = 0;

                return view('generalesCategorizacion.categorizacion', compact('Departamentos', 'formulario', 'titulo', 'proceso', 'boton', 'accion', 'catalogoN3','seguimiento'));
                break;
            case 2 :
                $informacionProyecto= Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
                $formulario = 'generalesCategorizacion.form_datosGeneralesCategorizacionEditar';
                $titulo = "Editar Proyecto";
                $boton = "Editar";
                $Departamentos = MetodosGenerales::GetDepartamentosCate();
                $catalogoN3= CatalogoExpresoN3::all();
                $Municipio= Municipio::where('MUNI_ID', $informacionProyecto->MUNI_ID)->select('municipio.*')->first();
                $accion = 2;
                $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();


                return view('generalesCategorizacion.categorizacion', compact('informacionProyecto','catalogoN3','seguimiento','formulario', 'proceso', 'titulo', 'Departamentos', 'boton', 'Municipio', 'accion'));
                break;
            case 3:

                $informacionProyecto= Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
                $formulario = 'generalesCategorizacion.form_datosGeneralesCategorizacionModificar';
                $titulo = "Modificación de proyecto con permiso ambiental";
                $boton = "Guardar modificación";
                $Departamentos = MetodosGenerales::GetDepartamentosCate();
                $catalogoN3= CatalogoExpresoN3::all();
                $Municipio= Municipio::where('MUNI_ID', $informacionProyecto->MUNI_ID)->select('municipio.*')->first();
                $accion = 3;
                //$seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();

                $seguimiento = new \stdClass();
                $seguimiento->GENERALES = 0;
                $seguimiento->ACTIVIDADES = 0;
                $seguimiento->INA = 0;

                return view('generalesCategorizacion.categorizacion', compact('informacionProyecto','catalogoN3','seguimiento','formulario', 'proceso', 'titulo', 'Departamentos', 'boton', 'Municipio', 'accion'));

                break;
        }


        if($proceso == 1) {
                $Departamentos = MetodosGenerales::GetDepartamentosCate();
                $catalogoN3= CatalogoExpresoN3::all();
                $emailUsuario= Session::get('User')->USUA_ID;
                $formulario = 'generalesCategorizacion.form_datosGeneralesCategorizacion';
                $titulo = "Crear Proyecto";
                $boton = "Guardar";
                $accion = 1;

                $seguimiento = new \stdClass();
                $seguimiento->GENERALES = 0;
                $seguimiento->ACTIVIDADES = 0;
                $seguimiento->INA = 0;

                return view('generalesCategorizacion.categorizacion', compact('Departamentos', 'formulario', 'titulo', 'proceso', 'boton', 'accion', 'catalogoN3','seguimiento'));

        } else {

                $informacionProyecto= Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
                $formulario = 'generalesCategorizacion.form_datosGeneralesCategorizacionEditar';
                $titulo = "Editar Proyecto";
                $boton = "Editar";
                $Departamentos = MetodosGenerales::GetDepartamentosCate();
                $catalogoN3= CatalogoExpresoN3::all();
                $Municipio= Municipio::where('MUNI_ID', $informacionProyecto->MUNI_ID)->select('municipio.*')->first();
                $accion = 2;
                $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();


                return view('generalesCategorizacion.categorizacion', compact('informacionProyecto','catalogoN3','seguimiento','formulario', 'proceso', 'titulo', 'Departamentos', 'boton', 'Municipio', 'accion'));

        }


    }


    public function obtenerTitularesPorUsuario($idProyecto) {

        if($idProyecto != 0) {
            Session::put('nuevoProyectoCategorizado', $idProyecto);
        }

        $Titulares = Titular::where('USUA_CREACION', Session::get('User')->USUA_ID)->where('TITE_ID', 2)->select('titular.*')->get();

        return view('generalesCategorizacion.modal-titular', compact('Titulares'));

    }


    public function guardarTitularProyecto(Request $request) {

        //ACTUALIZANDO PROYECTO
        $idProyecto = Session::get('nuevoProyectoCategorizado');
        $proyectoActualizar = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();

        $categoria = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('CATE_ID')->first();
        $categoriaGuardar = $categoria->CATE_ID;

        if($proyectoActualizar->PROY_IDMODF != null) {

            //buscamos proyecto anterior
            $proyectoAnterior = Proyecto::where('PROY_ID', $proyectoActualizar->PROY_IDMODF)->select('proyecto.*')->first();
            $titular = $request->input('titular');
            $proyectoActualizar->TITU_ID = $titular;
            $proyectoActualizar->CATE_ID = 5;
            $proyectoActualizar->PROY_INICIALIDENTIFICADOR = $proyectoAnterior->PROY_INICIALIDENTIFICADOR;
            $proyectoActualizar->PROY_IDENTIFICADOR = $proyectoAnterior->PROY_IDENTIFICADOR;
            $proyectoActualizar->PROY_ANIOIDENTIFICADOR = $proyectoAnterior->PROY_ANIOIDENTIFICADOR;
            $proyectoActualizar->CATEGORIZACION = 1;
            $proyectoActualizar->PROY_ACTIVO = 1;

            if($categoriaGuardar == 1) {
                $proyectoActualizar->ACTI_ID = 100;
                $proyectoActualizar->ESTP_ID = 6;
            } else {
               $proyectoActualizar->ACTI_ID = 97;
               $proyectoActualizar->ESTP_ID = 7;
            }


            $proyectoActualizar->SECT_ID = 125; //nuevo sector agregado para categorizacion
            $proyectoActualizar->save();

            //GENERAR EVALUACION  Y DOCUMENTOS
            DB::beginTransaction();

            try {

                $evaluacion = DB::table('evaluacion')->insertGetId([
                    'PROY_ID' => $idProyecto,
                    'CATE_ID' => 5,
                    'EVAL_FECHACATEGORIZACION' => now()->toDateTimeString(),
                    'ACTI_ID' => 93,
                    'EVAL_ACTIVO' => 1,
                ]);


                //AGREGANDO DOCUMENTACION TÉCNICA
                $aspectosDocumentos = $this->obtenerAspectosPorProyecto($idProyecto);

                foreach ($aspectosDocumentos as $aspecto) {
                        DocumentoCategorizacion::create([
                            'PROY_ID' => $idProyecto,
                            'EVAL_ID' => $evaluacion,
                            'ID_ASAM' => $aspecto->ID_ASAM,
                            'ID_ESTADO_DOC' => 1,
                            'URL_DOCUMENTO' => null
                        ]);

                }

                //generando requisitos técnicos si aplica
               $this->requisitosDocumentosCategorizacion($categoriaGuardar,$evaluacion,$idProyecto);



                //return redirect()->back()->with('success', 'Evaluación y documentos creados correctamente.');
                //Modificando seguimiento proyecto
                $actualizandoSeguimiento = Seguimiento::where('PROY_ID', $idProyecto)->first();
                $actualizandoSeguimiento->ASIGNACION_TITULAR = 1;
                $actualizandoSeguimiento->save();

                DB::commit();

                return $this->ViewProyectosCategorizacion();

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Error al guardar: ' . $e->getMessage());
            }

        } else {

            $categoria = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('CATE_ID')->first();
            $categoriaGuardar = $categoria->CATE_ID;
            $titular = $request->input('titular');
            $proyectoActualizar->TITU_ID = $titular;
            $proyectoActualizar->CATE_ID = $categoriaGuardar;
            $proyectoActualizar->CATEGORIZACION = 1;
            $proyectoActualizar->PROY_ACTIVO = 1;

            if($categoriaGuardar == 1) {
                $proyectoActualizar->ACTI_ID = 100;
                $proyectoActualizar->ESTP_ID = 6;
            } else {
               $proyectoActualizar->ACTI_ID = 97;
               $proyectoActualizar->ESTP_ID = 7;
            }

            $proyectoActualizar->SECT_ID = 125; //nuevo sector agregado para categorizacion
            $proyectoActualizar->save();

            //CATEGORIZACIONPOR PROYECTO



            //GENERAR EVALUACION  Y DOCUMENTOS
            DB::beginTransaction();

            try {

                $evaluacion = DB::table('evaluacion')->insertGetId([
                    'PROY_ID' => $idProyecto,
                    'CATE_ID' => $categoriaGuardar,
                    'EVAL_FECHACATEGORIZACION' => now()->toDateTimeString(),
                    'ACTI_ID' => 93,
                    'EVAL_ACTIVO' => 1,
                ]);

                //AGREGANDO DOCUMENTACION TÉCNICA
                $aspectosDocumentos = $this->obtenerAspectosPorProyecto($idProyecto);

                foreach ($aspectosDocumentos as $aspecto) {
                        DocumentoCategorizacion::create([
                            'PROY_ID' => $idProyecto,
                            'EVAL_ID' => $evaluacion,
                            'ID_ASAM' => $aspecto->ID_ASAM,
                            'ID_ESTADO_DOC' => 1,
                            'URL_DOCUMENTO' => null
                        ]);

                }
                //generando requisitos técnicos si aplica
               $this->requisitosDocumentosCategorizacion($categoriaGuardar,$evaluacion,$idProyecto);


                //OBTENER NFA PARA NUEVO PROYECTO
                DB::statement('CALL sea.asignar_identificador_proyecto(?)', [$idProyecto]);

                DB::commit();

                //return redirect()->back()->with('success', 'Evaluación y documentos creados correctamente.');
                //Modificando seguimiento proyecto
                $actualizandoSeguimiento = Seguimiento::where('PROY_ID', $idProyecto)->first();
                $actualizandoSeguimiento->ASIGNACION_TITULAR = 1;
                $actualizandoSeguimiento->save();

                return $this->ViewProyectosCategorizacion();

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Error al guardar: ' . $e->getMessage());
            }

        }

    }

    //generar requisitos de documentacion legal, factibilidades y estudio de impacto ambiental

    public function requisitosDocumentosCategorizacion($categoria,$evaluacion,$proyecto) {

            switch($categoria) {
                case 1:
                    break;
                case 7;
                    $documentos = [1,2];
                    foreach($documentos as $tipodoc) {
                        RequisitosDocumentosCategorizacion::create([
                            'PROY_ID' => $proyecto,
                            'EVAL_ID' => $evaluacion,
                            'ID_ESTADO_DOC' => 1,
                            'ID_TIPO_DOC_CATE' => $tipodoc
                        ]);
                    }
                    break;

                case 3;
                $documentos = [1,2,3];
                    foreach($documentos as $tipodoc) {
                        RequisitosDocumentosCategorizacion::create([
                            'PROY_ID' => $proyecto,
                            'EVAL_ID' => $evaluacion,
                            'ID_ESTADO_DOC' => 1,
                            'ID_TIPO_DOC_CATE' => $tipodoc
                        ]);
                    }
                    break;
            }

    }


    private function GuardarReponseVIGEA($request, $identificadorAnalisis) {
        try {
            if(!Session::has('ResponseVIGEA')) {
                $this->GetAnalisisVigea($request->pathsvigea);
            }

            $ResponseVIGEA = Session::get('ResponseVIGEA');
            $datos = [];

            foreach ($ResponseVIGEA['CategoryFolder']['Category'] as $Item) {

                $Name = $Item['name'];
                foreach ($Item['Question'] as $Info) {

                    if ($Info != null) {
                        $datos[] = ['LAYER_TYPE' => $Name, 'ID' => $Info['id'], 'QUESTION_TEXT' => $Info['questionText'],
                        'ANSWER' => $Info['answer'], 'LAYER_NAME' => $Info['layerName'], 'DIST_VAL' => $Info['distVal'],
                        'DIST_UNITS' => $Info['distUnits'], 'ATT_FIELD' => $Info['attField'], 'PHYSICAL_TYPE' => $Info['physicalType'],
                         'MXD_LAYER_NAME' => $Info['mxdLayerName'], 'UNIQUE_ID' => $Info['uniqueId'], 'ID_TMP' => $identificadorAnalisis];
                    }
                }
            }

            TablaAnalisis::insert($datos);
        } catch (Exception $ex) { }
    }


    public function GetAnalisisVigea($Coordenadas, $Tipo = 'POINT') {

        $ClaseMetodos = new MetodosGenerales();
        $NumeroPreguntas = 0;

        $UrlVigeaAnalisis = $this->baseUrlVIGEA . "$Coordenadas&type=$Tipo&f=json";

        $data = file_get_contents($UrlVigeaAnalisis);
        $response = json_decode($data, true);
        Session::put('ResponseVIGEA', $response);
        return view('tablas.vigea_response', ['obj' => $response, 'UrlVigeaAnalisis' => $UrlVigeaAnalisis, 'NumeroPreguntas' => $NumeroPreguntas, 'ClaseMetodos' => $ClaseMetodos]);
    }


    //documentacion técnica
    public function subirDocumento(Request $request) {
     $idProyecto = Session::get('nuevoProyectoCategorizado');

     switch ($request->tipo) {

        case 1:
            $documentoGuardar = DocumentoCategorizacion::where('ID_ASAM',$request->identificador)->where('PROY_ID',$idProyecto)->select('tabla_documentos_categorizacion.*')->first();
            $documentoGuardar->ID_ESTADO_DOC = 2;
            $rutaArchivo = SaveDoc($request->archivo,$idProyecto, 'DOCUMENTO_ASPECTO');
            $documentoGuardar->RUTA_ARCHIVO = $rutaArchivo;
            $documentoGuardar->FECHA_CARGA = now()->toDateTimeString();
            $documentoGuardar->COMENTARIOS_USUARIO = $request->comentario;
            $documentoGuardar->USUARIO_CARGA = Session::get('User')->USUA_ID;

            $documentoGuardar->save();
            $this->habilitarPresentarDocumentacion($idProyecto);
            return $this->obtenerRai($idProyecto);

          break;
        case 2:
            $documentoGuardar = RequisitosDocumentosCategorizacion::where('ID_TIPO_DOC_CATE',$request->identificador)->where('PROY_ID',$idProyecto)->select('tabla_requisitos_documentos_categorizacion.*')->first();
            $documentoGuardar->ID_ESTADO_DOC = 2;
            $rutaArchivo = SaveDoc($request->archivo,$idProyecto,'DOCUMENTO_REQUISITO');
            $documentoGuardar->RUTA_ARCHIVO = $rutaArchivo;
            $documentoGuardar->FECHA_CARGA = now()->toDateTimeString();
            $documentoGuardar->COMENTARIOS_USUARIO = $request->comentario;
            $documentoGuardar->USUARIO_CARGA = Session::get('User')->USUA_ID;
            $documentoGuardar->save();
            $this->habilitarPresentarDocumentacion($idProyecto);
            return $this->obtenerRai($idProyecto);
            break;
        case 3:
            $documentoGuardar = RequisitosDocumentosCategorizacion::where('ID_TIPO_DOC_CATE',$request->identificador)->where('PROY_ID',$idProyecto)->select('tabla_requisitos_documentos_categorizacion.*')->first();
            $documentoGuardar->ID_ESTADO_DOC = 2;
            $rutaArchivo = SaveDoc($request->archivo,$idProyecto,'DOCUMENTO_ESTUDIO');
            $documentoGuardar->RUTA_ARCHIVO = $rutaArchivo;
            $documentoGuardar->FECHA_CARGA = now()->toDateTimeString();
            $documentoGuardar->COMENTARIOS_USUARIO = $request->comentario;
            $documentoGuardar->USUARIO_CARGA = Session::get('User')->USUA_ID;
            $documentoGuardar->save();
            $this->habilitarPresentarDocumentacion($idProyecto);
            return $this->obtenerRai($idProyecto);
            break;
        }
    }

    //metodo para visualizarDocumentacion
    public function showDocument($identificador,$tipo) {
        $idProyecto = Session::get('nuevoProyectoCategorizado');
        switch ($tipo) {
            case 1:
                $documento = DocumentoCategorizacion::where('ID_ASAM',$identificador)->where('PROY_ID',$idProyecto)->first();
                $objectName = "PROYECTOS" . $documento->RUTA_ARCHIVO;
                $url = obtenerDocumentoBucketGoogle($objectName);
                return redirect()->away($url);
            case 2:
                $documento = RequisitosDocumentosCategorizacion::where('ID_TIPO_DOC_CATE',$identificador)->where('PROY_ID',$idProyecto)->first();
                $objectName = "PROYECTOS" . $documento->RUTA_ARCHIVO;
                $url = obtenerDocumentoBucketGoogle($objectName);
                return redirect()->away($url);
            break;

        }

    }

 //verificamos estado de documentos para habilitar botón de presentar documentación
    public function verificarEstadoDocumentos($idProyecto) {

        $estadoIncorrecto1 = DB::table('tabla_documentos_categorizacion')
            ->where('PROY_ID', $idProyecto)
            ->where('ID_ESTADO_DOC', '!=', 2)
            ->exists();

        $estadoIncorrecto2 = DB::table('tabla_requisitos_documentos_categorizacion')
            ->where('PROY_ID', $idProyecto)
            ->where('ID_ESTADO_DOC', '!=', 2)
            ->exists();

        return ($estadoIncorrecto1 || $estadoIncorrecto2) ? 1 : 0;

    }

    public function habilitarPresentarDocumentacion($idProyecto) {

        $habilitar = $this->verificarEstadoDocumentos($idProyecto);
        if($habilitar == 0) {
            $seguimiento = Seguimiento::where('PROY_ID', $idProyecto)->select('tabla_seguimiento_proyecto_categorizacion.*')->first();
            $seguimiento->PRESENTAR_INFORMACION =1;
            $seguimiento->save();
        }
    }

    public function presentarDocumentacion() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');
        //actualizamos el estado de todos los documentos a enviado
        $this->actualizarEstadoAEnviado($idProyecto);

        //actualizar estado del proyecto
        $proyecto = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
        $proyecto->ESTP_ID = 3;
        $proyecto->ACTI_ID = 98;
        $proyecto->save();

        //actualizar evaluacion
        $evaluacion = Evaluacion::where('PROY_ID', $idProyecto)->where('EVAL_ACTIVO', 1)->select('evaluacion.*')->first();
        $evaluacion->ACTI_ID = 98;
        $evaluacion->save();


        //retornando a vista principal de proyectos
        return $this->ViewProyectosCategorizacion();

    }

    public function actualizarEstadoAEnviado($idProyecto) {

        $documentos = DB::table('tabla_documentos_categorizacion')
            ->where('PROY_ID', $idProyecto)
            ->whereIn('ID_ESTADO_DOC', [2])
            ->pluck('DOC_CAT_ID');

        if ($documentos->isNotEmpty()) {
            DB::table('tabla_documentos_categorizacion')
                ->whereIn('DOC_CAT_ID', $documentos)
                ->update(['ID_ESTADO_DOC' => 3]);
        }


        $requisitos = DB::table('tabla_requisitos_documentos_categorizacion')
            ->where('PROY_ID', $idProyecto)
            ->whereIn('ID_ESTADO_DOC', [2])
            ->pluck('ID_REQ_DOC_CATE');

        if ($requisitos->isNotEmpty()) {
            DB::table('tabla_requisitos_documentos_categorizacion')
                ->whereIn('ID_REQ_DOC_CATE', $requisitos)
                ->update(['ID_ESTADO_DOC' => 3]);
        }

    }


    public function exportarPDF() {

        $idProyecto = Session::get('nuevoProyectoCategorizado');

        $datosGenerales = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
        $municipio = Municipio::where('MUNI_ID',$datosGenerales->MUNI_ID)->select('MUNI_NOMBRE','DEPA_ID')->first();
        $departamento = Departamento::where('DEPA_ID', $municipio->DEPA_ID)->select('DEPA_NOMBRE')->first();

        $actividadesInaSeleccionadas = $this->obtenerActividadesInaSeleccionadas($idProyecto);
        $subActividadesGuardadas = $this->obtenerSubActividadesSeleccinadas($idProyecto);
        $documentosTecnicos = $this->mostrarDocumentosPorProyecto($idProyecto);
        $detalleIna = $this->obtenerIndicesPorInaDetalle($idProyecto);
        $detallePia = $this->obtenerIndicesPorPiaDetalle($idProyecto);
        $detalleIsa = $this->obtenerIndicesPorIsaDetalle($idProyecto);
        $categoriasIsa = $this->obtenerActividadesIsa($idProyecto);
        $conservanIsa = $detalleIsa['conservan'];
        $noConservanIsa = $detalleIsa['noConservan'];
        $requisitosLegalesFactibilidades = $this->obtenerRequisitosDocumentos($idProyecto, 0);
        $estudioImpactoAmbiental = $this->obtenerRequisitosDocumentos($idProyecto, 1);

        $inaProyecto = $this->calcularInaFinal($idProyecto);
        $piaProyecto = $this->calcularPiaFinal($idProyecto);
        $isaProyecto = $this->calcularIsaFinal($idProyecto);

        $ria = $inaProyecto + $piaProyecto + $isaProyecto;

        $categorizacion = $this->calcularCategorizacionFinal($ria);
        $titular = Titular::where('TITU_ID', $datosGenerales->TITU_ID)->select('titular.*')->first();

        $seguimientoProyecto = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('CATE_ID')->first();

        //desarrollo de desición

        $reporte = "";
        switch($seguimientoProyecto->CATE_ID) {

            case 1:
                $reporte = "rai.reporteN1";
            break;
            case 7:
                $reporte = "rai.reporteN2";
            break;
            case 3:
                $reporte = "rai.reporteN3";
            break;

        }

        $pdf = PDF::loadView($reporte, compact('datosGenerales','titular','requisitosLegalesFactibilidades','estudioImpactoAmbiental','inaProyecto','ria','piaProyecto','isaProyecto','categorizacion','municipio','departamento', 'actividadesInaSeleccionadas', 'subActividadesGuardadas', 'documentosTecnicos', 'detalleIna', 'detallePia', 'conservanIsa', 'noConservanIsa','categoriasIsa'))->setPaper('letter', 'portrait');

        // Obtener instancia DomPDF y renderizar
            $dompdf = $pdf->getDomPDF();
            $dompdf->render();
            $canvas = $dompdf->getCanvas();
            $totalPaginas = $canvas->get_page_count();

            $canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
                $text = "Página $pageNumber / $pageCount";
                $font = $fontMetrics->getFont('Helvetica', 'normal');
                $size = 10;
                $width = $fontMetrics->getTextWidth($text, $font, $size);

                $canvas->text(
                    $canvas->get_width() - $width - 40,
                    $canvas->get_height() - 30,
                    $text,
                    $font,
                    $size
                );
            });


        return $pdf->download('reporte_proyecto_' . now()->toDateTimeString() . '.pdf');
    }


    public function obtenerMunicipios($departamentoId) {

        $municipios = MetodosGenerales::obtenerMunicipios($departamentoId);

        return $municipios;
    }


    public function generarDocumentacionTecnica($idProyecto, $categoria, $evaluacion) {
        // Agregar Documentación Técnica
        $aspectosDocumentos = $this->obtenerAspectosPorProyecto($idProyecto);

        foreach ($aspectosDocumentos as $aspecto) {
            DocumentoCategorizacion::create([
                'PROY_ID' => $idProyecto,
                'EVAL_ID' => $evaluacion,
                'ID_ASAM' => $aspecto->ID_ASAM,
                'ID_ESTADO_DOC' => 1,
                'URL_DOCUMENTO' => null
            ]);
        }

        // Generar requisitos técnicos si aplica
        $this->requisitosDocumentosCategorizacion($categoria, $evaluacion, $idProyecto);

        return response()->json(['message' => 'Documentación técnica generada correctamente.']);
}


        //Método que genera la evaluación y documentación al aprobar proyecto internamente
        public function generarDocumentacion($idProyecto, $categoria, $categoriaMod = 0) {

    // 1. Configuración de Variables
    $acti_id = ($categoria == 1) ? 100 : 97; // O 103 según tu lógica de negocio para NFA
    $categoriaGuardar = ($categoriaMod != 0) ? $categoriaMod : $categoria;
    $usuarioId = auth()->id();

    DB::beginTransaction();
    try {
        // Obtener datos del proyecto para construir el Nombre del Documento
        $proyecto = Proyecto::findOrFail($idProyecto);
        // Construimos el identificador (ej: PROY-2023-123)
        $identificadorCompleto = $proyecto->PROY_INICIALIDENTIFICADOR . '' . $proyecto->PROY_IDENTIFICADOR . '-' . $proyecto->PROY_ANIOIDENTIFICADOR;
        $nombreDocumento = "Nota de categorización: " . $identificadorCompleto . " - " . $proyecto->PROY_NOMBRE;

        // ---------------------------------------------------------
        // 2. CREAR EVALUACIÓN
        // ---------------------------------------------------------
        $evaluacionId = DB::table('evaluacion')->insertGetId([
            'PROY_ID' => $idProyecto,
            'CATE_ID' => $categoriaGuardar,
            'EVAL_FECHACATEGORIZACION' => now()->toDateTimeString(),
            'EVAL_FECHAACTIVIDAD' => now()->toDateTimeString(),
            'ACTI_ID' => $acti_id,
            'EVAL_ACTIVO' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // ---------------------------------------------------------
        // 3. REGISTRAR HISTORIAL
        // ---------------------------------------------------------
        $tecnicoId = DB::table('tecnico')->where('USUA_ID', $usuarioId)->value('TECN_ID') ?? 0;

        DB::table('historial_actividad')->insert([
            'TECN_ID' => $tecnicoId,
            'ACTI_ID' => 58, 
            'EVAL_ID' => $evaluacionId,
            'PROY_ID' => $idProyecto,
            'HISA_COMENTARIOS' => 'Categorización oficial generada. Se inicia proceso de firma y solicitud de documentación.',
            'HISA_FECHAACTIVIDAD' => now(),
            'HISA_ACTIVO' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // ---------------------------------------------------------
        // 4. CREAR DOCUMENTO (NOTA DE CATEGORIZACIÓN - TIPO 87)
        // ---------------------------------------------------------
        $documentoId = DB::table('documento')->insertGetId([
            'EVAL_ID' => $evaluacionId, 
            'TIPD_ID' => 87, 
            'DOCU_NOTA' => $nombreDocumento,
            'created_at' => now(), 
            'updated_at' => now(), 
            'REFE_ID' => 0,
            'DOCU_ADJUNTO' => 0, 
            'DOCU_ESTADO' => 1, 
            'FIRMA_ELECTRONICA' => 1,
            'COD_CORRESPONDENCIA' => '-', 
            'DOCU_PLAZO' => '365',
        ]);

        // ---------------------------------------------------------
        // 5. INICIAR SOLICITUD DE FIRMA GOOGLE
        // ---------------------------------------------------------
        DB::table('SOLICITUD_FIRMA_GOOGLE')->insert([
            'DOCU_ID' => $documentoId, 
            'ID_USUARIO_SOLICITANTE' => $usuarioId,
            'ID_TIPO_DOCUMENTO_GOOGLE' => 9, 
            'NOMBRE_DOCUMENTO' => $nombreDocumento,
            'COMENTARIOS' => 'Generación automática por aprobación de categorización.', 
            'FECHA_CREACION' => now(),
            'TOTAL_FIRMANTES' => 0, 
            'FIRMANTES_COMPLETADOS' => 0, 
            'VALIDADO' => 0,
            'SOLICITUD_COMPLETADA' => 0, 
            'ACTIVO' => 1,
        ]);

        // ---------------------------------------------------------
        // 6. GENERAR DOCUMENTACIÓN TÉCNICA (CON FILTRADO DE ANULADOS)
        // ---------------------------------------------------------
        
        // A) Obtener "Lista Negra" (Exenciones Aprobadas - Estado 7)
        $exencionesTecnicas = DB::table('tabla_historial_exenciones_documentos')
            ->where('PROY_ID', $idProyecto)
            ->where('TIPO_DOCUMENTO', 1) // 1 = Técnico
            ->where('ID_ESTADO', 7) // 7 = Aprobado para anular
            ->pluck('ID_REFERENCIA')
            ->toArray();

        // B) Obtener aspectos
        $aspectosDocumentos = $this->obtenerAspectosPorProyecto($idProyecto);

        foreach ($aspectosDocumentos as $aspecto) {
            // SI ESTÁ ANULADO, NO INSERTAR
            if (in_array($aspecto->ID_ASAM, $exencionesTecnicas)) {
                continue; 
            }

            // Insertar
            DB::table('tabla_documentos_categorizacion')->insert([
                'PROY_ID' => $idProyecto,
                'EVAL_ID' => $evaluacionId,
                'ID_ASAM' => $aspecto->ID_ASAM,
                'ID_ESTADO_DOC' => 1, // Pendiente
                'RUTA_ARCHIVO' => null
            ]);
        }

        // ---------------------------------------------------------
        // 7. GENERAR REQUISITOS LEGALES (CON FILTRADO DE ANULADOS)
        // ---------------------------------------------------------
        $this->generarRequisitosFiltrados($categoriaGuardar, $evaluacionId, $idProyecto);

        DB::commit();

        return response()->json(['message' => 'Proceso completado exitosamente.']);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error en generarDocumentacion: ' . $e->getMessage());
        throw $e;
    }
}


        public function generarDocumentacionIdentificador($idProyecto, $categoria, $categoriaMod = 0)
{
    $acti_id = ($categoria == 1) ? 100 : 103;
    $categoriaGuardar = ($categoriaMod != 0) ? $categoriaMod : $categoria;
    
    // Obtenemos el ID del usuario logueado (Tabla usuario)
    $usuarioId = auth()->id(); 

    DB::beginTransaction(); 
    try {
        $proyecto = Proyecto::findOrFail($idProyecto);
        $identificadorCompleto = $proyecto->PROY_INICIALIDENTIFICADOR . '' . $proyecto->PROY_IDENTIFICADOR . '-' . $proyecto->PROY_ANIOIDENTIFICADOR;
        $nombreDocumento = "Nota de categorización: " . $identificadorCompleto . " - " . $proyecto->PROY_NOMBRE;

        // 1. Crea la evaluación
        $evaluacionId = DB::table('evaluacion')->insertGetId([
            'PROY_ID' => $idProyecto, 
            'CATE_ID' => $categoriaGuardar,
            'EVAL_FECHACATEGORIZACION' => now(), 
            'EVAL_FECHAACTIVIDAD' => now(),
            'ACTI_ID' => $acti_id, 
            'EVAL_ACTIVO' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // ▼▼▼ NUEVO: INSERTAR EN HISTORIAL_ACTIVIDAD ▼▼▼
        
        // Buscamos el ID del técnico asociado al usuario logueado en la tabla 'tecnico'
        $tecnicoId = DB::table('tecnico')
            ->where('USUA_ID', $usuarioId)
            ->value('TECN_ID');

        // Si por alguna razón el usuario logueado no tiene registro en la tabla 'tecnico', 
        // asignamos 0 o manejamos el error para no detener la transacción.
        $tecnicoId = $tecnicoId ?? 0; 

        DB::table('historial_actividad')->insert([
            'TECN_ID' => $tecnicoId,
            'ACTI_ID' => 58, // Actividad: Comentarios
            'EVAL_ID' => $evaluacionId,
            'PROY_ID' => $idProyecto,
            // Texto mejorado y profesional
            'HISA_COMENTARIOS' => 'Validación técnica del formulario ambiental completada satisfactoriamente. Se procede con la categorización oficial y emisión de documentos.',
            'HISA_FECHAACTIVIDAD' => now(),
            'HISA_ACTIVO' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //  FIN NUEVO 

        // 2. Crea el documento
        $documentoId = DB::table('documento')->insertGetId([
            'EVAL_ID' => $evaluacionId, 'TIPD_ID' => 87, 'DOCU_NOTA' => $nombreDocumento,
            'created_at' => now(), 'updated_at' => now(), 'REFE_ID' => 0,
            'DOCU_ADJUNTO' => 0, 'DOCU_ESTADO' => 1, 'FIRMA_ELECTRONICA' => 1,
            'COD_CORRESPONDENCIA' => '-', 'DOCU_PLAZO' => '365',
        ]);
         
        // 3. Crea solicitud de firma
        DB::table('SOLICITUD_FIRMA_GOOGLE')->insert([
            'DOCU_ID' => $documentoId, 'ID_USUARIO_SOLICITANTE' => $usuarioId,
            'ID_TIPO_DOCUMENTO_GOOGLE' => 9, 'NOMBRE_DOCUMENTO' => $nombreDocumento,
            'COMENTARIOS' => 'Nota de categorización, registro automatico', 'FECHA_CREACION' => now(),
            'TOTAL_FIRMANTES' => 0, 'FIRMANTES_COMPLETADOS' => 0, 'VALIDADO' => 0,
            'SOLICITUD_COMPLETADA' => 0, 'ACTIVO' => 1,
        ]);

        // 4. Documentación Técnica
        $aspectosDocumentos = $this->obtenerAspectosPorProyecto($idProyecto);
        foreach ($aspectosDocumentos as $aspecto) {
            DB::table('tabla_documentos_categorizacion')->insert([
                'PROY_ID' => $idProyecto,
                'EVAL_ID' => $evaluacionId,
                'ID_ASAM' => $aspecto->ID_ASAM,
                'ID_ESTADO_DOC' => 1,
                'RUTA_ARCHIVO' => null
            ]);
        }

        // 5. Requisitos
        $this->requisitosDocumentosCategorizacion($categoria, $evaluacionId, $idProyecto);

        DB::commit();

        return response()->json(['message' => 'Documentación generada correctamente.']);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error categorización: ' . $e->getMessage());
        throw $e;
    }
}

    public function visualizadorProyectosCategorizacion($idProyecto) {

        $datosProyecto = Proyecto::where('PROY_ID' , $idProyecto)->select('PROY_NOMBRE','PROY_INICIALIDENTIFICADOR','PROY_IDENTIFICADOR','PROY_ANIOIDENTIFICADOR','TITU_ID')->first();
        $datosTitular = Titulares::where('TITU_ID', $datosProyecto->TITU_ID)->select('TITU_NOMBRE')->first();

        return view('rai.visualizadorQrDocumentos',compact('datosProyecto','datosTitular'));

    }


public function exportarGoogleDoc()
{
  try {
    $idProyecto = Session::get('nuevoProyectoCategorizado');
     
    // 1. Intentamos obtener el usuario
    $user = auth()->user();
    if (!$user) {
      $user = Session::get('User');
    }
    if (!$user) {
      throw new \Exception("No se pudo identificar al usuario logueado.");
    }
    $userEmail = $user->USUA_LOGIN;
    
    // ----------
    // 1. BUSCAR SI YA EXISTE UN DOCUMENTO REGISTRADO
    $registroCategorizacion = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->first();
    $docIdExistente = $registroCategorizacion->GOOGLE_DOC_ID;

    // Configuración del Cliente Google
    $client = new Client();
    $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
    $client->setAccessType('offline');
    $accessToken = $client->fetchAccessTokenWithRefreshToken(env('GOOGLE_DRIVE_REFRESH_TOKEN'));
     
    if (array_key_exists('error', $accessToken)) {
      throw new \Exception("Error token Google: " . join(', ', $accessToken));
    }
    $client->setAccessToken($accessToken);
    $driveService = new Drive($client);

    // 2. VERIFICAR SI EL ARCHIVO EXISTE REALMENTE EN DRIVE
    if ($docIdExistente) {
      try {
        $archivoExistente = $driveService->files->get($docIdExistente, ['fields' => 'webViewLink, id']);
        // Compartimos acceso con el usuario actual
        $this->compartirArchivoGoogle($driveService, $archivoExistente->id, $userEmail);
        return redirect()->away($archivoExistente->webViewLink);
      } catch (\Exception $e) {
        $docIdExistente = null; 
      }
    }

    // =============================================================
    // SI NO EXISTE, PROCEDEMOS A GENERAR EL CONTENIDO Y CREARLO
    // =============================================================

    $datosGenerales = Proyecto::where('PROY_ID', $idProyecto)->select('proyecto.*')->first();
    $municipio = Municipio::where('MUNI_ID', $datosGenerales->MUNI_ID)->select('MUNI_NOMBRE', 'DEPA_ID')->first();
    $departamento = Departamento::where('DEPA_ID', $municipio->DEPA_ID)->select('DEPA_NOMBRE')->first();
    $titular = Titular::where('TITU_ID', $datosGenerales->TITU_ID)->select('titular.*')->first();
    $seguimientoProyecto = CategorizacionPorProyecto::where('PROY_ID', $idProyecto)->select('CATE_ID')->first();
     
    $inaProyecto = $this->calcularInaFinal($idProyecto);
    $piaProyecto = $this->calcularPiaFinal($idProyecto);
    $isaProyecto = $this->calcularIsaFinal($idProyecto);
    $ria = $inaProyecto + $piaProyecto + $isaProyecto;
    $categorizacion = $this->calcularCategorizacionFinal($ria);
     
    $actividadesInaSeleccionadas = $this->obtenerActividadesInaSeleccionadas($idProyecto);
    $subActividadesGuardadas = $this->obtenerSubActividadesSeleccinadas($idProyecto);
    $documentosTecnicos = $this->mostrarDocumentosPorProyecto($idProyecto);
    $detalleIna = $this->obtenerIndicesPorInaDetalle($idProyecto);
    $detallePia = $this->obtenerIndicesPorPiaDetalle($idProyecto);
     
    $detalleIsa = $this->obtenerIndicesPorIsaDetalle($idProyecto);
    $conservanIsa = $detalleIsa['conservan'];
    $noConservanIsa = $detalleIsa['noConservan'];
     
    $categoriasIsa = $this->obtenerActividadesIsa($idProyecto);
    $requisitosLegalesFactibilidades = $this->obtenerRequisitosDocumentos($idProyecto, 0);
    $estudioImpactoAmbiental = $this->obtenerRequisitosDocumentos($idProyecto, 1);

    // Generar Mapas API
    $mapasUrls = $this->generarMapasISA($datosGenerales->PROY_UBICACION);     
    
    // Selección de Plantilla
    $plantilla = "";
    switch ($seguimientoProyecto->CATE_ID) {
      case 1: $plantilla = "rai.reporteN1-google"; break;
      case 7: $plantilla = "rai.reporteN2-google"; break;
      case 3: $plantilla = "rai.reporteN3-google"; break;
      default: throw new \Exception("Categoría no válida.");
    }

    // Renderizar HTML (Avisamos a la vista que es para Google Doc)
    $htmlContent = view($plantilla, compact(
      'datosGenerales', 'titular', 'municipio', 'departamento',
      'inaProyecto', 'piaProyecto', 'isaProyecto', 'ria', 'categorizacion',
      'actividadesInaSeleccionadas', 'subActividadesGuardadas',
      'documentosTecnicos', 'detalleIna', 'detallePia',
      'conservanIsa', 'noConservanIsa', 'categoriasIsa',
      'requisitosLegalesFactibilidades', 'estudioImpactoAmbiental'
    ) + ['esGoogleDoc' => true, 'mapasUrls'  => $mapasUrls])->render();


    // Crear Metadata del archivo
    $fileMetadata = new \Google\Service\Drive\DriveFile([
      'name'  => 'Reporte Categorización - ' . $datosGenerales->PROY_NOMBRE,
      'parents' => [env('GOOGLE_DRIVE_FOLDER_ID')],
      'mimeType' => 'application/vnd.google-apps.document'
    ]);

    // Subir archivo
    $createdFile = $driveService->files->create($fileMetadata, [
      'data' => $htmlContent,
      'mimeType' => 'text/html',
      'uploadType' => 'multipart',
      'fields' => 'id, webViewLink'
    ]);
    
// Esperar propagación
    sleep(1);


    // ==============================================================
    // NUEVO: AGREGAR NUMERACIÓN NATIVA USANDO GOOGLE APPS SCRIPT
    // ==============================================================
    try {
        // Tu URL exacta del Webhook de Apps Script
        $appsScriptUrl = "https://script.google.com/macros/s/AKfycbwui8FTkV8LNqpSBW7v8sF25FNBjoUuPLWtSm8W-MXFB8vx0GsAkWfcyNUArz33sFt1/exec";
        
        // Hacemos una petición HTTP en segundo plano pasándole el ID del documento
        \Illuminate\Support\Facades\Http::get($appsScriptUrl, [
            'docId' => $createdFile->id
        ]);
        
    } catch (\Exception $ex) {
        \Illuminate\Support\Facades\Log::warning("No se pudo contactar al webhook de numeración: " . $ex->getMessage());
    }
    // ==============================================================
    
// Esperar propagación
    sleep(1);


    // ==============================================================
    // REINTEGRADO: REDUCIR LOS MÁRGENES DEL DOCUMENTO CON GOOGLE DOCS API
    // ==============================================================
    try {
        $docsService = new \Google\Service\Docs($client);
        $requests = [
            new \Google\Service\Docs\Request([
                'updateDocumentStyle' => [
                    'documentStyle' => [
                        // Margenes en Puntos (PT)
                        'marginTop' => ['magnitude' => 30, 'unit' => 'PT'],
                        'marginBottom' => ['magnitude' => 40, 'unit' => 'PT'],
                        'marginLeft' => ['magnitude' => 40, 'unit' => 'PT'],
                        'marginRight' => ['magnitude' => 30, 'unit' => 'PT'],
                    ],
                    'fields' => 'marginTop,marginBottom,marginLeft,marginRight'
                ]
            ])
        ];
        
        $batchUpdateRequest = new \Google\Service\Docs\BatchUpdateDocumentRequest([
            'requests' => $requests
        ]);
        
        // Ejecutamos la reducción de márgenes
        $docsService->documents->batchUpdate($createdFile->id, $batchUpdateRequest);
        
    } catch (\Exception $ex) {
        Log::warning("No se pudieron ajustar los márgenes del documento vía API: " . $ex->getMessage());
    }
    // ==============================================================
         
    // 3. GUARDAR EL ID EN LA BASE DE DATOS
    $registroCategorizacion->GOOGLE_DOC_ID = $createdFile->id;
    $registroCategorizacion->save();

    // 4. COMPARTIR EL ARCHIVO CON EL USUARIO SOLICITANTE
    $this->compartirArchivoGoogle($driveService, $createdFile->id, $userEmail);

    return redirect()->away($createdFile->webViewLink);

  } catch (\Exception $e) {
    Log::error("Error Google Doc: " . $e->getMessage());
    return "Error: " . $e->getMessage();
  }
}

/**
 * Función auxiliar para compartir archivos en Drive
 */
private function compartirArchivoGoogle($driveService, $fileId, $email) {
    try {
        // Crear permiso de escritura (Writer)
        $userPermission = new Permission();
        $userPermission->setType('user');
        $userPermission->setRole('writer'); // O 'reader' si solo quieres que lea
        $userPermission->setEmailAddress($email);

        // AGREGAR 'sendNotificationEmail' => false
        $driveService->permissions->create($fileId, $userPermission, [
            'fields' => 'id',
            'sendNotificationEmail' => false 
        ]);

    } catch (\Exception $e) {
        // A veces falla si el usuario ya tiene permiso o el email es inválido.
        // Lo logueamos pero no detenemos el proceso.
        Log::warning("No se pudo compartir el archivo con $email: " . $e->getMessage());
    }
}

// Método auxiliar para obtener permisos del usuario actual
// Método auxiliar privado para obtener el ROL del usuario actual
private function getRolUsuario() {
    $idUsuario = Session::get('User')->USUA_ID;
    
    // Consulta a la tabla correcta 'usuario'
    $datosUsuario = DB::table('usuario')
                ->where('USUA_ID', $idUsuario)
                ->select('ROL_ID') 
                ->first();

    // Retorna el ID del rol (Ej: 36 o 37) o 0 si no encuentra nada
    return $datosUsuario ? $datosUsuario->ROL_ID : 0;
}

// ----------------------------------------------------------------------
// 1. SOLICITAR ANULACIÓN 
// (Permitido para ROL 36 "Técnico" y ROL 37 "Coordinador" si desea auto-solicitar)
// ----------------------------------------------------------------------
// SOLICITAR ANULACIÓN (Guarda en Historial)
public function solicitarAnulacionDocumento(Request $request) {
    $rolID = $this->getRolUsuario();
    // Validar permisos...

    $idProyecto = Session::get('nuevoProyectoCategorizado');
    
    DB::table('tabla_historial_exenciones_documentos')->updateOrInsert(
        [
            'PROY_ID' => $idProyecto,
            'TIPO_DOCUMENTO' => $request->tipo, // 1:Tec, 2:Req, 3:Est
            'ID_REFERENCIA' => $request->identificador
        ],
        [
            'MOTIVO_ANULACION' => $request->motivo,
            'ID_USUARIO_SOLICITA' => Session::get('User')->USUA_ID,
            'FECHA_SOLICITUD' => now(),
            'ID_ESTADO' => 6 // Estado 6: Solicitud Pendiente
        ]
    );

    return response()->json(['status' => 'success', 'message' => 'Solicitud registrada en historial.']);
}


// ----------------------------------------------------------------------
// 2. PROCESAR ANULACIÓN 
// (Exclusivo para ROL 37 "Coordinación Técnica")
// ----------------------------------------------------------------------
public function procesarAnulacionDocumento(Request $request) {
    $rolID = $this->getRolUsuario();

    // Validación estricta: Solo Coordinador (37) aprueba
    if ($rolID != 37) {
        return response()->json(['status' => 'error', 'message' => 'Acción exclusiva para Coordinación Técnica.']);
    }

    $tipo = $request->tipo;
    $idRow = $request->identificador;
    
    // Si aprueba: Estado 7 (Anulado/Exento). Si rechaza: Estado 1 (Vuelve a Pendiente)
    $nuevoEstado = ($request->accion == 'aprobar') ? 7 : 1; 

    $datosActualizar = [
        'ID_ESTADO_DOC' => $nuevoEstado,
        'USUARIO_VERIFICO' => Session::get('User')->USUA_ID, // El coordinador que aprobó
        'FECHA_VERIFICACION' => now()
    ];

    if ($tipo == 1) {
        DB::table('tabla_documentos_categorizacion')->where('DOC_CAT_ID', $idRow)->update($datosActualizar);
    } else {
        DB::table('tabla_requisitos_documentos_categorizacion')->where('ID_REQ_DOC_CATE', $idRow)->update($datosActualizar);
    }

    return response()->json(['status' => 'success', 'message' => 'Documento procesado correctamente.']);
}


 // ----------------------------------------------------------------------
    // MÉTODO AUXILIAR PARA FILTRAR Y GENERAR REQUISITOS LEGALES
    // ----------------------------------------------------------------------
    private function generarRequisitosFiltrados($categoria, $evaluacion, $proyecto) {
        
        // 1. Definir qué documentos aplican según la categoría (Regla de Negocio)
        $documentos = [];
        
        // Caso N2 (ID 7 en tu base de datos) -> Requiere documentos tipo 1 y 2
        if($categoria == 7) { 
            $documentos = [1, 2]; 
        }
        
        // Caso N3 (ID 3 en tu base de datos) -> Requiere documentos tipo 1, 2 y 3
        if($categoria == 3) { 
            $documentos = [1, 2, 3]; 
        }

        // 2. Consultar el Historial para obtener la "Lista Negra" (Exenciones Aprobadas)
        // Buscamos TIPO_DOCUMENTO 2 (Legal) o 3 (Estudio) con estado 7 (Aprobado/Excluido)
        $exencionesLegales = DB::table('tabla_historial_exenciones_documentos')
            ->where('PROY_ID', $proyecto)
            ->whereIn('TIPO_DOCUMENTO', [2, 3]) 
            ->where('ID_ESTADO', 7) 
            ->pluck('ID_REFERENCIA') // Esto nos devuelve los ID_TIPO_DOC_CATE excluidos
            ->toArray();

        // 3. Recorrer la lista de documentos requeridos e insertar FILTRANDO
        foreach($documentos as $tipodoc) {
            
            // SI el tipo de documento está en la lista negra, saltamos la inserción
            if (in_array($tipodoc, $exencionesLegales)) {
                continue; 
            }

            // Si no está excluido, lo insertamos como Pendiente (Estado 1)
            DB::table('tabla_requisitos_documentos_categorizacion')->insert([
                'PROY_ID' => $proyecto,
                'EVAL_ID' => $evaluacion,
                'ID_ESTADO_DOC' => 1,
                'ID_TIPO_DOC_CATE' => $tipodoc,
                'FECHA_CARGA' => null,
                'RUTA_ARCHIVO' => null
            ]);
        }
    }

   public function obtenerDocumentosAprobados($idProyecto) {
    // 1. Documentos Técnicos (Aspectos Ambientales) - Estado 5
    $tecnicos = DB::table('tabla_documentos_categorizacion as tdc')
        ->join('tabla_aspecto_ambiental_pia as taap', 'tdc.ID_ASAM', '=', 'taap.ID_ASAM')
        ->where('tdc.PROY_ID', $idProyecto)
        ->where('tdc.ID_ESTADO_DOC', 5) // Solo Admitidos
        ->whereNotNull('tdc.RUTA_ARCHIVO')
        ->where('tdc.RUTA_ARCHIVO', '!=', '')
        ->select(
            'taap.ASPECTO_AMBIENTAL as NOMBRE',
            'tdc.DOC_CAT_ID as ID',
            DB::raw("'1' as TIPO_ORIGEN"),
            'tdc.FECHA_CARGA',
            'tdc.RUTA_ARCHIVO' // <--- IMPORTANTE: Necesario para generar el link
        )
        ->get();

    // 2. Requisitos Legales / Factibilidades - Estado 5
    $legales = DB::table('tabla_requisitos_documentos_categorizacion as trdc')
        ->join('tabla_tipo_documento_categorizacion as ttdc', 'trdc.ID_TIPO_DOC_CATE', '=', 'ttdc.ID_TIPO_DOC_CATE')
        ->where('trdc.PROY_ID', $idProyecto)
        ->where('trdc.ID_ESTADO_DOC', 5) // Solo Admitidos
        ->whereNotNull('trdc.RUTA_ARCHIVO')
        ->where('trdc.RUTA_ARCHIVO', '!=', '')
        ->select(
            'ttdc.TIPO_DOCUMENTO as NOMBRE',
            'trdc.ID_REQ_DOC_CATE as ID', // Usamos el ID único de la tabla
            DB::raw("'2' as TIPO_ORIGEN"),
            'trdc.FECHA_CARGA',
            'trdc.RUTA_ARCHIVO' // <--- IMPORTANTE
        )
        ->get();

    // 3. Unir colecciones
    $documentos = $tecnicos->merge($legales);

    // 4. GENERAR URLS FIRMADAS (Lógica traída de VentanillaController)
    foreach($documentos as $doc){
        $doc->URL_VISUALIZAR = '#'; 
        try {
            if($doc->RUTA_ARCHIVO){
                // Limpiamos la ruta (quitamos / inicial si existe)
                $rutaLimpia = ltrim($doc->RUTA_ARCHIVO, '/');
                
                // Definimos el bucket/carpeta base
                $objectName = "PROYECTOS/" . $rutaLimpia;
                
                // Generamos la URL directa a Google Storage
                $doc->URL_VISUALIZAR = obtenerDocumentoBucketGoogle($objectName);
            }
        } catch (\Throwable $e) {
            // Si falla, dejamos un indicador de error
            $doc->URL_VISUALIZAR = 'javascript:void(0);'; 
        }
    }

    return view('main.ventanilla.modal_content_descargas', compact('documentos'));
}


private function generarMapasISA($ubicacionDB) {
    $mapasUrls = [
        'mapa_isa_url' => null,
        'mapa_satelite_url' => null,
        'mapa_ubicacion_url' => null
    ];

    try {
        // 1. Limpiar y formatear coordenadas al formato [Latitud, Longitud]
        $cadenaLimpia = str_replace(['(', ')', ' '], '', $ubicacionDB);
        $arrayDatos = explode(',', $cadenaLimpia);
        $coordinates = [];

        for ($i = 0; $i < count($arrayDatos); $i += 2) {
            if (isset($arrayDatos[$i]) && isset($arrayDatos[$i+1])) {
                $lat = (float) trim($arrayDatos[$i]);
                $lon = (float) trim($arrayDatos[$i + 1]);
                $coordinates[] = [$lat, $lon];
            }
        }

        // El polígono debe tener al menos 3 puntos
        if (count($coordinates) < 3) {
            Log::warning("No hay suficientes coordenadas para generar el mapa ISA.");
            return $mapasUrls;
        }

        // 2. Obtener Token de Autenticación
        $authPayload = [
            "email" => "apaulino@ambiente.gob.sv", // Sugerencia: Mover esto a archivo .env a futuro
            "password" => "M4rn2026##1..", 
            "audience" => "https://api-mapas-isa-710050554249.us-west2.run.app"
        ];

        $authResponse = Http::post('https://fn-api-generate-tokens-710050554249.us-west2.run.app/', $authPayload);

        if ($authResponse->successful()) {
            $token = $authResponse->json('token');

            // 3. Generar Mapas (Con timeout de 60 segundos)
            $mapResponse = Http::withToken($token)
                ->timeout(60) 
                ->post('https://api-mapas-isa-710050554249.us-west2.run.app/generate-maps', [
                    'coordinates' => $coordinates
                ]);

            if ($mapResponse->successful()) {
                $images = $mapResponse->json('images');
                if ($images) {
                   $mapasUrls = $images;
                }
            } else {
                Log::error('Error Mapas ISA (API Render): ' . $mapResponse->body());
            }
        } else {
            Log::error('Error Mapas ISA (Auth): ' . $authResponse->body());
        }

    } catch (\Exception $e) {
        Log::error('Excepción al generar mapas ISA: ' . $e->getMessage());
    }

    return $mapasUrls;
}


}
