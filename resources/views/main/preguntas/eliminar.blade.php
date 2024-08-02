
<div class="card">
    <div class="row">
        <div class="row row-0">
            <div class="col-3">
                <div class="w-100 h-100 d-flex justify-content-center ">
                    <i class="fas fa-exclamation-triangle text-warning fa-5x d-flex align-items-center h-auto"></i>
                </div>
            </div>

            <div class="col">
                <div class="card-body">
                    <form action="{{route('preguntas.eliminar-confirmacion')}}" method="post" id="form_data">
                        <div class="row">
                            @csrf
                            <input type="hidden" name="idPregunta" id="idPregunta" value="{{ $datos['pregunta']->PREG_ID }}">    
                         
                            <h4>{{ $datos['tituloModal'] }}</h4>    
                            <p>¿Está seguro de {{ $datos['mensajeModal'] }} el registro <strong> {{ $datos['pregunta']->PREG_NOMBRE }} </strong> ?</p>                            
                            
                            <div class="col-12 d-flex justify-content-end">
                                <a onclick="gurdar_data()" class="btn btn-primary mx-4" data-toggle='tooltip' title="{{ $datos['nombreBtn'] }}" >{{ $datos['nombreBtn'] }} &nbsp;<i class="text-light fas fa-{{ $datos['icono'] }}"></i> </a>
                                <a onclick="abrirModal('{{route('preguntas.detalle', $datos['pregunta']->PREG_ID )}}')" class="btn btn-danger" data-toggle='tooltip' title="Cancelar" >Cancelar &nbsp; <i class="text-light fas fa-times"></i> </a>
                            </div>
                        </div>             
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

