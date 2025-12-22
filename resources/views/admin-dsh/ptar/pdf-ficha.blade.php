<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha Técnica - {{ $ptar->codigo_dsh }}</title>
    <style>
        @page {
            margin: 0.5cm 1cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        /* Cabecera con Logo */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #00447b;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .logo-img {
            max-height: 70px; /* Ajusta este valor según el tamaño real de tu imagen */
            width: auto;
        }
        .header-titles {
            text-align: right;
        }
        .header-titles h1 {
            margin: 0;
            font-size: 16px;
            color: #00447b;
            text-transform: uppercase;
        }
        .header-titles p {
            margin: 2px 0 0 0;
            font-size: 10px;
            color: #555;
        }

        /* Títulos de Sección */
        .section-title {
            background-color: #e9ecef;
            color: #00447b;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 12px;
            border-left: 5px solid #00447b;
            margin-top: 15px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        /* Tablas de Datos */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        table.data-table th, table.data-table td {
            padding: 4px 6px;
            vertical-align: top;
            border: 1px solid #e0e0e0; /* Bordes suaves */
        }
        .label {
            background-color: #f8f9fa;
            width: 25%;
            font-weight: bold;
            color: #495057;
        }
        .value {
            width: 25%;
        }
        .value-wide {
            width: 75%;
        }

        /* Badges de Estado */
        .badge {
            padding: 4px 8px;
            color: white;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .bg-active { background-color: #2fb344; } /* Verde */
        .bg-inactive { background-color: #d63939; } /* Rojo */
        .bg-default { background-color: #6c757d; } /* Gris */

        /* Estilos específicos para la sección de Titulares */
        .titular-box {
            border: 1px solid #ccc;
            padding: 5px;
            background-color: #fff;
        }
        .sub-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .sub-table th {
            background-color: #e2e6ea;
            text-align: left;
            padding: 3px;
            border-bottom: 1px solid #ccc;
        }
        .sub-table td {
            padding: 3px;
            border-bottom: 1px solid #eee;
        }

        /* Pie de página */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 20px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <!-- CABECERA -->
    <table class="header-table">
        <tr>
            <!-- LOGO: Usamos public_path para que funcione en PDF -->
            <td style="vertical-align: middle; border: none;">
                <img src="{{ public_path('images/membretemarn.png') }}" class="logo-img" alt="Logo MARN">
            </td>
            <!-- TÍTULOS -->
            <td class="header-titles" style="vertical-align: middle; border: none;">
                <h1>Ficha de Inventario PTAR</h1>
                <p style="font-weight: bold;">DIRECCIÓN DSH - CATASTRO</p>
                <p>Fecha de emisión: {{ date('d/m/Y H:i A') }}</p>
            </td>
        </tr>
    </table>

    <!-- NOMBRE DE LA PLANTA -->
    <div style="background-color: #f1f3f5; padding: 10px; border-radius: 5px; border: 1px solid #dee2e6;">
        <table width="100%">
            <tr>
                <td>
                    <span style="font-size: 10px; color: #666; display: block;">NOMBRE DE LA PLANTA</span>
                    <strong style="font-size: 14px; color: #333;">{{ $ptar->nombre_ptar }}</strong>
                </td>
                <td style="text-align: right;">
                    <span style="font-size: 10px; color: #666; display: block;">CÓDIGO DSH</span>
                    <strong style="font-size: 14px; color: #00447b;">{{ $ptar->codigo_dsh }}</strong>
                </td>
                <td style="text-align: right; width: 100px;">
                    @if($ptar->estado == 'ACTIVA')
                        <span class="badge bg-active">ACTIVA</span>
                    @elseif($ptar->estado == 'INACTIVA')
                        <span class="badge bg-inactive">INACTIVA</span>
                    @else
                        <span class="badge bg-default">{{ $ptar->estado }}</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- I. UBICACIÓN Y TITULARIDAD -->
    <!-- I. INFORMACIÓN GENERAL -->
<div class="section-title">I. INFORMACIÓN GENERAL Y TITULARIDAD</div>

<table class="data-table">
    <tr>
        <tr>
        <td class="label">Ubicación Administrativa:</td>
        <td class="value-wide" colspan="3" style="background-color: #f8f9fa;">
            @if($ptar->distrito && $ptar->distrito->municipio && $ptar->distrito->municipio->departamento)
                <div style="font-size: 10px; padding: 4px 0;">
                    {{-- Departamento en Azul Oscuro --}}
                    <strong style="color: #00447b; text-transform: uppercase;">
                        {{ $ptar->distrito->municipio->departamento->DEPA_NOMBRE }}
                    </strong>

                    {{-- Separador Seguro (>) --}}
                    <span style="color: #aaa; margin: 0 5px; font-weight: bold;">&gt;</span> 

                    {{-- Municipio --}}
                    {{ $ptar->distrito->municipio->MUNI_NOMBRE }}

                    {{-- Separador Seguro (>) --}}
                    <span style="color: #aaa; margin: 0 5px; font-weight: bold;">&gt;</span> 

                    {{-- Distrito --}}
                    <strong>Distrito de {{ $ptar->distrito->DIST_NOMBRE }}</strong>
                </div>
            @else
                {{ $ptar->direccion_fisica }}
            @endif
        </td>
    </tr>
    <tr>
        <td class="label">Coordenadas:</td>
        <td class="value">
            Lat: {{ number_format((float)$ptar->latitud, 6) }} <br> 
            Lon: {{ number_format((float)$ptar->longitud, 6) }}
        </td>
        <td class="label">Tipo de Planta:</td>
        <td class="value">
            {{ $ptar->id_tipo_ptar == 1 ? 'ORDINARIA (Doméstica)' : 'ESPECIAL (Industrial)' }}
        </td>
    </tr>
</table>

    {{-- BLOQUE DE TITULAR --}}
    @if($ptar->titular)
        <div class="titular-box">
            <div style="margin-bottom: 5px; border-bottom: 1px solid #ccc; padding-bottom: 2px;">
                <strong>DATOS DEL TITULAR (PROPIETARIO)</strong>
            </div>
            <table width="100%" style="margin-bottom: 5px;">
                <tr>
                    <td width="15%" style="font-weight: bold; font-size: 10px;">Razón Social:</td>
                    <td colspan="3" style="font-size: 11px;">{{ $ptar->titular->TITU_NOMBRE }}</td>
                </tr>
                <tr>
                    <td width="15%" style="font-weight: bold; font-size: 10px;">NIT / DUI:</td>
                    <td width="35%" style="font-size: 10px;">{{ $ptar->titular->TITU_NIT ?? $ptar->titular->TITU_DUI ?? '-' }}</td>
                    <td width="15%" style="font-weight: bold; font-size: 10px;">Dirección:</td>
                    <td width="35%" style="font-size: 9px;">{{ Str::limit($ptar->titular->TITU_DIRECCION, 80) ?? '-' }}</td>
                </tr>
            </table>

            {{-- LISTADO DE REPRESENTANTES / CONTACTOS --}}
            @if($ptar->titular->datos && $ptar->titular->datos->count() > 0)
                <div style="background-color: #f8f9fa; padding: 2px;">
                    <span style="font-size: 9px; font-weight: bold; color: #555; text-transform: uppercase;">Personas Relacionadas:</span>
                </div>
                <table class="sub-table">
                    <thead>
                        <tr>
                            <th width="30%">Rol / Cargo</th>
                            <th width="40%">Nombre Completo</th>
                            <th width="30%">Contacto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ptar->titular->datos as $dato)
                        <tr>
                            <td>{{ $dato->tipo->TITDA_NOMBRE ?? 'Otro' }}</td>
                            <td>{{ $dato->nombre_completo }}</td>
                            <td>
                                @if($dato->TITD_TELEFONO || $dato->TITD_CELULAR)
                                    Tel: {{ $dato->TITD_TELEFONO ?? $dato->TITD_CELULAR }}
                                @endif
                                @if($dato->TITD_CORREO)
                                    <br>Email: {{ Str::limit($dato->TITD_CORREO, 30) }}
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @else
        <div style="padding: 10px; background-color: #fff5f5; color: #c00; text-align: center; border: 1px dashed #c00; font-size: 10px;">
            NO SE HA VINCULADO NINGÚN TITULAR A ESTA PLANTA
        </div>
    @endif

    <!-- II. DATOS ADMINISTRATIVOS -->
    <div class="section-title">II. GESTIÓN Y LEGALIDAD</div>
    <table class="data-table">
        <tr>
            <td class="label">Administrador Planta:</td>
            <td class="value">{{ $ptar->detalle->administrador_planta ?? 'N/A' }}</td>
            <td class="label">Modelo de Gestión:</td>
            <td class="value">{{ $ptar->detalle->modelo_gestion ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Permiso Ambiental:</td>
            <td class="value">{{ $ptar->detalle->permiso_ambiental ?? 'No presenta' }}</td>
            <td class="label">No. DGA/NFA:</td>
            <td class="value">{{ $ptar->detalle->numero_dga_nfa ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Legalidad Inmueble:</td>
            <td class="value">{{ $ptar->detalle->legalidad_inmueble ?? '-' }}</td>
            <td class="label">Titular Inmueble:</td>
            <td class="value">{{ $ptar->detalle->titular_inmueble ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Clasificación RTS:</td>
            <td class="value" colspan="3">{{ $ptar->detalle->clasificacion_rts ?? '-' }}</td>
        </tr>
    </table>

    <!-- III. SISTEMA DE TRATAMIENTO -->
    <div class="section-title">III. SISTEMA DE TRATAMIENTO</div>
    <table class="data-table">
        <tr>
            <td class="label">Estado Infraestructura:</td>
            <td class="value">{{ $ptar->detalle->estado_infraestructura ?? '-' }}</td>
            <td class="label">Estado Funcionamiento:</td>
            <td class="value" style="background-color: #fffde7;"><strong>{{ $ptar->detalle->estado_funcionamiento ?? '-' }}</strong></td>
        </tr>
        
        @if($ptar->id_tipo_ptar == 1)
            <tr>
                <td class="label">Tipo de Tecnología:</td>
                <td class="value" colspan="3">{{ $ptar->detalle->tipo_tecnologia ?? 'No especificado' }}</td>
            </tr>
        @else
            <tr>
                <td class="label">Tratamiento Primario:</td>
                <td class="value" colspan="3">{{ $ptar->detalle->tratamiento_primario ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Tratamiento Secundario:</td>
                <td class="value" colspan="3">{{ $ptar->detalle->tratamiento_secundario ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Tratamiento Terciario:</td>
                <td class="value" colspan="3">{{ $ptar->detalle->tratamiento_terciario ?? 'N/A' }}</td>
            </tr>
        @endif
    </table>

    <!-- IV. DESCARGA Y CUMPLIMIENTO -->
    <div class="section-title">IV. DESCARGA Y MONITOREO</div>
    <table class="data-table">
        <tr>
            <td class="label">Cuerpo Receptor:</td>
            <td class="value">{{ $ptar->detalle->nombre_medio_receptor ?? 'No identificado' }}</td>
            <td class="label">Tipo Descarga:</td>
            <td class="value">{{ $ptar->detalle->tipo_descarga ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Realiza Reúso:</td>
            <td class="value">{{ $ptar->detalle->realiza_reuso ? 'SÍ' : 'NO' }}</td>
            <td class="label">Tipo Reúso:</td>
            <td class="value">{{ $ptar->detalle->tipo_reuso ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Frecuencia Muestreo:</td>
            <td class="value">{{ $ptar->detalle->frecuencia_muestreo ?? '-' }}</td>
            <td class="label">Último Análisis:</td>
            <td class="value">
                @if($ptar->detalle->fecha_ultimo_analisis)
                    {{ \Carbon\Carbon::parse($ptar->detalle->fecha_ultimo_analisis)->format('d/m/Y') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Cumplimiento:</td>
            <td class="value" colspan="3">
                @if($ptar->detalle->cumple_limites)
                    <strong style="color: #2fb344;">CUMPLE PARÁMETROS</strong>
                @else
                    <strong style="color: #d63939;">NO CUMPLE / INCOMPLETO</strong>
                @endif
            </td>
        </tr>
        @if($ptar->id_tipo_ptar == 1)
        <tr>
            <td class="label">Validaciones:</td>
            <td class="value" colspan="3" style="font-size: 10px;">
                Laboratorio Acreditado: <strong>{{ $ptar->detalle->es_laboratorio_acreditado ? 'SÍ' : 'NO' }}</strong> | 
                Cadena Custodia: <strong>{{ $ptar->detalle->posee_cadena_custodia ? 'SÍ' : 'NO' }}</strong>
            </td>
        </tr>
        @endif
    </table>

    @if($ptar->detalle->observaciones)
        <div class="section-title">V. OBSERVACIONES</div>
        <div style="border: 1px solid #ddd; padding: 10px; font-size: 10px; background-color: #fff; text-align: justify;">
            {{ $ptar->detalle->observaciones }}
        </div>
    @endif

    <div class="footer">
        Generado por Sistema de Evaluación Ambiental (SEA) | Ministerio de Medio Ambiente y Recursos Naturales
    </div>

</body>
</html>