<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SalaryPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Crear permisos para RRHH - Salarios
        $permissions = [
            'view salary',
            'create salary concepts',
            'edit salary concepts',
            'delete salary concepts',
            'create salary employees',
            'edit salary employees',
            'delete salary employees',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Asignar todos los permisos al rol admin
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo($permissions);
    }
}
