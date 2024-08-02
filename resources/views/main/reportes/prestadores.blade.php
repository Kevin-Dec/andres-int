<script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.min.js") }}" type="text/javascript"></script>
{{-- MODAL PRESTADORES --}}
<h4 class="font-weight-bold my-0 py-0 pb-2" style="color: #7F7F7F">Reporte Prestadores</h4>
<div class="ms-auto text-muted" id="filtrador">
    <form method="POST" action="{{ route('reporte-prestadores.prestadores') }}" name="filtrar">
        @csrf
        <div class="form-group row row-filters">
            <div class="col-md-3 text-right">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm-3" placeholder="Buscar...">
            </div>
            <div class="col-md-3 text-right">
                <select name="departamento" id="departamento" class="form-select" required>
                    @foreach(trans('user.filters.departamento') as $value => $text)
                        <option value="{{ $value }}"{{ request('departamento') == $value ? ' selected' : '' }}>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="inicio" id="from" value="{{ request('inicio') }}" placeholder="Desde" required>
            </div>
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="fin" id="to" value="{{ request('fin') }}" placeholder="Hasta" required>
            </div>
            <div class="form-group col-md-2 mt-1">
                <button type="submit" class="form-control btn btn-danger" formtarget="_blank" id="btnEnviar">Generar</button>
            </div>
        </div>
    </form>
</div>