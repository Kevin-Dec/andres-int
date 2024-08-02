<div class="card">
    <div class="d-flex justify-content-between m-3">
        <a onclick="abrirModal('{{route('preguntas.editar', 0 )}}', null ,'POST', {{ $datos['pregunta']->PREG_ID }}, 'si', {{ $datos['pregunta']->SECF_ID }}, {{ $datos['pregunta']->SECT_ID }}, {{ $datos['opcion_id'] }})" class="btn btn-primary" data-toggle='tooltip' title="Agregar"> Nuevo &nbsp; <i class="fas fa-plus"></i></a>
        <a onclick="abrirModal('{{route('preguntas.configuracion', $datos['pregunta']->PREG_ID)}}')" class="btn btn-light" data-toggle='tooltip' title="Regresar"> <i class="fas fa-chevron-left"></i> &nbsp; Regresar </a>    
    </div>

    @if (count($datos['info']) == 0)
    <h4 class="text-muted text-center mt-3">No se encontraron registros</h4>
    @else
    <div class="card">

        <h3 class="text-muted text-center mt-3">Preguntas de la opción</h3>
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-striped" id="data-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>PREGUNTA</th>
                        <th>TIPO ENTRADA</th>
                        <th>LONGITUD</th>
                        <th>ID DEPENDE</th>
                        <th>CATEGORIZA</th>
                        <th>ORDEN</th>
                        <th>AYUDA</th>
                        <th>ACTIVA</th>
                        <th class="w-1"></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($datos['info'] as $key => $pregunta)
                    <tr>
                        <td>{{$pregunta->PREG_ID}}</td>
                        <td class="text-muted">{{$pregunta->PREG_NOMBRE}}</td>
                        <td class="text-muted">{{$pregunta->TIPE_ENTRADA}}</td>
                        <td class="text-muted">{{$pregunta->PREG_LONGITUD}}</td>
                        <td>{{$pregunta->PRED_ID}}</td>
                        <td class="text-muted">{{$pregunta->CATE_ID}}</td>
                        <td class="text-muted">{{$pregunta->PREG_ORDEN}}</td>
                        <td class="text-muted">{{$pregunta->PREG_AYUDA}}</td>
                        <td class="text-muted">{{$pregunta->PREG_ACTIVO}}</td>
                        <td>
                            <a onclick="abrirModal('{{route('preguntas.detalle', $pregunta->PREG_ID)}}')" class="btn" data-toggle='tooltip' title="Detalle"> <i class="text-info fas fa-file-alt"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
    @endif


</div>

<x-modal>
    <x-slot name="title">Preguntas</x-slot>
    <x-slot name="mb_data"> loading...</x-slot>
</x-modal>

