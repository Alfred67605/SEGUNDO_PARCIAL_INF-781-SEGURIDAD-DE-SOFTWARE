<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar caché de permisos de Spatie al iniciar
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ----------------------------------------------------
        // 1. Crear permisos para el guard 'web'
        // ----------------------------------------------------
        $verProductosWeb = Permission::create(['name' => 'ver productos', 'guard_name' => 'web']);
        $crearProductosWeb = Permission::create(['name' => 'crear productos', 'guard_name' => 'web']);
        $editarProductosWeb = Permission::create(['name' => 'editar productos', 'guard_name' => 'web']);
        $eliminarProductosWeb = Permission::create(['name' => 'eliminar productos', 'guard_name' => 'web']);
        $registrarMovimientoWeb = Permission::create(['name' => 'registrar movimiento', 'guard_name' => 'web']);
        $aprobarMovimientoWeb = Permission::create(['name' => 'aprobar movimiento', 'guard_name' => 'web']);
        $gestionarRolesWeb = Permission::create(['name' => 'gestionar roles', 'guard_name' => 'web']);

        // ----------------------------------------------------
        // 2. Crear permisos para el guard 'api'
        // ----------------------------------------------------
        $verProductosApi = Permission::create(['name' => 'ver productos', 'guard_name' => 'api']);
        $confirmarEntregaApi = Permission::create(['name' => 'confirmar entrega', 'guard_name' => 'api']);

        // ----------------------------------------------------
        // 3. Crear roles para el guard 'web' y asignar permisos
        // ----------------------------------------------------
        $adminWeb = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $adminWeb->givePermissionTo([
            $verProductosWeb,
            $crearProductosWeb,
            $editarProductosWeb,
            $eliminarProductosWeb,
            $registrarMovimientoWeb,
            $aprobarMovimientoWeb,
            $gestionarRolesWeb
        ]);

        $supervisorWeb = Role::create(['name' => 'supervisor', 'guard_name' => 'web']);
        $supervisorWeb->givePermissionTo([
            $verProductosWeb,
            $editarProductosWeb,
            $registrarMovimientoWeb,
            $aprobarMovimientoWeb
        ]);

        $almacenistaWeb = Role::create(['name' => 'almacenista', 'guard_name' => 'web']);
        $almacenistaWeb->givePermissionTo([
            $verProductosWeb,
            $registrarMovimientoWeb
        ]);

        // ----------------------------------------------------
        // 4. Crear roles para el guard 'api' y asignar permisos
        // ----------------------------------------------------
        $repartidorApi = Role::create(['name' => 'repartidor', 'guard_name' => 'api']);
        $repartidorApi->givePermissionTo([
            $verProductosApi,
            $confirmarEntregaApi
        ]);

        // ----------------------------------------------------
        // 5. Crear usuarios de prueba y asignar roles
        // ----------------------------------------------------
        // Admin
        $adminUser = User::create([
            'name' => 'Admin AlmaTrack',
            'email' => 'admin@almatrack.com',
            'password' => bcrypt('Adm1n.Tr@ck2026!'),
        ]);
        $adminUser->assignRole($adminWeb);

        // Supervisor
        $supervisorUser = User::create([
            'name' => 'Supervisor AlmaTrack',
            'email' => 'supervisor@almatrack.com',
            'password' => bcrypt('Sup3rV1s0r_88#'),
        ]);
        $supervisorUser->assignRole($supervisorWeb);

        // Almacenista — asignamos warehouse_id=1 para que la MovementPolicy
        // pueda validar que solo registra movimientos de SU almacén.
        $almacenistaUser = User::create([
            'name'         => 'Almacenista AlmaTrack',
            'email'        => 'almacenista@almatrack.com',
            'password'     => bcrypt('Alm@c3n1st@.99$'),
            'warehouse_id' => 1,
        ]);
        $almacenistaUser->assignRole($almacenistaWeb);

        // Repartidor — usuario exclusivo del guard api, sin acceso web
        $repartidorUser = User::create([
            'name'     => 'Repartidor App',
            'email'    => 'repartidor@almatrack.com',
            'password' => bcrypt('R3p@rt1d0r-API!*'),
        ]);
        // Asignamos el rol del guard api; no puede tener roles web
        $repartidorUser->assignRole($repartidorApi);

        // ----------------------------------------------------
        // 6. Productos de demostración en el inventario
        // ----------------------------------------------------
        $products = [
            ['name' => 'Aceite de motor 10W-40 1L',  'description' => 'Lubricante sintético para motores de gasolina y diésel.', 'price' => 45.50,  'stock' => 120],
            ['name' => 'Cinta de embalaje 48mm',     'description' => 'Cinta adhesiva de polipropileno transparente, 100m de largo.', 'price' => 8.90,   'stock' => 300],
            ['name' => 'Guantes de nitrilo talla M',  'description' => 'Guantes desechables resistentes a químicos, caja de 100 unidades.', 'price' => 35.00,  'stock' => 80],
            ['name' => 'Paleta de madera 1.2×1m',    'description' => 'Paleta estándar para almacenamiento y transporte logístico.', 'price' => 22.00,  'stock' => 50],
            ['name' => 'Estante metálico 5 niveles',  'description' => 'Estantería reforzada 180×90×40cm, capacidad 250 kg por nivel.', 'price' => 320.00, 'stock' => 12],
        ];

        foreach ($products as $data) {
            \App\Models\Product::create($data);
        }
    }
}
