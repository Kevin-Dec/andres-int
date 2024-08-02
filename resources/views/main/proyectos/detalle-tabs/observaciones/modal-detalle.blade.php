<x-modal-card>

    @slot('titulo')
        Lista de observaciones
    @endslot

    @slot('body')
        <x-table>
            @slot('header')
                <td>Descripción</td>
                <td>Estudio</td>
                <td>Tipo</td>
            @endslot

            @slot('btnAdicionales')
            <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#NDObservacion">
                Nuevo &nbsp; <i class="fas fa-plus"></i>
            </button>


            @endslot

            @slot('divAdd')
                <div class="collapse col-12" id="NDObservacion">
                    <form id="FormDObservacion" class=" row m-2 mt-3" novalidate>
                        @csrf
                        <input type="hidden" name="Observacion" value="{{$Info->OBSE_ID}}">

                        <div class="form-group m-b-3 col-sm-12 col-md-4 col-xl-4 p-1">
                            <label>Descripción:</label>
                            <input type="text" name="Descripcion" class="form-control" required>
                        </div>

                        <div class="form-group m-b-3 col-sm-12 col-md-4 col-xl-4 p-1">
                            <label>Estudio:</label>
                            <select name="Estudio" id="" class="form-control" required>
                                <option value="" selected>Seleccionar</option>
                                @foreach ($Estudios as $item)
                                    <option value="{{$item->ESTU_ID}}">{{$item->ESTU_NOMBRE}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group m-b-3 col-sm-12 col-md-4 col-xl-4 p-1">
                            <label>Tipo:</label>
                            <select name="Tipo" id="" class="form-control" required>
                                <option value="" selected>Seleccionar</option>
                                <option value="Tecnicas">Tecnicas</option>
                                <option value="Legales">Legales</option>
                            </select>
                        </div>

                        <div class="text-end">

                            <button class="btn btn-primary" type="button"
                            onclick="MakeRequestData('{{route('save-detalle-obse')}}', '#TableDObservaciones', true, '', 'POST',
                           6, '#FormDObservacion')">
                                <i class="fas fa-save"></i> &nbsp; Guardar
                            </button>
                        </div>
                    </form>
                </div>
            @endslot


            @slot('idTabla')
                TableDObservaciones
            @endslot

            @slot('body')
                @include('main.proyectos.detalle-tabs.observaciones.item-detalle')
            @endslot


        </x-table>
    @endslot

    @slot('opciones')
        <button class="btn btn-danger"  data-bs-dismiss="modal">
            <i class="fas fa-times"></i> &nbsp; &nbsp; Cancelar
        </button>
    @endslot

</x-modal-card>
