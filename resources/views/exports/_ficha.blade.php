@php
    $si = fn ($v) => $v ? 'Sí' : 'No';
    $padres = fn ($p) => [
        'Nombre' => $formulario->{"nombre_$p"}, 'Nacionalidad' => $formulario->{"nacionalidad_$p"}, 'Cédula o pasaporte' => $formulario->{"cedula_$p"},
        'Dirección' => $formulario->{"residencia_$p"}, 'Teléfono de domicilio' => $formulario->{"tel_residencia_$p"}, 'Celular' => $formulario->{"celular_$p"},
        'Correo' => $formulario->{"email_$p"}, 'Estatus marital' => $formulario->{"estatus_marital_$p"}, 'Lugar de trabajo' => $formulario->{"lugar_trabajo_$p"},
        'Teléfono del trabajo' => $formulario->{"tel_trabajo_$p"}, 'Ocupación' => $formulario->{"ocupacion_$p"},
    ];
    $secciones = [
        'Información del estudiante' => [
            'Nombre completo' => $formulario->nombre_estudiante, 'Edad' => $formulario->edad_estudiante, 'Fecha de nacimiento' => $formulario->fecha_nacimiento?->format('d/m/Y'),
            'Cédula o pasaporte' => $formulario->cedula_estudiante, 'Nacionalidad' => $formulario->nacionalidad_estudiante, 'Dirección' => $formulario->residencia_estudiante,
        ],
        'Información de la madre' => $padres('madre'),
        'Información del padre' => $padres('padre'),
        'Representante legal' => ['Nombre completo' => $formulario->firma],
        'Información escolar' => [
            'Año escolar' => $formulario->anio_escolar, 'Grado que cursará' => $formulario->grado_nuevo, 'Último grado cursado' => $formulario->grado_anterior,
            'Escuela de procedencia' => $formulario->escuela_procedencia, 'Motivo del cambio' => $formulario->motivo_cambio,
            'Necesidad educativa especial' => $si($formulario->condicion_especial), 'Diagnóstico' => $formulario->comentario_diganostico,
            'Especialista y terapia' => $formulario->comentario_tratamiento, 'Requiere adecuación curricular' => $si($formulario->adecuacion_especial),
            'Recomendaciones' => $formulario->comentario_adecuacion,
        ],
        'Contactos de emergencia' => [
            'Responsable del retiro' => $formulario->responsable_retiro, 'Cédula del responsable' => $formulario->cedula_responsable_retiro,
            'Celular del responsable' => $formulario->celular_responsable_retiro, 'Contacto de emergencia #1' => $formulario->emergencia_uno,
            'Teléfono #1' => $formulario->celular_emergencia_uno, 'Contacto de emergencia #2' => $formulario->emergencia_dos, 'Teléfono #2' => $formulario->celular_emergencia_dos,
        ],
        'Autorizaciones' => ['Tratamiento de emergencia' => $si($formulario->tratamiento), 'Uso de fotos en actividades del colegio' => $si($formulario->uso_fotos)],
    ];
@endphp
@foreach ($secciones as $titulo => $campos)
    <section class="tarjeta seccion">
        <h2 class="titulo-seccion">{{ $titulo }}</h2>
        <table style="width:100%; border-collapse:collapse; font-size:13px; margin-top:8px">
            @foreach ($campos as $etiqueta => $valor)
                <tr>
                    <td style="width:35%; padding:5px 4px; color:#667085; border-bottom:1px solid #eef0f3; vertical-align:top">{{ $etiqueta }}</td>
                    <td style="padding:5px 4px; border-bottom:1px solid #eef0f3; white-space:pre-line">{{ filled($valor) ? $valor : '—' }}</td>
                </tr>
            @endforeach
        </table>
    </section>
@endforeach
