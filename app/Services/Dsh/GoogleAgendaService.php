<?php

namespace App\Services\Dsh;

use Spatie\GoogleCalendar\Event;
use Carbon\Carbon;
use App\Models\DshEventoMuestreo;
use App\Models\Tecnicos;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionInspeccionDsh;

class GoogleAgendaService
{
    // --- 1. ACCIÓN INDIVIDUAL (Desde el botón "Designar" del Modal) ---
    public function agruparYAsignar($programacionId, $fecha, $tecnicoId)
    {
        // Buscamos los eventos de ese día y esa programación
        $eventos = DshEventoMuestreo::with(['programacion.ptar', 'laboratorio', 'punto.matriz'])
            ->where('id_programacion', $programacionId)
            ->whereDate('fecha_hora_programada', $fecha)
            ->get();

        if ($eventos->isEmpty()) return ['success' => false, 'message' => "No hay eventos"];

        // Procesamos (true = enviar correo porque es asignación individual)
        return $this->procesarSincronizacion($eventos, $tecnicoId, true);
    }

    // --- 2. ACCIÓN MASIVA (Modificada para aceptar nulos) ---
    public function sincronizarMasivo()
    {
        try {
            // Buscamos eventos aprobados (incluso si no tienen técnico)
            $eventos = DshEventoMuestreo::whereHas('programacion', function($q) {
                    $q->where('estado', 'APROBADO'); 
                })
                // ->whereNotNull('id_tecnico_asignado') // <--- SE QUITA EL FILTRO PARA PROCESAR TODOS
                ->get();

            if ($eventos->isEmpty()) return ['success' => false, 'message' => "No hay eventos aprobados para sincronizar."];

            // Agrupar por Programación + Fecha
            $grupos = $eventos->groupBy(function($evt) {
                return $evt->id_programacion . '_' . Carbon::parse($evt->fecha_hora_programada)->format('Y-m-d');
            });

            $contador = 0;

            foreach ($grupos as $grupoEventos) {
                $tecnicoId = $grupoEventos->first()->id_tecnico_asignado; // Puede ser NULL
                
                // false = no enviar correo masivo (solo crea agenda)
                $this->procesarSincronizacion($grupoEventos, $tecnicoId, false);
                $contador++;
            }

            return ['success' => true, 'message' => "Sincronización completa de $contador bloques de agenda."];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // --- 3. LÓGICA CENTRAL (Maneja Técnico NULL) ---
    private function procesarSincronizacion($eventos, $tecnicoId, $enviarEmail)
    {
        try {
            $eventoBase = $eventos->first();

            // A. LÓGICA DE TÉCNICO (Soporte para NULL)
            $nombreTecnico = "PENDIENTE DE ASIGNAR";
            $emailTecnico = null;

            if ($tecnicoId) {
                $tecnico = Tecnicos::with('usuarios')->find($tecnicoId);
                if ($tecnico && $tecnico->usuarios) {
                    $nombreTecnico = $tecnico->usuarios->USUA_NOMBRE;
                    $emailTecnico  = $tecnico->usuarios->USUA_LOGIN;
                }
            }

            // B. Preparar Datos Generales
            $ptar = $eventoBase->programacion->ptar;
            $laboratorio = $eventoBase->laboratorio->nombre_laboratorio ?? 'Laboratorio Externo';
            
            $listaTXT = "";  
            $listaHTML = "";
            
            foreach($eventos as $evt) {
                $matriz = $evt->punto->matriz->nombre ?? 'Muestreo';
                $punto = $evt->punto->nombre ?? 'Punto';
                $listaTXT .= "- $punto ($matriz)\n";
                $listaHTML .= "<li>$punto ($matriz)</li>";
            }

            // C. Definir Fechas
            $inicio = Carbon::parse($eventoBase->fecha_hora_programada);
            $fin = $inicio->copy()->addHours(4);

            // ---------------------------------------------------------
            // D. LÓGICA GOOGLE CALENDAR
            // ---------------------------------------------------------
            
            // 1. Verificar si ya existe ID
            $googleIdPrevio = $eventos->pluck('google_event_id')->filter()->first();
            $googleEvent = new Event; 

            if ($googleIdPrevio) {
                try {
                    $eventoEncontrado = Event::find($googleIdPrevio);
                    if ($eventoEncontrado) {
                        $googleEvent = $eventoEncontrado; // Actualizar existente
                    }
                } catch (\Exception $e) {
                    // Si no lo encuentra, crea uno nuevo
                }
            }

            // 2. Asignar Propiedades
            $googleEvent->name = "INSPECCIÓN DSH: " . $ptar->codigo_dsh;
            $googleEvent->description = "VIGILANCIA RTS (Art. 9.1)\n\n" .
                                        "PTAR: {$ptar->nombre_ptar}\n" .
                                        "Inspector: $nombreTecnico\n" .   // Aquí dirá "PENDIENTE..." si es null
                                        "Ejecutor: $laboratorio\n\n" .
                                        "ACTIVIDADES:\n$listaTXT";
            $googleEvent->startDateTime = $inicio;
            $googleEvent->endDateTime = $fin;
            
            // Si tenemos un email válido del técnico, lo agregamos como asistente.
            // Esto hará que Google le envíe la invitación y agende el evento en su calendario.
           /*  if ($emailTecnico && filter_var($emailTecnico, FILTER_VALIDATE_EMAIL)) {
                $googleEvent->attendees = [
                    [
                        'email' => $emailTecnico,
                        'responseStatus' => 'needsAction' // Indica que el técnico debe confirmar
                    ]
                ];
            } */
            
            $savedEvent = $googleEvent->save(); 

            // ---------------------------------------------------------

            // E. Actualizar Base de Datos
            $updateData = [
                'estado_asignacion' => 'SINCRONIZADO',
                'google_event_id'   => $savedEvent->id
            ];

            // Solo actualizamos el técnico si venía uno válido, si no, respetamos lo que haya en BD
            if ($tecnicoId) {
                $updateData['id_tecnico_asignado'] = $tecnicoId;
            }

            DshEventoMuestreo::whereIn('id_evento', $eventos->pluck('id_evento'))
                ->update($updateData);

            // F. Enviar Correo SMTP (Solo si hay técnico y flag activo)
            if ($enviarEmail && $emailTecnico && filter_var($emailTecnico, FILTER_VALIDATE_EMAIL)) {
                try {
                    $datosCorreo = [
                        'tecnico' => $nombreTecnico,
                        'ptar' => $ptar->nombre_ptar,
                        'codigo' => $ptar->codigo_dsh,
                        'fecha' => $inicio->format('d/m/Y'),
                        'laboratorio' => $laboratorio,
                        'actividades' => $listaHTML
                    ];
                    Mail::to($emailTecnico)->send(new NotificacionInspeccionDsh($datosCorreo));
                } catch (\Exception $e) {
                    Log::error("Error Mail: " . $e->getMessage());
                }
            }

            return ['success' => true, 'message' => "Agenda actualizada. Inspector: $nombreTecnico"];

        } catch (\Exception $e) {
            Log::error("Error Sync: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    
}