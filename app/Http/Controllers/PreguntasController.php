<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Custom\PreguntaCustom;
use App\Custom\Paginador;
use App\Models\Pregunta;
use App\Models\Pregunta_Opcion;
use App\Models\Pregunta_Categorizacion;
use App\Models\Sector;
use App\Models\Tipo_Entrada;
use App\Models\Seccion_Formulario;
use App\Models\Pregunta_Accion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PreguntasController extends Controller
{
    //

    public function index(){

        $data = [];
        $lstNombreSecciones = [];

        $parte_from = " FROM sector s INNER JOIN
        pregunta p ON p.SECT_ID = s.SECT_ID INNER JOIN
        seccion_formulario sf ON p.SECF_ID = sf.SECF_ID";

        $_queryBase = "SELECT p.PREG_ID, p.SECT_ID, p.PREG_NOMBRE, p.TIPE_ID,
        p.PREG_LONGITUD, p.PRED_ID, p.CATE_ID, p.SECF_ID, p.PREG_ORDEN,
        p.PREG_AYUDA, p.PREG_ACTIVO, s.SECT_NOMBRE,
        s.SECT_ID AS ID_SCTR, sf.SECF_ID AS ID_SCCN " .$parte_from. "
        ORDER BY p.PREG_ORDEN";


        $lstSecciones = \DB::select('SELECT sf.SECF_NOMBRE, sf.SECF_ID AS ID_SCCN' .$parte_from. ' group BY  sf.SECF_ID, sf.SECF_NOMBRE');

        $correlativo = 1;
        foreach ($lstSecciones as $seccion){

            //SECTORES DENTRO DE LAS SECCIONE
            //padres -- encabezado
            $lstSectores = \DB::select('select s.SECT_ID, s.SECT_NOMBRE '.$parte_from. ' WHERE sf.SECF_ID = \''.$seccion->ID_SCCN.'\'  group by s.SECT_ID, s.SECT_NOMBRE order by s.SECT_NOMBRE');

            $arraySectores = [];
            foreach ($lstSectores as $sector){

                $sectorItem = new PreguntaCustom();
                $sectorItem->idPregunta = $sector->SECT_ID;
                $sectorItem->codigo = 'sector'.$sector->SECT_ID;
                $sectorItem->titulo = "SECTOR: " .$sector->SECT_NOMBRE;//. ' *** '.$sector->SECT_ID;

                $arrayPreguntas = [];


                //$Paginador = new Paginador();

                //$lstPreguntasDB = \DB::select('SELECT *, (SELECT DISTINCT COUNT(*) FROM pregunta pr, pregunta_accion pa WHERE pr.PREG_ID = pa.PREA_ID AND pa.PREG_ID = p.PREG_ID) AS \'HIJOS\' '.$parte_from.' INNER JOIN
                //tipo_entrada te on te.TIPE_ID = p.TIPE_ID WHERE s.SECT_ID = '.$sector->SECT_ID.' AND sf.SECF_ID = '.$seccion->ID_SCCN.'  AND p.PRED_ID = 0   ORDER BY p.PREG_ORDEN limit 5');

                $lstPreguntasDB  = [];
                foreach ($lstPreguntasDB as $preg){

                    $preguntaItem = new PreguntaCustom();

                    $preguntaItem->codigo = 'pregunta'.$preg->PREG_ID;
                    $preguntaItem->idPregunta      = $preg->PREG_ID;
                    $preguntaItem->titulo          = $preg->PREG_NOMBRE;
                    $preguntaItem->tipoEntrada     = $preg->TIPE_ID;
                    $preguntaItem->longitud        = $preg->PREG_LONGITUD;

                    $preguntaItem->idDepende       = $preg->PRED_ID;
                    $preguntaItem->categorizacion  = $preg->CATE_ID;
                    $preguntaItem->orden           = $preg->PREG_ORDEN;
                    $preguntaItem->ayuda           = $preg->PREG_AYUDA;
                    $preguntaItem->activa          = $preg->PREG_ACTIVO;
                    $preguntaItem->nombreTipoEntrada = $preg->TIPE_ENTRADA;
                    $preguntaItem->hijos = $preg->HIJOS;
                    $preguntaItem->idSeccion = $seccion->ID_SCCN;
                    $preguntaItem->idSector = $sector->SECT_ID;

                    $arrayDetalle = [];

                    $preguntaItem->subCategoria  = $arrayDetalle;
                    array_push($arrayPreguntas, $preguntaItem);
                }

                $sectorItem->subCategoria = $arrayPreguntas;

                array_push($arraySectores, $sectorItem);
                //    ID_SECTOR
            }

            $secccionItem = new PreguntaCustom();
            $secccionItem->idPregunta = $seccion->ID_SCCN;
            $secccionItem->codigo = 'seccion'.$seccion->ID_SCCN;
            $secccionItem->titulo = 'SECCIÓN: '.$seccion->SECF_NOMBRE;//. ' *** ' . $seccion->ID_SCCN;
            $secccionItem->activa = $correlativo;

            //lista de secciones, incliye el mismo codigo para identificarlo
            array_push($lstNombreSecciones, $secccionItem);
            $correlativo++;
            $secccionItem->subCategoria = $arraySectores;

            array_push($data, $secccionItem);

            //array_push($data, $lstSectores);
        }

        return view('main.preguntas.index', ['data' => $data]);  //pasar parametros
    }


    public function preguntas_sector(Request $request){

        session_start();
        $total = 0;
        $nombre = 'seccion'.$request->_seccion.'sector'.$request->_sector;

        if (isset($_SESSION[$nombre])) {
            $total = $_SESSION[$nombre];
        }else{
            //COUNT(*) as total
            $lstTotal = DB::select('SELECT * FROM sector s INNER JOIN pregunta p ON p.SECT_ID = s.SECT_ID INNER JOIN seccion_formulario sf ON p.SECF_ID = sf.SECF_ID INNER JOIN tipo_entrada te on te.TIPE_ID = p.TIPE_ID WHERE s.SECT_ID = '.$request->_sector.' AND sf.SECF_ID = '.$request->_seccion.'  AND p.PRED_ID = 0   ORDER BY p.PREG_ORDEN');
            $total = sizeof($lstTotal);
            $_SESSION[$nombre] = $total;
        }

        $arrayPreguntas = [];
        $inicio = ($request->_pagina - 1 ) * 5;

        $lstPreguntasDB = DB::select('SELECT *, (SELECT DISTINCT COUNT(*) FROM pregunta pr, pregunta_accion pa WHERE pr.PREG_ID = pa.PREA_ID AND pa.PREG_ID = p.PREG_ID) AS \'HIJOS\' FROM sector s INNER JOIN
        pregunta p ON p.SECT_ID = s.SECT_ID INNER JOIN seccion_formulario sf ON p.SECF_ID = sf.SECF_ID INNER JOIN tipo_entrada te on te.TIPE_ID = p.TIPE_ID
        WHERE s.SECT_ID = '.$request->_sector.' AND sf.SECF_ID = '.$request->_seccion.'  AND p.PRED_ID = 0   ORDER BY p.PREG_ORDEN limit '.$inicio.', 5');

        $sector = 0;
        $seccion = 0;
        foreach ($lstPreguntasDB as $preg){

            $preguntaItem = $this->GetCustomPregunta($preg);

            array_push($arrayPreguntas, $preguntaItem);
            $sector = $preg->SECT_ID;
            $seccion = $preg->SECF_ID;

        }
        $numeroPaginas = intval(($total % 5 == 0) ? ($total / 5) : (($total / 5 ) + 1));
        //return $arrayPreguntas;
        return view('main.preguntas.tabla-preguntas',
                    ['lstPreguntas' => $arrayPreguntas,
                     'total' => $total,
                     'actual' =>$request->_pagina ,
                     'numeroPaginas' => $numeroPaginas,
                     'sector' => $sector,
                     'seccion' => $seccion,
                     'nombreDiv' => 'sector'.$sector,
                     'request' => $request
                    ]);  //pasar parametros
    }

    private function GetCustomPregunta($preg){


        $preguntaItem = new PreguntaCustom();

        $preguntaItem->codigo = 'pregunta'.$preg->PREG_ID;
        $preguntaItem->idPregunta      = $preg->PREG_ID;
        $preguntaItem->titulo          = $preg->PREG_NOMBRE;
        $preguntaItem->tipoEntrada     = $preg->TIPE_ID;
        $preguntaItem->longitud        = $preg->PREG_LONGITUD;
        $preguntaItem->idDepende       = $preg->PRED_ID;
        $preguntaItem->categorizacion  = $preg->CATE_ID;
        $preguntaItem->orden           = $preg->PREG_ORDEN;
        $preguntaItem->ayuda           = $preg->PREG_AYUDA;
        $preguntaItem->activa          = $preg->PREG_ACTIVO;
        $preguntaItem->nombreTipoEntrada = $preg->TIPE_ENTRADA;
        $preguntaItem->hijos = $preg->HIJOS;
        $preguntaItem->idSeccion = $preg->SECF_ID;
        $preguntaItem->idSector = $preg->SECT_ID;

        return $preguntaItem;
    }

    public function show(Request $request,$id)
    {
        $lista = \DB::select('SELECT DISTINCT P.*, TE.TIPE_ENTRADA FROM pregunta P, pregunta_accion PA, tipo_entrada TE WHERE P.PREG_ID = PA.PREG_ID_DEPENDE AND TE.TIPE_ID = P.TIPE_ID AND  PA.PREG_ID = '.$id);
        $datos = [
            'info' => $lista,
            'accion'   => 'actualizar'
        ];
        return view('main.preguntas.show', compact('datos'));
    }

    public function detalle(Request $request, $id, $contenedor = ''){
        return $this->data_detalle($id, $contenedor);
    }


    public function configuracion(Request $request, $id){
        //pregunta opcion
        $lstPreguntaOpcion = Pregunta_Opcion::where('pregunta_opcion.PREG_ID', $id)
        ->join('pregunta', 'pregunta_opcion.PREG_ID', '=', 'pregunta.PREG_ID')
        ->select('pregunta_opcion.*', 'pregunta.PREG_NOMBRE')->get();

        //SELECt po.*, p.PREG_NOMBRE from pregunta_opcion po, pregunta p WHERE  po.PREG_ID = p.PREG_ID and  po.PREG_ID =
        //pregunta categorizacion
        $lstPreguntaCategorizacion = Pregunta_Categorizacion::where('pregunta_categorizacion.PREG_ID', $id)
        ->join('pregunta', 'pregunta_categorizacion.PREG_ID', '=', 'pregunta.PREG_ID')
        ->join('sector', 'sector.SECT_ID', '=', 'pregunta_categorizacion.SECT_ID')
        ->join('categorizacion', 'categorizacion.CATE_ID', '=', 'pregunta_categorizacion.CATE_ID')
        ->leftJoin('pregunta_opcion', 'pregunta_opcion.PREG_ID', '=', 'pregunta_categorizacion.PREG_ID')
        ->select('pregunta_categorizacion.*', 'sector.SECT_NOMBRE', 'pregunta.PREG_NOMBRE', 'categorizacion.CATE_NOMBRE', 'pregunta_opcion.OPCI_NOMBRE')
        ->orderBy('pregunta_categorizacion.PREC_ID')->get();

        $pregunta = Pregunta::find($id);

        $datos = [
            'opciones' => $lstPreguntaOpcion,
            'categorizaciones' => $lstPreguntaCategorizacion,
            'accion'   => 'actualizar',
            'PREG_ID' => $id,
            'pregunta' => $pregunta
        ];

        return view('main.preguntas.configuracion', compact('datos'));

    }


    public function editar(Request $request, $id){

        $pregunta = ($id > 0) ? Pregunta::find($id) : new Pregunta();

        $lstSeccionFormulario = Seccion_Formulario::orderBy('SECF_NOMBRE')->get();
        $lstSector = Sector::orderBy('SECT_NOMBRE')->get();
        $lstTipoEntrada = Tipo_Entrada::orderBy('TIPE_ENTRADA')->get();
        $PRED_ID = $request->_iddepende;
        $pregunta->SECT_ID = ($request->_sector > 0) ? $request->_sector : $pregunta->SECT_ID;
        $pregunta->SECF_ID = ($request->_seccion > 0) ? $request->_seccion : $pregunta->SECF_ID;
        $opcion = $request->_opcion > 0 ? $request->_opcion : 0;

        $datos = [
            'accion'    =>  ($pregunta->PREG_ID > 0) ? 'actualizar' : 'guardar',
            'opcion' => $opcion
        ];

        return view('main.preguntas.formulario',
        compact('datos','pregunta', 'lstSeccionFormulario', 'lstSector', 'lstTipoEntrada', 'PRED_ID', 'request' ));

    }

    public function actualizar(Request $request){

        return DB::transaction(function () use ($request){

            $pregunta = ($request->PREG_ID > 0) ? Pregunta::find($request->PREG_ID) : new Pregunta();
            $pregunta->SECT_ID = $request->SECT_ID;
            $pregunta->PREG_NOMBRE = $request->PREG_NOMBRE;
            $pregunta->TIPE_ID = $request->TIPE_ID;
            $pregunta->PREG_LONGITUD = $request->PREG_LONGITUD;
            $pregunta->PRED_ID = $request->PRED_ID;
            $pregunta->CATE_ID = $request->CATE_ID;
            $pregunta->SECF_ID = $request->SECF_ID;
            $pregunta->PREG_AYUDA = $request->PREG_AYUDA;
            $pregunta->PREG_ORDEN = $request->PREG_ORDEN;
            $pregunta->PREG_ACTIVO = $request->PREG_ACTIVO;
            $pregunta->save();

            if ($request->PREOPC_ID > 0) {
                $preguntaAccion = new Pregunta_Accion();
                $preguntaAccion->PREG_ID = $pregunta->PRED_ID;
                $preguntaAccion->PREO_ID = $request->PREOPC_ID;
                $preguntaAccion->PREG_ID_DEPENDE = $pregunta->PREG_ID;
                $preguntaAccion->TIPO_SECCION_PREGUNTA = 0;
                $preguntaAccion->save();

                $requestObj = new Request(array('_iddepende' => $request->PREOPC_ID ));

                return $this->preguntas_hijas($requestObj, $pregunta->PRED_ID );
            }

            $lstPreguntas = [];

            $datos = DB::select('SELECT *, (SELECT DISTINCT COUNT(*) FROM pregunta pr, pregunta_accion pa WHERE pr.PREG_ID = pa.PREA_ID AND pa.PREG_ID = p.PREG_ID) AS \'HIJOS\' FROM sector s INNER JOIN
            pregunta p ON p.SECT_ID = s.SECT_ID INNER JOIN seccion_formulario sf ON p.SECF_ID = sf.SECF_ID INNER JOIN tipo_entrada te on te.TIPE_ID = p.TIPE_ID
            WHERE preg_id = ?', [$pregunta->PREG_ID]);

            foreach($datos as $preg){
                $preguntaItem = $this->GetCustomPregunta($preg);
                array_push($lstPreguntas, $preguntaItem);
            }

            return view('main.preguntas.item-preguntas', compact('lstPreguntas'));

        });
    }


    public function data_detalle($id, $contenedor = ''){

        $pregunta = Pregunta::where('PREG_ID', $id)
        ->join('sector', 'sector.SECT_ID', '=', 'pregunta.SECT_ID')
        ->join('tipo_entrada', 'tipo_entrada.TIPE_ID', '=', 'pregunta.TIPE_ID')
        ->join('seccion_formulario', 'seccion_formulario.SECF_ID', '=', 'pregunta.SECF_ID')
        ->select('pregunta.*', 'sector.SECT_NOMBRE', 'tipo_entrada.TIPE_ENTRADA', 'seccion_formulario.SECF_NOMBRE', 'sector.SECT_NOMBRE as \'nombre_padre\''  )->first();

        $pregPadre = \DB::select('SELECT pregunta.PREG_NOMBRE FROM pregunta WHERE pregunta.PREG_ID = \''.$pregunta->PRED_ID.'\' AND pregunta.PRED_ID > 0');
        $pregunta->nombre_padre = ( sizeof($pregPadre) > 0 ? $pregPadre[0]->PREG_NOMBRE : "");

        $datos = [
            'info' => $pregunta,
            'accion'   => 'actualizar',
            'contenedor' => $contenedor
        ];
        return view('main.preguntas.detalle-pregunta', compact('datos'));
    }


    public function preguntas_hijas(Request $request, $id)
    {

        $PREG_ID = $id; // pregunta
        $PREO_ID = $request->_iddepende; // opcion

        $lista = [];
        if ($PREO_ID > 0) {
            $lista = \DB::select('SELECT DISTINCT P.*, TE.TIPE_ENTRADA, po.PREO_ID, po.OPCI_NOMBRE FROM pregunta P, pregunta_accion PA, tipo_entrada TE, pregunta_opcion po WHERE P.PREG_ID = PA.PREG_ID_DEPENDE AND TE.TIPE_ID = P.TIPE_ID AND  PA.PREG_ID = '.$PREG_ID.' and po.PREG_ID = '.$PREG_ID.' and PA.PREO_ID = po.PREO_ID and po.PREO_ID ='.$PREO_ID);
        } else {
            $lista = \DB::select('SELECT DISTINCT P.*, TE.TIPE_ENTRADA FROM pregunta P, pregunta_accion PA, tipo_entrada TE WHERE P.PREG_ID = PA.PREG_ID_DEPENDE AND TE.TIPE_ID = P.TIPE_ID AND  PA.PREG_ID = '.$PREG_ID);
        }


        $pregunta = Pregunta::find($PREG_ID);
        $datos = [
            'info' => $lista,
            'pregunta' => $pregunta,
            'opcion_id' => $PREO_ID
        ];

        return view('main.preguntas.preguntas-hijas', compact('datos'));
    }


    public function vista_previa($id){

        $lstOpciones = [];
        $pregunta = Pregunta::find($id);
        $input_type = "";

        switch ($pregunta->TIPE_ID) {
            case 1://automatico
                $input_type = 'text';
                break;

            case 2://seleccion
                $input_type = 'seleccion';
                $lstOpciones = \DB::select('select * from pregunta_opcion where PREG_ID = \''.$id.'\' and PREO_ACTIVO = \'1\'');
                break;

            case 3://texto
                $input_type = 'text';
                break;
            case 4://entero
                $input_type = 'number';
                break;
            case 5://decimal
                $input_type = 'text';
                break;
            case 6://fecha
                $input_type = 'date';
                break;
            case 7://seleccion multiple
                $input_type = 'text';
                break;
            case 8://calculado
                $input_type = 'text';
                break;
            case 9://documento adjunto
                $input_type = 'file';
                break;

            default:
                $input_type = 'text';
                break;
        }

        $datos = [
            'pregunta' => $pregunta,
            'list_opciones' => $lstOpciones,
            'input_type' => $input_type
        ];
        //\Log::info(  json_encode($pregunta) );
        return view('main.preguntas.vista-previa', compact('datos'));
    }

    public function eliminar($id){
        $pregunta = Pregunta::find($id);

        $mensajeModal = "";
        $tituloModal = "";
        $icono = "";
        $nombreBtn = "";

        if ($pregunta->PREG_ACTIVO == 0) {
            $mensajeModal = "reintegrar";
            $tituloModal = "Incluir";
            $icono = "plus";
            $nombreBtn = "Agregar";
        } else {
            $mensajeModal = "dar de baja";
            $tituloModal = "Archivar ";
            $icono = "archive";
            $nombreBtn = "Archivar";
        }
        $datos = [
            'pregunta' => $pregunta,
            'mensajeModal' => $mensajeModal,
            'tituloModal' => $tituloModal,
            'icono' => $icono,
            'nombreBtn' => $nombreBtn,
        ];
        return view('main.preguntas.eliminar', compact('datos'));
    }


    public function eliminar_confirmacion(Request $request){
        $pregunta = Pregunta::find($request->idPregunta);

        $pregunta->PREG_ACTIVO = ($pregunta->PREG_ACTIVO == 0) ? 1 : 0;
        $pregunta->save();
        return $this->data_detalle($pregunta->PREG_ID);
    }
}
