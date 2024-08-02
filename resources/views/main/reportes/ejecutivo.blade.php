<script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.min.js") }}" type="text/javascript"></script>
{{-- MODAL EJECUTIVO --}}
<h4 class="font-weight-bold my-0 py-0 pb-2" style="color: #7F7F7F">Reporte Ejecutivo</h4>
<div class="ms-auto text-muted" id="filtrador">
    <form method="GET" action="{{ route('reporte-ejecutivo.ejecutivo') }}" name="filtrar">
        
        <div class="form-group row row-filters">
            <div class="form-dates col-md-5 text-right">
                <input type="text" class="form-control form-control-sm-3" name="start" id="from" value="{{ request('start') }}" placeholder="Desde">
            </div>
            <div class="form-dates col-md-5 text-right">
                <input type="text" class="form-control form-control-sm-3" name="end" id="to" value="{{ request('end') }}" placeholder="Hasta">
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="form-control btn btn-danger" formtarget="_blank" id="btnEnviar">Generar</button>
                {{-- <a class="form-control btn btn-danger" target="_blank" href="{{ route('reporte-ejecutivo.ejecutivo') }}">Ejecutivos</a> --}}
            </div>
        </div>
    </form>
</div>