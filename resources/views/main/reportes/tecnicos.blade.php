<script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.min.js") }}" type="text/javascript"></script>
{{-- MODAL TECNICOS --}}
<h4 class="font-weight-bold my-0 py-0 pb-2" style="color: #7F7F7F">Reporte Tecnicos</h4>
<div class="ms-auto text-muted" id="filtrador">
    <form method="POST" action="{{ route('reporte-tecnicos.tecnicos') }}" name="filtrar">
        @csrf
        <div class="form-group row row-filters">
            <div class="col-md-4 text-right">
                <input type="search" name="searcht" value="{{ request('searcht') }}" class="form-control form-control-sm-3" placeholder="Buscar...">
            </div>
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="desde" id="from" placeholder="Desde" value="{{ request('desde') }}" required>
            </div>
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="hasta" id="to" placeholder="Hasta" value="{{ request('hasta') }}" required>
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="form-control btn btn-danger" formtarget="_blank" id="btnEnviar">Generar</button>
            </div>
        </div>
    </form>
</div>