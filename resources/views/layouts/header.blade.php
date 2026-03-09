<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- ¡AGREGA ESTA LÍNEA! -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
<title>SEA - Sistema de evaluación ambiental</title>

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/helper.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
{{-- La línea de 'inicio.css' da 404, puedes comentarla o arreglar la ruta --}}
{{-- <link rel="stylesheet" href="{{ asset('css/inicio.css') }}"> --}}

<link rel="icon" type="image/png" sizes="16x16" href="{{asset('images/icono2.png')}}">