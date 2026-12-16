<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // === PERMISOS PARA ORGANIZACIONES ===
        Permission::firstOrCreate(['name' => 'view organizations', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'create organizations', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit organizations', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete organizations', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'sync organizations', 'guard_name' => 'web']);

        // === PERMISOS PARA USUARIOS ===
        Permission::firstOrCreate(['name' => 'view users', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'create users', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit users', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete users', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'assign permissions', 'guard_name' => 'web']);

        // === PERMISOS PARA REPORTES ===
        Permission::firstOrCreate(['name' => 'view reports', 'guard_name' => 'web']);

        // === PERMISOS PARA INFLACIÓN ===
        Permission::firstOrCreate(['name' => 'view inflation', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'create inflation', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit inflation', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete inflation', 'guard_name' => 'web']);

        // === PERMISOS PARA FACTURAS ===
        Permission::firstOrCreate(['name' => 'view invoices', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'create invoices', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit invoices', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete invoices', 'guard_name' => 'web']);

        // === PERMISOS PARA STAFF Y NIVELES (si los tienes) ===
        // Permission::firstOrCreate(['name' => 'view staff', 'guard_name' => 'web']);
        // Permission::firstOrCreate(['name' => 'create staff', 'guard_name' => 'web']);
        // Permission::firstOrCreate(['name' => 'edit staff', 'guard_name' => 'web']);
        // Permission::firstOrCreate(['name' => 'delete staff', 'guard_name' => 'web']);
        // Permission::firstOrCreate(['name' => 'view technician levels', 'guard_name' => 'web']);

        // === CREAR ROLES ===
        // Rol Admin (con todos los permisos)
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // Rol Editor
        $editorRole = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $editorRole->syncPermissions([
            'view organizations',
            'create organizations',
            'edit organizations',
            'view users',
            'view inflation',
            'create inflation',
            'edit inflation',
            'view invoices',
            'create invoices',
            'edit invoices',
        ]);

        // Rol Viewer
        $viewerRole = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'web']);
        $viewerRole->syncPermissions([
            'view organizations',
            'view users',
            'view inflation',
            'view invoices',
        ]);

	// Permisos para medios de pago
        Permission::create(['name' => 'view payment methods']);
        Permission::create(['name' => 'create payment methods']);
        Permission::create(['name' => 'edit payment methods']);
        Permission::create(['name' => 'delete payment methods']);
        
        // Permisos para pagos
        Permission::create(['name' => 'view payments']);
        Permission::create(['name' => 'create payments']);
        Permission::create(['name' => 'edit payments']);
        Permission::create(['name' => 'delete payments']);

	// Permisos para RRHH - Salarios
        Permission::create(['name' => 'view salary']);
        Permission::create(['name' => 'create salary concepts']);
        Permission::create(['name' => 'edit salary concepts']);
        Permission::create(['name' => 'delete salary concepts']);
        Permission::create(['name' => 'create salary employees']);
        Permission::create(['name' => 'edit salary employees']);
        Permission::create(['name' => 'delete salary employees']);

	// Permisos para Gastos
        Permission::create(['name' => 'view expenses']);
        Permission::create(['name' => 'create expenses']);
        Permission::create(['name' => 'edit expenses']);
        Permission::create(['name' => 'delete expenses']);

	// Permisos para Nota de Credito
	Permission::create(['name' => 'view credit notes']);
        Permission::create(['name' => 'create credit notes']);
        Permission::create(['name' => 'edit credit notes']);
        Permission::create(['name' => 'delete credit notes']);

    }
}
