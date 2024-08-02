<script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.min.js") }}" type="text/javascript"></script>
{{-- MODAL PROYECTOS --}}
<h4 class="font-weight-bold my-0 py-0 pb-2" style="color: #7F7F7F">Reporte Proyectos</h4>
<div class="ms-auto text-muted" id="filtrador">
    
    <form method="POST" action="{{ route('reporte-proyectos.proyectos') }}" name="filtrar">
        @csrf
        <div class="form-group row row-filters">
            <div class="col-md-4 text-right">
                <select name="estado" id="estado" class="form-select" required>
                    @foreach(trans('user.filters.estadosp') as $value => $text)
                        <option value="{{ $value }}"{{ request('estado') == $value ? ' selected' : '' }}>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="start" id="from" placeholder="Desde" value="{{ request('start') }}" required>
            </div>
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="end" id="to" placeholder="Hasta" value="{{ request('end') }}" required>
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="form-control btn btn-danger" formtarget="_blank" id="btnEnviar">Generar</button>
            </div>
        </div>
    </form>
</div>