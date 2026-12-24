@extends('layouts.app')

@section('content')
    @php
        $v = fn ($campo) => $previo?->{$campo};
        $maritales = array_combine(\App\Http\Requests\FormularioMatriculaRequest::ESTADOS_MARITALES, \App\Http\Requests\FormularioMatriculaRequest::ESTADOS_MARITALES);
        $lista = fn (array $a) => array_combine($a, $a);
        $pasos = ['Estudiante', 'Padres', 'Escolar', 'Emergencia y pago'];
        $conArchivo = fn ($cat) => $previo?->documentos->contains('categoria_documento', $cat);
    @endphp

    <p class="tarjeta border-l-4 border-l-acento-500 text-sm">
        Año escolar <strong>{{ $anio }}</strong>. Los campos con <span class="text-error-600">*</span> son obligatorios.
        @if ($previo?->observacion) <br><strong>Correcciones solicitadas:</strong> {{ $previo->observacion }} @endif
    </p>

    <form method="POST" action="{{ route('estudiante.formulario.store') }}" enctype="multipart/form-data" novalidate data-en-linea class="space-y-5"
        x-data="{
            paso: 1,
            valido() {
                const campos = [...this.$root.querySelectorAll(`[data-paso='${this.paso}'] :is(input, select, textarea)`)];
                const malo = campos.find((c) => !c.checkValidity());
                if (malo) malo.reportValidity();
                return !malo;
            },
            siguiente() { if (this.valido()) { this.paso++; window.scrollTo(0, 0); } },
            enviar(e) { if (!this.valido()) { e.preventDefault(); e.stopPropagation(); } },
        }" @submit="enviar($event)"
        @errores="paso = Number($event.detail?.closest('[data-paso]')?.dataset.paso ?? paso)">
        @csrf

        <ol class="flex flex-wrap gap-2">
            @foreach ($pasos as $i => $nombre)
                <li class="insignia" :class="paso === {{ $i + 1 }} ? 'insignia-celeste ring-1 ring-brand-500' : 'insignia-gray'">{{ $i + 1 }}. {{ $nombre }}</li>
            @endforeach
        </ol>

        <section class="tarjeta grid gap-4 md:grid-cols-2" data-paso="1" x-show="paso === 1">
            <x-app.campo nombre="nombre_estudiante" etiqueta="Nombre completo del estudiante" :valor="$v('nombre_estudiante') ?? auth()->user()->nombreCompleto()" required maxlength="150" />
            <x-app.campo nombre="edad_estudiante" etiqueta="Edad" tipo="number" min="2" max="20" :valor="$v('edad_estudiante')" required />
            <x-app.campo nombre="fecha_nacimiento" etiqueta="Fecha de nacimiento" tipo="date" :valor="$previo?->fecha_nacimiento?->format('Y-m-d')" required />
            <x-app.campo nombre="cedula_estudiante" etiqueta="Cédula o pasaporte del estudiante" :valor="$v('cedula_estudiante')" maxlength="20" />
            <x-app.campo nombre="nacionalidad_estudiante" etiqueta="Nacionalidad" :valor="$v('nacionalidad_estudiante')" required maxlength="100" />
            <x-app.campo nombre="residencia_estudiante" etiqueta="Dirección de domicilio" :valor="$v('residencia_estudiante')" required maxlength="255" />
        </section>

        <div class="space-y-5" data-paso="2" x-show="paso === 2" x-cloak>
            <p class="text-sm text-gray-500">Complete al menos los datos de la madre o del padre. Si escribe un nombre, el celular es obligatorio.</p>
            @foreach (['madre' => 'Información de la madre', 'padre' => 'Información del padre'] as $p => $titulo)
                <section class="tarjeta grid gap-4 md:grid-cols-3">
                    <h2 class="titulo-seccion md:col-span-3">{{ $titulo }}</h2>
                    <x-app.campo :nombre="'nombre_'.$p" etiqueta="Nombre" :valor="$v('nombre_'.$p)" maxlength="150" />
                    <x-app.campo :nombre="'nacionalidad_'.$p" etiqueta="Nacionalidad" :valor="$v('nacionalidad_'.$p)" maxlength="100" />
                    <x-app.campo :nombre="'cedula_'.$p" etiqueta="Cédula o pasaporte" :valor="$v('cedula_'.$p)" maxlength="20" />
                    <x-app.campo :nombre="'residencia_'.$p" etiqueta="Dirección de domicilio" :valor="$v('residencia_'.$p)" maxlength="255" />
                    <x-app.campo :nombre="'tel_residencia_'.$p" etiqueta="Teléfono de domicilio" :valor="$v('tel_residencia_'.$p)" maxlength="20" />
                    <x-app.campo :nombre="'celular_'.$p" etiqueta="Celular" :valor="$v('celular_'.$p)" maxlength="20" />
                    <x-app.campo :nombre="'email_'.$p" etiqueta="Correo" tipo="email" :valor="$v('email_'.$p)" maxlength="150" />
                    <x-app.campo :nombre="'estatus_marital_'.$p" etiqueta="Estatus marital" :opciones="$maritales" :valor="$v('estatus_marital_'.$p)" />
                    <x-app.campo :nombre="'lugar_trabajo_'.$p" etiqueta="Lugar de trabajo" :valor="$v('lugar_trabajo_'.$p)" maxlength="255" />
                    <x-app.campo :nombre="'tel_trabajo_'.$p" etiqueta="Teléfono del trabajo" :valor="$v('tel_trabajo_'.$p)" maxlength="20" />
                    <x-app.campo :nombre="'ocupacion_'.$p" etiqueta="Ocupación" :valor="$v('ocupacion_'.$p)" maxlength="150" />
                </section>
            @endforeach
            <section class="tarjeta">
                <x-app.campo nombre="firma" etiqueta="Nombre completo del representante legal (acudiente que firma el contrato: padre o madre)" :valor="$v('firma')" required maxlength="200" />
            </section>
        </div>

        <section class="tarjeta grid gap-4 md:grid-cols-2" data-paso="3" x-show="paso === 3" x-cloak>
            <x-app.campo nombre="grado_nuevo" etiqueta="Grado que cursará" :opciones="$lista($grados->pluck('nombre_grado')->all())" :valor="$v('grado_nuevo') ?? auth()->user()->grado?->nombre_grado" required />
            <x-app.campo nombre="grado_anterior" etiqueta="Último grado que cursó" :opciones="$lista(\App\Http\Requests\FormularioMatriculaRequest::gradosAnteriores())" :valor="$v('grado_anterior')" required />
            <x-app.campo nombre="escuela_procedencia" etiqueta="Escuela de procedencia" :valor="$v('escuela_procedencia')" maxlength="255" />
            <x-app.campo nombre="motivo_cambio" etiqueta="Motivo del cambio" :valor="$v('motivo_cambio')" maxlength="1000" />
            <x-app.campo nombre="condicion_especial" etiqueta="¿Tiene alguna necesidad educativa especial?" :opciones="[1 => 'Sí', 0 => 'No']" :valor="$previo ? (int) $previo->condicion_especial : null" required />
            <x-app.campo nombre="comentario_diganostico" etiqueta="Si la respuesta es afirmativa, explique el diagnóstico" tipo="textarea" :valor="$v('comentario_diganostico')" maxlength="2000" />
            <x-app.campo nombre="comentario_tratamiento" etiqueta="¿Qué especialista lo atiende y qué terapia recibe?" tipo="textarea" :valor="$v('comentario_tratamiento')" maxlength="2000" />
            <x-app.campo nombre="ruta_diagnostico" etiqueta="Adjuntar diagnóstico (PDF o imagen, máx. 5 MB)" tipo="file" accept=".pdf,.png,.jpg,.jpeg" />
            <x-app.campo nombre="adecuacion_especial" etiqueta="¿Requiere adecuación curricular o ajuste razonable?" :opciones="[1 => 'Sí', 0 => 'No']" :valor="$previo ? (int) $previo->adecuacion_especial : null" required />
            <x-app.campo nombre="comentario_adecuacion" etiqueta="Explique y agregue recomendaciones para el Colegio" tipo="textarea" :valor="$v('comentario_adecuacion')" maxlength="2000" />
        </section>

        <div class="space-y-5" data-paso="4" x-show="paso === 4" x-cloak>
            <section class="tarjeta grid gap-4 md:grid-cols-2">
                <h2 class="titulo-seccion md:col-span-2">Contactos de emergencia</h2>
                <x-app.campo nombre="responsable_retiro" etiqueta="Responsable del retiro (nombre y relación)" :valor="$v('responsable_retiro')" required maxlength="255" />
                <x-app.campo nombre="cedula_responsable_retiro" etiqueta="Cédula del responsable" :valor="$v('cedula_responsable_retiro')" required maxlength="20" />
                <x-app.campo nombre="celular_responsable_retiro" etiqueta="Celular del responsable" :valor="$v('celular_responsable_retiro')" required maxlength="20" />
                <span></span>
                <x-app.campo nombre="emergencia_uno" etiqueta="Contacto #1 (nombre y cédula)" :valor="$v('emergencia_uno')" required maxlength="150" />
                <x-app.campo nombre="celular_emergencia_uno" etiqueta="Celular/teléfono #1" :valor="$v('celular_emergencia_uno')" required maxlength="20" />
                <x-app.campo nombre="emergencia_dos" etiqueta="Contacto #2 (nombre y cédula)" :valor="$v('emergencia_dos')" required maxlength="150" />
                <x-app.campo nombre="celular_emergencia_dos" etiqueta="Celular/teléfono #2" :valor="$v('celular_emergencia_dos')" required maxlength="20" />
                <x-app.campo nombre="tratamiento" etiqueta="Autorizo que el Colegio consiga el tratamiento de emergencia que necesite mi acudido si no se localiza a los contactos" :opciones="[1 => 'Sí', 0 => 'No']" :valor="$previo ? (int) $previo->tratamiento : null" required />
                <x-app.campo nombre="uso_fotos" etiqueta="Autorizo el uso de fotos de mi acudido en actividades del Colegio publicadas en redes sociales" :opciones="[1 => 'Sí', 0 => 'No']" :valor="$previo ? (int) $previo->uso_fotos : null" required />
            </section>
            <section class="tarjeta space-y-3 text-sm">
                <h2 class="titulo-seccion">Pago de matrícula</h2>
                @foreach ($grados as $g)
                    @if ($g->nombre_grado === auth()->user()->grado?->nombre_grado)
                        <p>Monto a pagar ({{ $g->nombre_grado }}): <strong>B/. {{ $g->costo_matricula }}</strong></p>
                    @endif
                @endforeach
                @if ($banco)
                    <p class="whitespace-pre-line">{{ $banco->contenido }}</p>
                @endif
                @if ($conArchivo('comprobante_pago'))
                    <p class="text-gray-500">Ya adjuntó un comprobante; suba otro solo si desea reemplazarlo.</p>
                    <x-app.campo nombre="comprobante_pago" etiqueta="Comprobante de pago" tipo="file" accept=".pdf,.png,.jpg,.jpeg" />
                @else
                    <x-app.campo nombre="comprobante_pago" etiqueta="Comprobante de pago (PDF o imagen, máx. 5 MB)" tipo="file" accept=".pdf,.png,.jpg,.jpeg" required />
                @endif
            </section>
        </div>

        <div class="flex justify-between">
            <button type="button" class="btn btn-secundario" x-show="paso > 1" x-cloak @click="paso--">Anterior</button>
            <span></span>
            <button type="button" class="btn btn-primario" x-show="paso < 4" @click="siguiente()">Siguiente</button>
            <button type="submit" class="btn btn-primario" x-show="paso === 4" x-cloak>Enviar formulario</button>
        </div>
    </form>
@endsection
