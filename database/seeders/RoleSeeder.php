<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = Role::findOrCreate('Administrador', 'web');
        $estudiante = Role::findOrCreate('Estudiante', 'web');

        $permisosAdmin = [
            'admin.users.index' => 'Ver usuarios',
            'admin.users.create' => 'Crear usuarios',
            'admin.users.store' => 'Guardar usuario',
            'admin.users.update' => 'Actualizar usuario',
            'admin.users.destroy' => 'Eliminar usuarios',
            'admin.users.edit' => 'Asignar rol',
            'admin.users.configuracion' => 'Configuración de usuarios',
            'admin.roles.index' => 'Ver roles',
            'admin.permisos.index' => 'Ver permisos',
            'admin.area.dashboard' => 'Panel de administración',
            'admin.anuncios.edit' => 'Editar anuncios',
            'admin.pruebas.index' => 'Gestionar pruebas psicológicas',
            'admin.pruebas.aprobacion' => 'Habilitar formulario de matrícula',
            'admin.formularios.index' => 'Ver formularios',
            'admin.matriculados.index' => 'Ver matriculados',
            'admin.estados.index' => 'Ver estados de usuarios',
            'admin.comprobantes.index' => 'Ver comprobantes',
            'admin.mensajeria.archivos' => 'Enviar archivos',
            'admin.view.notificaciones' => 'Ver notificaciones',
            'admin.messages.destroy' => 'Eliminar mensajes',
            'admin.verano.gestionar' => 'Gestionar curso de verano',
            'admin.informacion.editar' => 'Editar información del colegio',
            'admin.logos.editar' => 'Cambiar logos',
            'admin.calendario.gestionar' => 'Gestionar calendario',
        ];

        foreach ($permisosAdmin as $name => $description) {
            Permission::query()->firstOrCreate(['name' => $name, 'guard_name' => 'web'], [
                'description' => $description,
            ])->syncRoles([$admin]);
        }

        $compartidos = [
            'admin.notifications.messages' => 'Notificaciones de mensajes',
        ];

        foreach ($compartidos as $name => $description) {
            Permission::query()->firstOrCreate(['name' => $name, 'guard_name' => 'web'], [
                'description' => $description,
            ])->syncRoles([$admin, $estudiante]);
        }

        $permisosEstudiante = [
            'users.formulario.header' => 'Menú del estudiante',
            'users.formulario.index' => 'Completar formulario',
            'users.prueba.index' => 'Ver prueba psicológica',
            'users.formulario.documentos' => 'Ver documentos requeridos',
        ];

        foreach ($permisosEstudiante as $name => $description) {
            Permission::query()->firstOrCreate(['name' => $name, 'guard_name' => 'web'], [
                'description' => $description,
            ])->syncRoles([$estudiante]);
        }
    }
}
