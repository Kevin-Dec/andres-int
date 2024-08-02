@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'DOCUMENTOS PEDIENTES DE AVISO')
@section('content')
<script src="{{ asset("js/index.js") }}" type="text/javascript"></script>
<link rel="stylesheet" href="{{asset('js')}}/calendar/main.css">
<script src="{{asset('js')}}/calendar/main.js"></script>
<script src="{{asset('js')}}/calendar/locales-all.js"></script>

<style>
    .fabb {
  width: 45px;
  height: 45px;
  background-color: #007bff;
  border-radius: 50%;
  box-shadow: 0 6px 10px 0 #666;
  transition: all 0.1s ease-in-out;
        z-index: 5;
  
  color: white;
  text-align: center;
  line-height: 45px;

  position: fixed;
  right: 30px;
  bottom: 30px;
}

.fabb:hover {
  box-shadow: 0 6px 14px 0 #666;
  transform: scale(1.05);
  width: 160px;
  border-radius: 25px;
  text-align: left;
  padding-left: 10px;
}

.fabb::after{
  font-family: 'Lato', sans-serif;
  font-size: 0.9em;
  content: "       Nueva cita ";
}
</style>

<div class="fabb" onclick="AddCita()" aria-label="Nueva cita">
    <i class="fas fa-plus" style="font-size: 1em" for="fab"></i> 
</div>



    @csrf
    <div class="card-body shadow bg-white">
        <div id="calendario"></div>
    </div>

    <script>

        var CalendarioItem;
        var calendar;
        var FechaInicio = '{{$Fecha}}';
        var FechaFin = '{{$Fecha}}';

        function IniciarCalendario(){

            CalendarioItem = document.getElementById('calendario');

            calendar = new FullCalendar.Calendar(CalendarioItem, {
                initialView: 'dayGridMonth',
                locale: "es",
                timeZone: 'America/El_Salvador',
                displayEventTime : true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                },  
                editable: true,
                selectable: true,
                selectHelper: true,
                dayMaxEvents: true, // allow "more" link when too many events
                events: '{{route('calendar-getEventos')}}',
    

                select:function(data){
                    FechaInicio = data.startStr;
                    FechaFin = data.endStr;
                },
                eventClick: function(info) {
                    openModal('{{route('cita-modal')}}' , 'POST', 'Id/' + info.event._def.publicId);
                },
                eventResize:function(data){ UpdateCita(data); },
                eventDrop: function(data){ UpdateCita(data); }
            });
            calendar.render();
        }
        
        function UpdateCita(data){            
            let Info = ['allDay/' + data.event.allDay, 'Inicio/' + data.event.start.toISOString(), 'Id/' + data.event._def.publicId]
            try{
                Info.push('Fin/' + data.event.end.toISOString());
            }catch( error){
                Info.push('Fin/' + data.event.start.toISOString());
            }
            SendAjax('{{route('cita-nuevo-horario')}}', GetDataSend(Info), 0, false);
        }

        IniciarCalendario();

        function AddCita(){
            openModal('{{route('cita-modal')}}', 'POST', 'Id/0', 'FechaInicio/' + FechaInicio, 'FechaFin/' + FechaFin);
        }

    </script>
    
    <x-modal class="modal-xl"> 
    </x-modal>
@endsection
  