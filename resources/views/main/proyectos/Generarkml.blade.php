{{-- <script language=Javascript> location.href='{{route('descargar-kml', [{$UrlArchivo}])}}' </script> --}}
<script language=Javascript> location.href='{{route('descargar-kml')}}?parametro={{ $UrlArchivo }}' </script>
