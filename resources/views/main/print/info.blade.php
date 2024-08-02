
<div class="col-12">

    <div style="text-align:center; width:100%;" class="ml-5"><img width="360" src="{{asset('images/membretemarn.png')}}"></div>


    @php
        $arrayMeses = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');

        $fechaCadena=date('d')." de ".$arrayMeses[date('m')-1]." de ".date('Y');
    @endphp

    <div style="text-align:right; width:100%;">San Salvador, {{$fechaCadena}}</div>
    @php
        $idProyectoCadena='';

        $Tipo_Proyecto='Formulario proyecto nuevo';
        if ($Proyecto->PROY_TIPOENTRADA == 'MODIFICACION'){
            $Tipo_Proyecto = 'Formulario modificación de proyecto';
        }

        if ($Proyecto->PROY_INICIALIDENTIFICADOR == 'DGA'){
            $idProyectoCadena = $Proyecto->PROY_INICIALIDENTIFICADOR . $Proyecto->PROY_IDENTIFICADOR;
        }

        if ($Proyecto->PROY_INICIALIDENTIFICADOR == 'NFA'){
            $idProyectoCadena = $Proyecto->PROY_INICIALIDENTIFICADOR . $Proyecto->PROY_IDENTIFICADOR . '-' . $Proyecto->PROY_ANIOIDENTIFICADOR;
        }
    @endphp


    <b>PROYECTO {{$idProyectoCadena}}</b>
    <br><br>

    <h3><b>{{$Tipo_Proyecto}}</b></h3>
    <br>

    <div class="col-12 m-0 p-0 row mt-3 mb-3">
        <div class="font-weight-bold">Información general del proyecto</div>
        <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
    </div>

    <table>
        <tr><td style='width:600px;'>Nombre de Entidad</td><td>{{$Proyecto->TITU_NOMBRE}}</td></tr>
        <tr><td style='width:600px;'>Actividad, obra o proyecto a realizar</td><td>{{$Proyecto->SECT_NOMBRE}}</td></tr>
        <tr><td style='width:600px;'>Nombre de la actividad, obra o proyecto</td><td>{{$Proyecto->PROY_NOMBRE}}</td></tr>
        <tr><td style='width:600px;'>Monto del proyecto (USD)</td><td>{{$Proyecto->PROY_MONTO}}</td></tr>
        <tr><td style='width:600px;'>Breve descripción</td><td style='text-align:justify;'>{{$Proyecto->PROY_DESCRIPCION}}</td></tr>
        <tr><td style='width:600px;'>Departamento donde esta ubicado el proyecto</td><td>{{$Proyecto->DEPA_NOMBRE}}</td></tr>
        <tr><td style='width:600px;'>Municipio donde esta ubicado el proyecto</td><td>{{$Proyecto->MUNI_NOMBRE}}</td></tr>
        <tr><td style='width:600px;'>Dirección exacta</td><td style='text-align:justify;'>{{$Proyecto->PROY_DIRECCION}}</td></tr>
        <tr><td style='width:600px;'>Coordenadas geográficas del proyecto</td><td style='text-align:justify;'>{{$Proyecto->PROY_UBICACION}}</td></tr>
    </table>

    @php
        $seccionAnterior = '';
        $idSeccionFormulario = 0;
    @endphp

        @foreach($Preguntas as $Pregunta)


            @if($Pregunta->SECF_ID != $seccionAnterior)
                </table>

                <div class="col-12 m-0 p-0 row mt-3 mb-3">
                    <div class="font-weight-bold">{{$Pregunta->SECF_NOMBRE}}</div>
                    <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
                </div>

                <table>
            @endif

            @php
            $resultado = $Pregunta->RESULTADO;
            if($Pregunta->SECF_ID == 4){
                if($resultado == 1){
                    $resultado = 'Si';
                }else{
                    $resultado = 'No';
                }
            }
            @endphp

            <tr class="col-12 mt-1 mb-1">
                <td style='width:600px;'>{{$Pregunta->PREG_NOMBRE}}</td>
                <td>{{$resultado}}</td>
            </tr>
            @php $seccionAnterior = $Pregunta->SECF_ID; @endphp
        @endforeach
        </table>




        <div class="col-12 m-0 p-0 row mt-3 mb-3">
            <div class="font-weight-bold">Sensibilidad al medio</div>
            <hr class="sidebar-divider colorSea col-12 justify-content-start m-0">
        </div>

        <div class="col-12 mb-4 mt-2">
            <div class="form-check">
                <label class="form-check-label text-justify small">
                    Doy fe de la veracidad de la información detallada en el presente formulario, cumpliendo con los requisitos de ley exigidos,razón por la cual asumo
                    la responsabilidad administrativa, civil o penal, incluida la posibilidad multa o pena privativa de libertad, que se deriven de la falsedad de este
                    instrumento, el cual tiene calidad de declaración jurada. Además de aceptar recibir las notificaciones oficiales via correo electronico.
                </label>
            </div>
        </div>
</div>

