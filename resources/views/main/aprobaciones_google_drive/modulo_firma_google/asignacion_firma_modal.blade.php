<div class="card">
    <div class="card-body">
        <div id="selection-box" style="position: absolute; border: 2px dashed #000; pointer-events: none; display: none;"></div>

      @if ( $completado == 0)

            <div class="col-sm-12 col-md-12">

                   <div class="alert alert-primary d-flex align-items-center" role="alert" style="background-color: #cfe2ff; color: #084298">
                        <i class="fa fa-info-circle heartBeat" style="width: 40px; height:40px" aria-hidden="true"></i>
                        <div>
                            Ten en cuenta que al asignar los firmantes, deben ser agregados en el orden de firma correspondiente. Verificar cada usuario antes de agregar.
                            Una vez validada la lista de firmantes ya no se pueden quitar y automáticamente inicia el proceso de firma.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asignar usuarios firmantes: </label>
                        <select class="form-select selectBusqueda" style="width: 100%" name="usuarioFirma" id="usuarioFirma" required>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->USUA_ID }}">{{$usuario->USUA_NOMBRE}}</option>
                            @endforeach
                        </select>
                    </div>
            </div>

            <button id="agregarUsuario" class="btn colorSea text-white" onclick="asignarUsuario()">Asignar</button>&nbsp;
            <button id="validarFirmantes" class="btn colorSea text-white" onclick="validarFirmantes({{$solicitudFirmaId}})">Validar firmantes</button>

      @endif

      <input hidden id="solicitudFirmaId" value="{{$solicitudFirmaId}}"></input>&nbsp;

    </br>

        <div id="usuariosAsignadosFirmantes" class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table-aprobacion">
                <thead>
                    <tr>
                        <th>USUARIO</th>
                        <th>ORDEN</th>
                        <th>PROCESO DE FIRMA</th>
                        <th>COMENTARIO</th>
                        <th>TIPO FIRMA</th>
                        <th>FECHA_ASIGNACION</th>
                        <th>FECHA_COMPLETADO</th>
                        @if ($completado == 0)
                         <th>ACCIONES</th>
                        @endif


                    </tr>

                </thead>
                <tbody id="asignacionesFirmaUsuarios" class="contentPagerSolicitudesFirma" link="#asignacionesFirmaUsuarios" >

                    @include('main.aprobaciones_google_drive.modulo_firma_google.asignacion_firma_data')
                </tbody>
            </table>
        </div>
    </div>
</div>


<script type="text/javascript">

            $(document).ready(function() {
                $('.selectBusqueda').select2({
                });
            });


     function asignarUsuario() {

        var solicitudFirmaId = document.getElementById("solicitudFirmaId");
        var usua_id = document.getElementById("usuarioFirma");

        var selectedIndex = usua_id.selectedIndex;

        var usuarioSeleccionado = usua_id.options[selectedIndex].text;

        Swal.fire({
                title: "<span style='font-size: 25px;'>¿Estás seguro de asignar como firmante al siguiente usuario?</span>",
                html: "<span style='font-size: 25px; font-weight: bold; color: green'>" + "=>" + usuarioSeleccionado + "</span>",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#008000",
                cancelButtonColor: "#656d77",
                confirmButtonText: "Si, estoy seguro!"
                }).then((result) => {
                if (result.isConfirmed) {
                       LoadingAlert();
                        $.ajax({
                            type: "GET",
                            url: '{{ route("google.usuariosFirmanteSave")}}' + '/' + solicitudFirmaId.value + '/' + usua_id.value,
                            success: function (data) {

                                if(data == 0) {
                                    Alerts.close();

                                    Swal.fire({
                                    title: '¡Error!',
                                    text: 'El usuario que intenta agregar ya existe en la lista de firmantes!',
                                    icon: 'error'
                                    });


                                } else {
                                    var tipoFirma = '';
                                    var clase = '';
                                    var estilo = '';

                                    if (data.TIPO_FIRMA == 1) {
                                        tipoFirma = 'Certificada';
                                        clase = 'class="badge bg-primary"';
                                        estilo = 'style="border : 1px solid blue"';
                                    } else {
                                        tipoFirma = 'Simple';
                                        clase='class="badge bg-light"';
                                        estilo = 'style="color: black;border : 1px solid gray"';
                                    }

                                    var nuevaFila = '<tr>' +
                                                '<td class="text-wrap" style="width: 500px;">' +
                                                    '<h4 class="font-weight-bold my-0 py-0">' + data.USUA_NOMBRE + '</h4>' +
                                                '</td>' +
                                                '<td>' +
                                                    '<h4 class="font-weight-bold my-0 py-0">' + data.ORDEN_FIRMA + '</h4>' +
                                                '</td>' +
                                                '<td class="text-wrap" style="width: 500px;">' +
                                                    '<h4 class="font-weight-bold my-0 py-0"><span class="badge bg-info text-white">Pendiente</span></h4>' +
                                                '</td>' +

                                                '<td class="text-wrap" style="width: 500px;">' +
                                                    '<h4 class="font-weight-bold my-0 py-0"><span >-</span></h4>' +
                                                '</td>' +

                                                '<td class="text-wrap" style="width: 500px;">' +
                                                    '<h4 class="font-weight-bold my-0 py-0"><span'+ ' ' + clase + ' ' + estilo +'>'+ tipoFirma +'</span></h4>' +
                                                '</td>' +

                                                '<td class="text-wrap" style="width: 500px;">' +
                                                    '<h4 class="font-weight-bold my-0 py-0">'+ '-' + '</h4>' +
                                                '</td>'+

                                                '<td class="text-wrap" style="width: 500px;">' +
                                                    '<h4 class="font-weight-bold my-0 py-0">'+ '-' + '</h4>' +
                                                '</td>' +
                                                '<td>' +
                                                    '<a href="#" onclick="" class="btn colorSea text-white">' +
                                                        '&nbsp;Quitar' +
                                                    '</a>' +
                                                '</td>' +
                                            '</tr>';


                                        $('#asignacionesFirmaUsuarios').append(nuevaFila);

                                        var filaSinDatos = document.getElementById("sinDatos");

                                        if(filaSinDatos) {
                                            filaSinDatos.style.display = "none";
                                        }

                                        Alerts.close();
                                        Swal.fire({
                                            title: "¡En hora buena!",
                                            text: "El firmante ha sido agregado con éxito",
                                            icon: "success"
                                        });

                                }

                            },

                            error: function (error) {
                                alert("Error en la consulta");
                            },
                        });

                }
        });


     }

     function validarFirmantes(idSolicitudFirma) {

            Swal.fire({
                title: "<span style='font-size: 25px;'>¿Estás seguro de validar la lista de firmantes?</span>",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#008000",
                cancelButtonColor: "#656d77",
                confirmButtonText: "Si, estoy seguro!"
                }).then((result) => {
                if (result.isConfirmed) {

                    LoadingAlert();
                    $.ajax({
                    type: "GET",
                    url: '{{ route("google.validarFirmantes")}}' + '/' + idSolicitudFirma ,
                    success: function (data) {

                        Alerts.close();


                        if(data == 0) {

                            Swal.fire({
                            title: '¡Error!',
                            text: 'No puede validar una lista de firmantes vacia',
                            icon: 'error'
                            });

                        } else {

                            Swal.fire({
                            title: '¡Bien hecho!',
                            text: 'Lista de firmantes validada correctamente!',
                            icon: 'success'
                            });

                            location.reload(true);


                        }

                    },

                    error: function (error) {
                        alert("Error en la consulta");
                    },
                });

                }
               });

     }


</script>









