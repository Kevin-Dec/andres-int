@extends('layouts.template')

@section('pretittle', 'Gestión Operativa')
@section('tittle', 'Calendario General de Inspecciones')

@section('content')
<div class="container-xl">
    <div class="card">
        <div class="card-body">
            {{-- Leyenda de Colores --}}
            <div class="d-flex justify-content-end mb-3 gap-3">
                <div class="d-flex align-items-center">
                    <span class="badge bg-success me-2">●</span> Sincronizado
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-secondary me-2">●</span> Pendiente
                </div>
            </div>

            {{-- Contenedor del Calendario --}}
            <div id='calendar'></div>
        </div>
    </div>
</div>

{{-- Estilos necesarios --}}
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<style>
    .fc-event { cursor: pointer; border: none !important; }
    .fc-daygrid-event { font-size: 0.85rem; padding: 2px 4px; border-radius: 4px; }
    .fc-toolbar-title { font-size: 1.25rem !important; text-transform: uppercase; color: #1e293b; }
    .fc-col-header-cell { background-color: #f8f9fa; padding: 10px 0; }
    /* Tooltip Custom */
    .tippy-box[data-theme~='light'] { background-color: #fff; color: #333; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; }
</style>

{{-- Scripts --}}
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.js'></script>
{{-- Librería para Tooltips bonitos --}}
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'es',
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,listWeek'
            },
            height: 800,
            navLinks: true, 
            dayMaxEvents: 3,
            events: "{{ route('admin.dsh.calendario.json') }}",

            eventDisplay: 'block', 
            displayEventTime: false, 

            // Personalización visual (Igual que antes)
            eventContent: function(arg) {
                let tituloCorto = arg.event.title.split(' - ')[0]; 
                let content = document.createElement('div');
                content.classList.add('d-flex', 'align-items-center', 'px-1', 'py-1');
                content.innerHTML = `<i class="fas fa-eye me-1" style="font-size: 0.7em;"></i> <span class="fw-bold" style="font-size: 0.85em;">${tituloCorto}</span>`;
                return { domNodes: [content] }
            },

            // --- NUEVO: MANEJO DEL CLIC ---
            eventClick: function(info) {
                // Prevenimos el comportamiento por defecto para manejarlo nosotros si fuera necesario
                info.jsEvent.preventDefault(); 

                if (info.event.url) {
                    // Redirigir a la vista de asignación
                    window.location.href = info.event.url;
                }
            },

            // Tooltip (Igual que antes, pero agregamos una nota visual)
            eventDidMount: function(info) {
                info.el.style.borderLeft = "4px solid rgba(0,0,0,0.2)";
                // Cursor de mano para indicar que es clickeable
                info.el.style.cursor = "pointer"; 

                tippy(info.el, {
                    theme: 'light',
                    content: `
                        <div class="text-start p-1">
                            <div class="fw-bold text-primary mb-1">${info.event.title}</div>
                            <div class="small text-muted mb-2 border-bottom pb-1">
                                <i class="fas fa-calendar-day"></i> ${info.event.start.toLocaleDateString()}
                            </div>
                            <div class="small">
                                <div>👤 <strong>Inspector:</strong> ${info.event.extendedProps.inspector}</div>
                                <div>🧪 <strong>Lab:</strong> ${info.event.extendedProps.laboratorio}</div>
                                <div class="mt-1 text-success">
                                    <i class="fas fa-check-circle"></i> ${info.event.extendedProps.actividades}
                                </div>
                            </div>
                            <div class="mt-2 text-end text-muted fst-italic style="font-size:0.7em"">
                                <i class="fas fa-mouse-pointer"></i> Clic para gestionar
                            </div>
                        </div>
                    `,
                    allowHTML: true,
                    maxWidth: 300, 
                });
            }
        });

        calendar.render();
    });
</script>
@endsection