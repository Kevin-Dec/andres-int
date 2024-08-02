<div class="modern-table">
    <div class="table-row header">
        <div class="table-cell-small">NAME</div>
        <div class="table-cell-small">TYPE</div>
    </div>

    @foreach($directoriosDrive as $drive)

      <div class="table-row" id="directorioDrive{{ $drive->PATH }} }}" onclick="loadSubDirectories('{{ $drive->PATH }}')" onmouseover="cambiarColor(this)" onmouseout="resetearColor(this)">
            <div class="table-cell-small"><i class="fa fa-folder" aria-hidden="true" style="width: 30px;height:30px"></i>     {{$drive->NAME }}</div>
            <div class="table-cell-small">{{  $drive->TYPE}}</div>
            <div class="table-cell-small">
            </div>
            <div class="table-cell">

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
            padding: 5px;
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


        function loadSubDirectories(path) {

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
