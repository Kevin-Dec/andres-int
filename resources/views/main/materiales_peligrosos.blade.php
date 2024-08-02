@extends('layouts.template')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <iframe src="http://apps.marn.gob.sv/matpel/dga.aspx" width="100%" height="1000px" frameborder="0"></iframe>
@endsection
