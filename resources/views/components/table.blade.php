
    <div class="card p-0" id="{{isset($idCardTable) ? $idCardTable : 'card-table' }}">
        <div class="card-header">
            <h3 class="card-title"> {{isset($titulo) ? $titulo : ''}} </h3>
            <div class="col-12 m-0 p-0">

                <div class="col-12 ms-auto text-end">

                    <div class="d-flex justify-content-end">

                        @if (isset($filtros))
                            <select class="form-control" id="OpcionBuscar">
                                @foreach ($filtros as $item)
                                    <option value="{{$item[0]}}">{{$item[1]}}</option>
                                @endforeach
                            </select>
                        @endif

                        <div class="me-2 {{isset($classBuscar) ? $classBuscar : ''}}">
                            <div class="input-icon">
                                <input type="text" id="{{isset($IdBuscar) ? $IdBuscar: "Buscador"}}" class="form-control" placeholder="Buscar..."
                                {{isset($accionBuscar) ? $accionBuscar: ""}} >
                                <span class="input-icon-addon">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                        </div>
                        <div>
                            @if (isset($btnAdicionales)) {{$btnAdicionales}} @endif
                        </div>
                    </div>
                </div>

                @if (isset($divAdd)) {{$divAdd}} @endif
            </div>
        </div>

        <div class="table-responsive">
            @csrf
            <table class="table card-table table-vcenter text-nowrap" id="data-table">
                <thead>
                    <tr>
                        {{$header}}
                    </tr>
                </thead>
                <tbody class="contentPager" @if (isset($idTabla)) id="{{$idTabla}}" link='#{{$idTabla}}'
                @else id="TableBody" link='#TableBody' @endif >
                    {{$body}}
                </tbody>
            </table>
        </div>

    </div>
