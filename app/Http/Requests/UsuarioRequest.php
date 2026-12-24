<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario');

        return [
            'name' => ['required', 'string', 'max:100', "regex:/^[\pL\s'.-]+$/u"],
            'apellido' => ['required', 'string', 'max:100', "regex:/^[\pL\s'.-]+$/u"],
            'telefono' => ['required', 'string', 'max:20', 'regex:/^[0-9+()\s-]+$/'],
            'email' => ['required', 'email:rfc', 'max:150', Rule::unique('users')->ignore($usuario)],
            'grado_id' => ['nullable', 'required_if:rol,Estudiante', 'exists:grados,id'],
            'anio_matricula' => ['nullable', 'required_if:rol,Estudiante', 'integer', 'between:2020,2100'],
            'rol' => ['required', Rule::in(['Administrador', 'Estudiante'])],
        ];
    }

    public function messages(): array
    {
        return ['name.regex' => 'Use solo letras.', 'apellido.regex' => 'Use solo letras.', 'telefono.regex' => 'Use solo números y guiones.'];
    }

    public function attributes(): array
    {
        return ['name' => 'nombre del estudiante', 'email' => 'correo del acudiente', 'grado_id' => 'grado', 'anio_matricula' => 'año'];
    }
}
