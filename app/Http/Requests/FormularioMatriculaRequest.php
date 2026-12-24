<?php

namespace App\Http\Requests;

use App\Enums\EstadoMatricula;
use Database\Seeders\GradosSeeder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FormularioMatriculaRequest extends FormRequest
{
    public const ESTADOS_MARITALES = ['Casados', 'Unidos', 'Separados', 'Divorciados', 'Viudo/a', 'Soltero/a'];

    public function authorize(): bool
    {
        return $this->user()->paso() === EstadoMatricula::FormularioHabilitado;
    }

    public static function gradosAnteriores(): array
    {
        return ['INGRESO POR PRIMERA VEZ', ...array_slice(GradosSeeder::GRADOS, 0, -1)];
    }

    public function rules(): array
    {
        $previo = $this->user()->formulario;
        $tiene = fn (string $cat) => $previo && ! $previo->aprobado && $previo->documentos()->where('categoria_documento', $cat)->exists();
        $texto = fn (int $max, bool $req = false) => [$req ? 'required' : 'nullable', 'string', "max:$max"];
        $archivo = ['file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'];

        $reglas = [
            'nombre_estudiante' => $texto(150, true),
            'edad_estudiante' => ['required', 'integer', 'between:2,20'],
            'fecha_nacimiento' => ['required', 'date', 'before:today', 'after:2000-01-01'],
            'cedula_estudiante' => $texto(20),
            'nacionalidad_estudiante' => $texto(100, true),
            'residencia_estudiante' => $texto(255, true),
            'firma' => $texto(200, true),
            'grado_nuevo' => ['required', Rule::in(GradosSeeder::GRADOS)],
            'grado_anterior' => ['required', Rule::in(self::gradosAnteriores())],
            'escuela_procedencia' => $texto(255),
            'motivo_cambio' => $texto(1000),
            'condicion_especial' => ['required', 'boolean'],
            'comentario_diganostico' => ['nullable', 'required_if:condicion_especial,1', 'string', 'max:2000'],
            'comentario_tratamiento' => $texto(2000),
            'adecuacion_especial' => ['required', 'boolean'],
            'comentario_adecuacion' => ['nullable', 'required_if:adecuacion_especial,1', 'string', 'max:2000'],
            'responsable_retiro' => $texto(255, true),
            'cedula_responsable_retiro' => $texto(20, true),
            'celular_responsable_retiro' => $texto(20, true),
            'emergencia_uno' => $texto(150, true),
            'celular_emergencia_uno' => $texto(20, true),
            'emergencia_dos' => $texto(150, true),
            'celular_emergencia_dos' => $texto(20, true),
            'tratamiento' => ['required', 'boolean'],
            'uso_fotos' => ['required', 'boolean'],
            'ruta_diagnostico' => ['nullable', ...$archivo],
            'comprobante_pago' => [$tiene('comprobante_pago') ? 'nullable' : 'required', ...$archivo],
        ];

        foreach (['madre' => 'padre', 'padre' => 'madre'] as $p => $otro) {
            $reglas += [
                "nombre_$p" => ['nullable', "required_without:nombre_$otro", 'string', 'max:150'],
                "nacionalidad_$p" => $texto(100),
                "cedula_$p" => $texto(20),
                "residencia_$p" => $texto(255),
                "tel_residencia_$p" => $texto(20),
                "celular_$p" => ['nullable', "required_with:nombre_$p", 'string', 'max:20'],
                "email_$p" => ['nullable', 'email', 'max:150'],
                "estatus_marital_$p" => ['nullable', Rule::in(self::ESTADOS_MARITALES)],
                "lugar_trabajo_$p" => $texto(255),
                "tel_trabajo_$p" => $texto(20),
                "ocupacion_$p" => $texto(150),
            ];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'nombre_madre.required_without' => 'Indique los datos de la madre o del padre.',
            'nombre_padre.required_without' => 'Indique los datos de la madre o del padre.',
            'comprobante_pago.required' => 'Adjunte el comprobante de pago.',
        ];
    }

    public function attributes(): array
    {
        return collect(array_keys($this->rules()))->mapWithKeys(fn ($c) => [$c => str_replace(['_', 'diganostico'], [' ', 'diagnóstico'], $c)])->all();
    }
}
