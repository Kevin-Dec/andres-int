@extends('layouts.template')
@section('tittle', 'AYUDA')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <x-modal>
        <x-slot name="title">Nuevo</x-slot>
        <x-slot name="mb_data">loading...</x-slot>
    </x-modal>
@endsection
