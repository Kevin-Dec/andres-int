@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'VIDEOS AYUDA')
@section("scripts")
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
@endsection
@section('content')
    <style>
        .card-video{
            background-color: whitesmoke !important;
            min-height: 90px;
            margin-bottom: 15px;
            cursor: pointer;
            padding: 5px 5px 5px 15px;
        }

        .card-video:hover{
            -webkit-transform: scale(1.025);
        }

        #VideoLoader {
            height: 625px;
        }

        #DivVideos{
            height: 75vh;
            overflow-y: scroll;
        }


@media (max-width: 300px) and (min-width: 0) {
    #VideoLoader {
        height: 150px;
    }

#DivVideo{
    padding: 5 !important;
}


    .container-fluid{
            padding: 0;
        }
}

@media (max-width: 400px) and (min-width: 300px) {
    #VideoLoader {
        height: 150px;
    }

#DivVideo{
    padding: 5 !important;
}

    .container-fluid{
            padding: 0;
        }
}


@media (max-width: 500px) and (min-width: 400px) {
    #VideoLoader {
        height: 250px;
    }

#DivVideo{
    padding: 5 !important;
}

    .container-fluid{
            padding: 0;
        }
}

@media (max-width: 600px) and (min-width: 500px) {
    #VideoLoader {
        height: 300px;
    }

#DivVideo{
    padding: 5 !important;
}

    .container-fluid{
            padding: 0;
        }
}

@media (max-width: 700px) and (min-width: 600px) {
    #VideoLoader {
        height: 350px;
    }

#DivVideo{
    padding: 5 !important;
}

    .container-fluid{
            padding: 0;
        }
}

@media (max-width: 800px) and (min-width: 700px) {
    #VideoLoader {
        height: 400px;
    }

    #DivVideo{
        padding: 5 !important;
    }

    .container-fluid{
            padding: 0;
        }
}

@media (max-width: 900px) and (min-width: 800px) {
    #VideoLoader {
        height: 450px;
    }

#DivVideo{
    padding: 5 !important;
}

    .container-fluid{
            padding: 0;
        }
}


    </style>


    <div class="col-12 row m-0">

        <div class="col-xl-8 col-md-7 col-sm-12 d-flex">
            <div class="col-12 p-0 m-0">

                <h2 class="my-2 mx-2 justify-content-start mb-0" id="NombreVideo">Capacitación, Ley de procedimientos administrativos</h2>

                <hr class="col-12 mb-3 mt-0">

                <div class="card p-3 justify-content-center" id="DivVideo">
                    <video  preload="metadata"  id="VideoLoader" class="bg-light " controls>
                        <source id="itemVideo"  src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/LeyDeProcedimientosAdministrativos.mp4" type="video/mp4"></source></video>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-5 col-sm-12 card m-auto mt-0 p-3" id="DivVideos">
            <h2><strong>Lista de videos. </strong> </h2>
            <div class="col-12 card card-video" id="Video1" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/LeyDeProcedimientosAdministrativos.mp4"
                onclick="LoadVideo('#Video1')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">
                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/LeyDeProcedimientosAdministrativos.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video1-Nombre">Capacitación, Ley de procedimientos administrativos</div>
                        <a class="btn bg-white col-12 mt-3" href="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/EstudiosHidrologicos.pptx" target="_black"><i class="fas fa-download"></i> &nbsp; Descargar documento</a>
                    </div>
                    <div style="height: 5px; width:98%;" class="bg-danger" id="Video1-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video2" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/CAPACITACION_ZAUS_LA_UNION_20200515_085952.mp4"
                onclick="LoadVideo('#Video2')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg divImg">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/CAPACITACION_ZAUS_LA_UNION_20200515_085952.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video2-Nombre">Capacitación, directrices de zonificación ambiental y uso de suelo de la unidad La Unión-Golfo de Fonseca</div>
                        <a class="btn bg-white col-12 mt-3" href="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/20200511_Presentacion_Golfo_1.pptx" target="_black"><i class="fas fa-download"></i> &nbsp; Descargar documento</a>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video2-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video3" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/CalidadDelAireEnElSalvador.mp4"
                onclick="LoadVideo('#Video3')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/CalidadDelAireEnElSalvador.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video3-Nombre">Capacitación, Calidad del aire en El Salvador</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video3-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video4" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/ManejoDeResiduosSolidosDeConstruccionyDemolicion.mp4"
                onclick="LoadVideo('#Video4')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/ManejoDeResiduosSolidosDeConstruccionyDemolicion.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video4-Nombre">Capacitación, manejo de residuos sólidos de construcción y demolición: Hallazgos en Auditorias</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video4-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video5" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/gestionAmbientalSostenibilidadContaminacion.mp4"
                onclick="LoadVideo('#Video5')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/gestionAmbientalSostenibilidadContaminacion.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video5-Nombre">Capacitación, Gestión Ambiental y Sostenibilidad, contaminación</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video5-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video6" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/BasesFundamentalesDeLaEvaluacionDelRiesgoDeDesastres.mp4"
                onclick="LoadVideo('#Video6')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/BasesFundamentalesDeLaEvaluacionDelRiesgoDeDesastres.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video6-Nombre">Capacitación, bases fundamentales de la evaluación del riesgo de desastres</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video6-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video7" url=""
                onclick="LoadVideo('#Video7')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/LeyDeProcedimientosAdministrativos.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video7-Nombre">Capacitación Manejo de residuos solidos</div>
                        <a class="btn bg-white col-12 mt-3" href="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/LeyDeProcedimientosAdministrativos.mp4" target="_black"><i class="fas fa-download"></i> &nbsp; Descargar documento</a>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video7-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video8" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/EstudiosHidrologicos.mp4"
                onclick="LoadVideo('#Video8')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/EstudiosHidrologicos.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video8-Nombre">Capacitación Estudios hidrológicos</div>
                        <a class="btn bg-white col-12 mt-3" href="http://seaweb.marn.gob.sv:8080/eseapublic/videos/capacitaciones/EstudiosHidrologicos.pptx" target="_black">
                            <i class="fas fa-download"></i> &nbsp; Descargar documento</a>
                    </div>

                    <div style="height: 5px; width:98%;" id="Video8-Separador"></div>
                </div>
            </div>

            <div class="col-12 card card-video" id="Video9" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/01_como_Registrar_el_seguimiento.mp4"
                onclick="LoadVideo('#Video9')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/01_como_Registrar_el_seguimiento.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video8-Nombre">01 ¿Cómo registrar el seguimiento de un proyecto?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video9-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video10" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/02_Como_Ingresar_en_sistema_el_archivo_digital_de_respueta_de_un proyecto_N1(PIAB).mp4"
                onclick="LoadVideo('#Video10')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/02_Como_Ingresar_en_sistema_el_archivo_digital_de_respueta_de_un proyecto_N1(PIAB).mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video10-Nombre">02 ¿Cómo ingresar el archivo digital de respuesta de un proyecto N1(PIAB)?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video10-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video11" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/03Como_Cargar_Observaciones.mp4"
                onclick="LoadVideo('#Video11')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/03Como_Cargar_Observaciones.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video11-Nombre">03 ¿Cómo ingresar una nota de observaciones al formulario o al estudio de impacto ambiental?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video11-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video12" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/04_Registrar_Aviso_entrega.mp4"
                onclick="LoadVideo('#Video12')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/04_Registrar_Aviso_entrega.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video12-Nombre">04 ¿Cómo registrar el Aviso y la entrega de una nota?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video12-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video13" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/05_Recepcion_de_documentos_No_Ventanilla_Virtual.mp4"
                onclick="LoadVideo('#Video13')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/05_Recepcion_de_documentos_No_Ventanilla_Virtual.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video13-Nombre">05 ¿Cómo ingresar en sistema un documento que no ha sido recibido por la ventanilla virtual?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video13-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video14" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/06_Cargar_Emision_de_nota_requerimiento_de_convenio_de_compensacion_ambiental.mp4"
                onclick="LoadVideo('#Video14')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/06_Cargar_Emision_de_nota_requerimiento_de_convenio_de_compensacion_ambiental.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video14-Nombre">06 ¿Cómo ingresar la nota de requerimiento de convenio para la compensación ambiental?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video14-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video15" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/08_Como_ingresar_resolucion_aprobacion_estudio.mp4"
                onclick="LoadVideo('#Video15')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/08_Como_ingresar_resolucion_aprobacion_estudio.mp4" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video15-Nombre">08 ¿Cómo ingresar la resolución de aprobación de estudio de impacto ambiental?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video15-Separador"></div>

                </div>
            </div>

            <div class="col-12 card card-video" id="Video16" url="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/09_Como_Tomar_Numero_Resolucion.mp4"
                onclick="LoadVideo('#Video16')">
                <div class="row">

                    <div class="cardp-2 d-flex justify-content-center divImg col-12">

                        <video  preload="metadata"  id="VideoLoader" class="bg-light" disabled style="height: 150px;">
                            <source disabled id="itemVideo" src="http://seaweb.marn.gob.sv:8080/eseapublic/videos/ayuda/09_Como_Tomar_Numero_Resolucion.mp4y" type="video/mp4"></source></video>
                    </div>

                    <div class="m-auto mt-2 col-12">
                        <div class="col-12 m-0 p-0" id="Video16-Nombre">09 ¿Cómo tomar de sistema el número de resolución ambiental?</div>
                    </div>
                    <div style="height: 5px; width:98%;" id="Video16-Separador"></div>

                </div>
            </div>


        </div>

    </div>

    <script>

        var LastVideo = '#Video1';

        function LoadVideo(id){

            try{
                $((LastVideo+'-Separador')).removeClass(' mt-2 bg-danger');
            }catch(ex){}

            LastVideo = id;
            $((id+'-Separador')).addClass(' mt-2 bg-danger');
            $('#DivVideo').html('<video  preload="metadata"  id="VideoLoader" class="bg-light" autoplay poster="{{asset('images/video-png-icon-19.png')}}" controls><source disabled id="itemVideo" src="' + $(id).attr('url') +'" type="video/mp4"></source></video>')
            $('#NombreVideo').html($(id + '-Nombre').text())
        }

    </script>

@endsection
