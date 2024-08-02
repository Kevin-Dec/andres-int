@extends('layouts.template')
@section('tittle', 'INICIO')
@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">{{$info->ASUNTO}}</div>
        </div>
        <div class="card-body">
            {!! $info->CUERPO_CORREO !!}
        </div>
    </div>
@endsection
