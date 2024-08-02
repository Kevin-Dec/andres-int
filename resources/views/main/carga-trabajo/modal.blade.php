<script>

    $('#DataFree').sortable({
        group: {
            name: "preguntas-list",
            pull: true,
            put: true
        },
        animation: 150,
        easing: "cubic-bezier(0.895, 0.03, 0.685, 0.22)",
        chosenClass: "bg-primary",
        onAdd: (evento) => {

            $('#btnAddAll').attr('disabled', false);
            let id = $(evento.item).attr('id');
            let seccion = $('#divSeccion').attr('padre');

            //MakeRequestData('' + "/" + seccion + '/' + id, '');
        },
    });

    $('#DataAdded').sortable({
        group: {
            name: "preguntas-list",
            pull: true,
            put: true
        },
        animation: 150,
        easing: "cubic-bezier(0.895, 0.03, 0.685, 0.22)",
        chosenClass: "bg-primary",
        onAdd: (evento) => {

            $('#btnRemoveAll').attr('disabled', false);
            /*let id = $(evento.item).attr('id');
            let seccion = $('#divSeccion').attr('padre');

            MakeRequestData('' + "/" + seccion + '/' + id, '');*/
        },
        onUpdate: (evento) => {
            //actualiza al mover
            /*let id = ($(evento.item).attr('id'));

            MakeRequestData('', '', false, '', 'POST', -1, '', false, false,
            ['id/' + id, 'inicio/' + evento.oldDraggableIndex, 'fin/' + evento.newIndex, 'padre/' + ($(evento.item).attr('padre')) ]);*/
        },
    });

    function AddAll(){

        $('#DataAdded').append($('#DataFree').html());
        $('#DataFree').html('');
        $('#btnRemoveAll').attr('disabled', false);
        $('#btnAddAll').attr('disabled', true);
    }

    function RemoveAll(){

        $('#DataFree').append($('#DataAdded').html());
        $('#DataAdded').html('');
        $('#btnRemoveAll').attr('disabled', true);
        $('#btnAddAll').attr('disabled', false);
    }


    function SaveInfo(){
        let data = '';
        $('#Instituciones').val('');

        $('#DataAdded .institucion').each(function(){
            data += '|' + $(this).html();
        });

        $('#Instituciones').val(data);

        MakeRequestData('{{route('cargatrabajo.save')}}', '#item-{{$Info->id}}',  true, '#bigmodal-used', 'POST',
        3, '#FrmCargaTrabajo', true, true)
    }

</script>

<style>
    .scroll{
        overflow-y: scroll;
    }
</style>

<x-modal-card>

    @slot('titulo')
        Formulario de edicion
    @endslot

    @slot('body')
        <form class="row" id="FrmCargaTrabajo">
            @csrf

            <input type="hidden" value="{{$Info->id}}" name="id">

            <div class="form-group col-xl-6 col-md-6 col-sm-12">
                <label class="form-label"><strong>Bandera de referencia:</strong></label>
                <select name="" id="prdx" class="form-control">
                    <option value="">--Seleccionar--</option>
                    <option {{ $Info->PRDX2 == 'A' ? 'selected' : '' }} value="A">A</option>
                    <option {{ $Info->PRDX2 == 'B' ? 'selected' : '' }} value="B">B</option>
                    <option {{ $Info->PRDX2 == 'C' ? 'selected' : '' }} value="C">C</option>
                    <option {{ $Info->PRDX2 == 'D' ? 'selected' : '' }} value="D">D</option>
                    <option {{ $Info->PRDX2 == 'E' ? 'selected' : '' }} value="E">E</option>
                    <option {{ $Info->PRDX2 == 'F' ? 'selected' : '' }} value="F">F</option>
                </select>
            </div>

            <div class="form-group col-xl-6 col-md-6 col-sm-12 mb-4">
                <label class="form-label"><strong>Comentarios:</strong></label>
                <textarea name="Comentario" id="" class="form-control" rows="10">{{$Info->COMENTARIOS}}</textarea>
            </div>

            <div class="col-xl-5 col-md-5 col-sm 12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Disponibles</h5>
                    </div>

                    <div class="card-body">
                        <div id="DataFree" class="scroll" style="height: 70vh;">
                            @include('main.carga-trabajo.result-asing')
                        </div>
                    </div>

                </div>
            </div>

            <input type="hidden" name="Instituciones" id="Instituciones" value="">

            <div class="col-xl-2 col-md-2 col-sm-12 d-flex align-items-center">
                <div>
                    <button type="button" onclick="AddAll()" id="btnAddAll" class="btn btn-success mb-2">
                         <i class="fas fa-plus"></i> &nbsp; Agregar todos </button>
                    <button type="button" onclick="RemoveAll()" id="btnRemoveAll" disabled class="btn btn-danger mt-2">
                        <i class="fas fa-trash"></i> &nbsp; Eliminar todos </button>
                </div>
            </div>

            <div class="col-xl-5 col-md-5 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Elegidos</h5>
                    </div>

                    <div class="card-body">
                        <div id="DataAdded" class="scroll" style="height: 70vh;">

                        </div>
                    </div>

                </div>
            </div>


        </form>
    @endslot

    @slot('opciones')
        <button class="btn btn-success"
        onclick="SaveInfo()">
            <i class="fas fa-save"></i> &nbsp; Guardar
        </button>

        <button class="btn btn-danger ms-3">
            <i class="fas fa-times"></i> &nbsp; Cancelar
        </button>

    @endslot
</x-modal-card>
