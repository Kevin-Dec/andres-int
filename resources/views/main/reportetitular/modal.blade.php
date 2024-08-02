<script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.js") }}" type="text/javascript"></script>
<script src="{{ asset("js/bootstrap-datepicker.min.js") }}" type="text/javascript"></script>
{{-- MODAL TITULARES --}}
<h4 class="font-weight-bold my-0 py-0 pb-2" style="color: #7F7F7F">Reporte Titulares</h4>
<div class="ms-auto text-muted">
    <form method="POST" action="{{ route('reporte-titulares.titulares') }}" id="Formfecha">
        @csrf
        <div class="form-group row row-filters">
            <div class="col-md-4 text-right">
                <select name="estado" id="estado" class="form-select" required>
                    @foreach(trans('user.filters.estados') as $value => $text)
                        <option value="{{ $value }}"{{ request('estado') == $value ? ' selected' : '' }}>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="from" id="from" placeholder="Desde" value="{{ request('from') }}" required>
            </div>
            <div class="form-dates col-md-3 text-right">
                <input type="text" class="form-control form-control-sm-3" name="to" id="to" placeholder="Hasta" value="{{ request('to') }}" required>
            </div>
            <div class="form-group col-md-2 text-right">
                <button type="submit" class="form-control btn btn-danger" formtarget="_blank" id="filtrar">Generar</button>
            </div>
        </div>
    </form>
</div>