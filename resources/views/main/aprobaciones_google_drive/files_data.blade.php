<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('documentos-google') }}">MIS CARPETAS</a></li>
        <li class="breadcrumb-item " ><a href="#" onclick="loadPrincipal('{{ $pathPrincipal }}')">{{ $directorio }}</a></li>
        <li class="breadcrumb-item active"><a href="#">{{ $subdirectoryName }}</a></li>
        <li class="breadcrumb-item active"><a href="#">ARCHIVOS</a></li>
     </ol>
</nav>

<div class="modern-table">
    <div class="table-row header">
        <div class="table-header">NOMBRE</div>
        <div class="table-header"> </div>
        <div class="table-header">ACCIONES</div>

    </div>

    @foreach($files as $file)

    <div class="table-row" id="directorioDrive{{ $file['basename'] }} }}" onmouseover="cambiarColor(this)" onmouseout="resetearColor(this)">
          @if($file['mimetype']  != 'application/pdf')
               <div class="table-cell-small"><i class="fa fa-file-word" aria-hidden="true" style="height: 30px;width:30px; color : blue"></i>     {{ $file['name']}}</div>
          @else
               <div class="table-cell-small"><i  class="fa fa-file-pdf" aria-hidden="true" style="height: 30px;width:30px; color:red"></i>     {{ $file['name']}}</div>
          @endif

          <div class="table-cell-small">

          </div>

          <div class="table-cell">
                <button  class="action-btn" id="iditDocDrive" onclick="editarDocuDrive('{{ $file['basename'] }}')" style="display: block"><i class="fas fa-edit"></i> Editar</button>

                <a href='#' onclick="openModalVarios('{{ route('historial_aprobaciones.recurso-file',[$file['basename']])}}','GET')" class="btn btn-outline-info" >
                    <i class="fa fa-history" aria-hidden="true"></i>&nbsp;Historial
                </a>

                <button class="btn colorSea text-white heartBeat" onclick="MakeRequestData('{{route('modal_aprobacion',[$file['basename']])}}', '#bigmodal-content', true, '#bigmodal-used')"><i class="fas fa-plus"></i>&nbsp Solicitar validación</button>

                @if ( $file['mimetype']  != 'application/pdf')
                    <button class="btn btn-danger" style="color:white" onclick="convertirPDF('{{ $file['basename'] }}','{{ $file['path'] }}')"><i class="fa fa-file-pdf" aria-hidden="true"></i>&nbsp Generar PDF</button>
                @else

                @endif
          </div>

      </div>
  @endforeach
</div>

<style>
        .modern-table {
            width: 100%;
        }

        .table-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #f2f2f2;
            border-radius: 0px;
            padding: 4px;
            margin-bottom: 8px;
        }

        .header {
            font-weight: bold;
            background-color: #ddd;
        }

        .table-header {
            font-weight: bold;
            padding: 10px;
            color: #000;
            border-radius: 8px;
            background-color: transparent;
            margin: 0;
            box-sizing: border-box;
            font-size: 14px;
        }

        .table-cell-small {
            flex: 1.5;
            padding: 10px;
            min-width: 0;
            font-size: 14px;
            margin: 0;
            box-sizing: border-box;
            font-size: 14px;
        }

        .table-cell {
            flex: 1;
            padding: 4px;
            min-width: 0;
        }

        .action-btn {
            background-color: #26a69a;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            padding: 8px 8px;
            font-size: 14px;
            cursor: pointer;
            margin-left: 4px;
            margin-bottom: 10px;

        }

        .close-btn {
            background-color: #fe5e41;
        }

        .edit-btn {
            background-color: #ffb300;

        }

        .completar-btn {
            background-color: #009688;
        }

        .action-btn i.material-icons {
            vertical-align: middle;
            margin-right: 4px;
        }


        .opciones {
            display: flex;
            background-color: #f9f9f9;
            border-radius: 4px;
            padding: 8px;
            margin-top: 0px;
        }

        .opciones-columna {
            flex: 1;
            padding: 4px;
        }


        :root {
            --color-green: #00a878;
            --color-red: #dcdcdc;
            --color-button: #fdffff;
            --color-black: #000;
            --color-yellow : #a9d909;
        }



</style>


<script>
        function cambiarColor(element) {
            element.style.transform = "scale(1.01)";
            element.style.transition = "transform : .2s cubic-bezier(0.2, 0.7, 0.4, 1.5)";
            element.style.overflow = "hidden";
            element.style.backgroundColor = '#c2e7ff';
        }

        function resetearColor(element) {
            element.style.transform = "scale(1)";
            element.style.background = "#f2f2f2";
        }


        function editarDocuDrive(basename) {
            console.log(basename);
            LoadingAlert();

            $.ajax({
                type: "GET",
                url: '{{ route("editar.recurso")}}' + '/' + basename,
                success: function (data) {

                    window.open(data, "_blank");
                    window.focus();

                    Alerts.close();
                },
                error: function (error) {
                    alert("Error en la consulta");

                },
            });

        }


        function convertirPDF(basename, path) {
            console.log(path);

            LoadingAlert();

             var cadenaPath = path.split("/");
             var extraerPath = cadenaPath[0];

            console.log(cadenaPath[0]);


            $.ajax({
                type: "GET",
                url: '{{ route("pdf_google_export")}}' + '/' + basename,
                success: function (data) {

                    Alerts.close();
                    ShowAlert("Google", "El documento ha sido generado correctamente" , 'success', showButton = true);
                    loadFiles(extraerPath);
                },
                error: function (error) {
                    alert("Error en la consulta");

                },
            });

        }


        function loadFiles(path) {
            console.log(path);

            $.ajax({
                type: "GET",
                url: '{{ route("list-files-per-directories")}}' + '/' + path,
                success: function (data) {

                    $('#DivCarpetasDrive').html(data);

                },
                error: function (error) {
                    alert("Error en la consulta");
                },
            });
        }


        function loadPrincipal(path) {

            LoadingAlert();

            $.ajax({
                type: "GET",
                url: '{{ route("list-subdirectories-per-path")}}' + '/' + path,
                success: function (data) {

                    $('#DivCarpetasDrive').html(data);
                    Alerts.close();
                },
                error: function (error) {
                    alert("Error en la consulta");
                },
            });


        }

</script>
