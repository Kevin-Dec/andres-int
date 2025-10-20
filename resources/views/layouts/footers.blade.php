{{-- 1. LIBRERÍAS CORE --}}
<script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

{{-- ========================================================== --}}
{{-- 2. FIX: AÑADIR SWEETALERT2- (PARA QUE 'Swal' SEA DEFINIDO) --}}
{{-- ========================================================== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- 3. OTROS PLUGINS --}}
<script src="{{ asset('js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('js/localization/messages_es.js') }}"></script>

{{-- NO CARGAR DATEPICKER GLOBALMENTE SI NO SE USA EN TODAS LAS PÁGINAS --}}
{{-- <script src="{{ asset("js/datepicker.js") }}" type="text/javascript"></script> --}}

{{-- 4. SCRIPTS DE LA APLICACIÓN --}}
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>