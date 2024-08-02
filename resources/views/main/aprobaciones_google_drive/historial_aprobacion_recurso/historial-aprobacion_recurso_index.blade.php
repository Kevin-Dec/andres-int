<div class="card">

    <div class="card-body">
        <h3 style="color: gray">Historial de aprobaciones</h3>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap" id="data-table-historialAprobacion">
                <thead>
                    <tr>
                        <th>TIPO_APROBACION</th>
                        <th>TECNICO SOLICITÓ</th>
                        <th>USUARIO APROBÓ</th>
                        <th>FECHA_SOLICITUD</th>
                        <th>FECHA_RESPUESTA</th>
                        <th>COMENTARIOS SOLICITUD</th>
                        <th>RESPUESTA</th>
                        <th>ESTADO</th>
                    </tr>
                </thead>
                <tbody id="historialAprobacionList" class="contentPagerProgramacion" link="#aprobacionList" >
                      @include('main.aprobaciones_google_drive.historial_aprobacion_recurso.historial-aprobacion_recurso_data')
                </tbody>
            </table>
        </div>
    </div>
</div>
