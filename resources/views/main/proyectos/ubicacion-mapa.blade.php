<x-modal-card>

    @slot('titulo')
    Ubicación del proyecto
    @endslot

    @slot('body')

        <div id="map" style="height: 500px;"></div>

    @endslot

    @slot('opciones')

    <button class="btn btn-danger mb-2 ms-2" type="button" data-bs-dismiss="modal" aria-label="Close">
        Cancelar &nbsp; <i class="fas fa-times"></i>
    </button>
    @endslot

</x-modal-card>

<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD9CTMk051T01OPEiJu433_FD6O7-kdGHo&signed_in=true&libraries=drawing&callback=initMap">
</script>


<script>

    var map;
    var shapes = [];
    var zoomUser = 0;
    var latUser = "";
    var LngUser = "";
    var myPolygon = "";

    function initMap() {

        var Polygon = $('#CoorProyecto').text();

        if (latUser == "") {

            var arr = [];
            var sets = Polygon.substr(1, Polygon.length - 2).split('),(');
            sets[0] = sets[0].replace('(', '');
            var latlong = sets[0].split(",");

            latUser = parseFloat(latlong[0]);
            LngUser = parseFloat(latlong[1]);
        }

        var latlng = new google.maps.LatLng(latUser, LngUser);

        map = new google.maps.Map(document.getElementById('map'), {
            center: latlng,
            zoom: 19,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        });

        geocoder = new google.maps.Geocoder();
        drawingManager = new google.maps.drawing.DrawingManager({
            drawingMode: google.maps.drawing.OverlayType.MARKER,
            drawingControl: false,
            drawingControlOptions: {
            position: google.maps.ControlPosition.TOP_CENTER,
            drawingModes: [
                google.maps.drawing.OverlayType.POLYGON
            ]
            },
            markerOptions: {icon: '../Images/marcadoro.png'},
            circleOptions: {
            fillColor: '#ffff00',
            fillOpacity: 1,
            strokeWeight: 5,
            clickable: false,
            editable: true,
            zIndex: 1
            }
        });

        drawingManager.setMap(map);

        if (Polygon.length > 0) {
            var arr = [];
            var sets = Polygon.substr(1, Polygon.length - 2).split('),(');
            for (i = 0; i < sets.length; ++i) {
                var latlong = sets[i].replace('(', '').split(",");
                arr.push(new google.maps.LatLng(parseFloat(latlong[0]), parseFloat(latlong[1])))
            }

            myPolygon = new google.maps.Polygon({
                paths: arr,
                draggable: false,
                editable: false
            });

            myPolygon.setMap(map);
        }


    }

</script>

