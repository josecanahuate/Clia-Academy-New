<?php

namespace App\Helpers;

use App\Models\User;

/** Menú lateral: cada entrada declara el permiso que la hace visible. */
class MenuHelper
{
    /** @return array<string, array<int, array{0: string, 1: string, 2: string, 3?: string, 4?: string}>> [nombre, ruta, icono, permiso, parámetro] */
    private const GRUPOS = [
        'General' => [
            ['Panel', 'dashboard', 'panel'],
            ['Calendario', 'calendar', 'calendario', 'admin.calendario.gestionar'],
        ],
        'Proceso' => [
            ['Pruebas Psicológicas', 'admin.pruebas.index', 'prueba', 'admin.pruebas.index'],
            ['Contratos Educativos', 'admin.contratos.index', 'firma', 'admin.pruebas.aprobacion'],
            ['Formularios', 'admin.formularios.index', 'documento', 'admin.formularios.index'],
            ['Matriculados', 'admin.matriculados.index', 'birrete', 'admin.matriculados.index'],
            ['Estados de Usuarios', 'admin.estados.index', 'barras', 'admin.estados.index'],
            ['Comprobantes de Pago', 'admin.comprobantes.index', 'pago', 'admin.comprobantes.index'],
        ],
        'Matrícula' => [
            ['Formulario', 'estudiante.formulario', 'documento', 'users.formulario.index'],
            ['Prueba Psicológica', 'estudiante.prueba', 'prueba', 'users.prueba.index'],
            ['Documentos Requeridos', 'documentos', 'lista', 'users.formulario.documentos'],
        ],
        'Comunicación' => [
            ['Recibidos', 'mensajes.index', 'correo'],
            ['Redactar', 'mensajes.create', 'redactar'],
            ['Curso de Verano', 'verano.index', 'sol'],
        ],
        'Administración' => [
            ['Usuarios', 'admin.usuarios.index', 'usuarios', 'admin.users.index'],
            ['Información del Colegio', 'admin.informacion.edit', 'info', 'admin.informacion.editar'],
            ['Logos', 'admin.logos.edit', 'imagen', 'admin.logos.editar'],
        ],
    ];

    public static function grupos(User $usuario): array
    {
        return collect(self::GRUPOS)
            ->map(fn ($items) => array_values(array_filter($items, fn ($i) => ! isset($i[3]) || $usuario->can($i[3]))))
            ->filter()
            ->all();
    }
}
