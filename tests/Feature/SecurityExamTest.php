<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Movement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class SecurityExamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Ejecutar el seeder del examen para poblar roles, permisos, usuarios y productos base
        $this->seed(\Database\Seeders\RoleAndPermissionSeeder::class);
    }

    /**
     * Parte A & Seeder: Verificar que los usuarios y roles se cargaron correctamente con sus respectivos guards.
     */
    public function test_seeder_assigns_correct_guards_roles_and_permissions()
    {
        $admin = User::where('email', 'admin@almatrack.com')->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->hasRole('admin', 'web'));
        $this->assertTrue($admin->hasPermissionTo('ver productos', 'web'));
        $this->assertTrue($admin->hasPermissionTo('gestionar roles', 'web'));

        $repartidor = User::where('email', 'repartidor@almatrack.com')->first();
        $this->assertNotNull($repartidor);
        $this->assertTrue($repartidor->hasRole('repartidor', 'api'));
        $this->assertTrue($repartidor->hasPermissionTo('ver productos', 'api'));
        $this->assertTrue($repartidor->hasPermissionTo('confirmar entrega', 'api'));

        // El repartidor no debe tener permisos del guard web
        $this->assertFalse($repartidor->hasPermissionTo('ver productos', 'web'));
    }

    /**
     * Parte B: Proteger rutas web con atributos #[Middleware].
     */
    public function test_web_routes_protection_for_different_roles()
    {
        $almacenista = User::where('email', 'almacenista@almatrack.com')->first();
        $supervisor = User::where('email', 'supervisor@almatrack.com')->first();
        $admin = User::where('email', 'admin@almatrack.com')->first();
        $product = Product::first();

        // 1. Invitado es redireccionado al login
        $this->get(route('products.index'))->assertRedirect(route('login'));

        // 2. Almacenista puede ver productos (index/show), pero no crear, editar, o eliminar
        $this->actingAs($almacenista)
            ->get(route('products.index'))
            ->assertOk();

        $this->actingAs($almacenista)
            ->get(route('products.show', $product))
            ->assertOk();

        $this->actingAs($almacenista)
            ->get(route('products.create'))
            ->assertStatus(403); // No tiene 'crear productos'

        $this->actingAs($almacenista)
            ->post(route('products.store'), ['name' => 'Test', 'price' => 10, 'stock' => 5])
            ->assertStatus(403);

        $this->actingAs($almacenista)
            ->get(route('products.edit', $product))
            ->assertStatus(403); // No es admin ni supervisor

        $this->actingAs($almacenista)
            ->delete(route('products.destroy', $product))
            ->assertStatus(403); // No tiene 'eliminar productos'

        // 3. Supervisor puede ver productos y editar (vía role_or_permission), pero no crear ni eliminar
        $this->actingAs($supervisor)
            ->get(route('products.edit', $product))
            ->assertOk(); // Admin o Supervisor permitidos en edit por role_or_permission

        $this->actingAs($supervisor)
            ->get(route('products.create'))
            ->assertStatus(403);

        $this->actingAs($supervisor)
            ->delete(route('products.destroy', $product))
            ->assertStatus(403);

        // 4. Admin tiene acceso total
        $this->actingAs($admin)
            ->get(route('products.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Nuevo Producto Test',
                'description' => 'Descripción del test',
                'price' => 99.99,
                'stock' => 10
            ])
            ->assertRedirect(route('products.index'));

        $this->actingAs($admin)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));
    }

    /**
     * Parte C: Policy de movimientos.
     */
    public function test_movement_policy_rules()
    {
        $almacenista = User::where('email', 'almacenista@almatrack.com')->first(); // warehouse_id = 1
        $supervisor = User::where('email', 'supervisor@almatrack.com')->first();
        $product = Product::first();

        // 1. Almacenista registra movimiento para SU almacén (warehouse_id = 1) -> Exitoso
        $this->actingAs($almacenista)
            ->post(route('movements.store'), [
                'product_id' => $product->id,
                'warehouse_id' => 1,
                'type' => 'entry',
                'quantity' => 10,
            ])
            ->assertRedirect();

        // 2. Almacenista intenta registrar movimiento para OTRO almacén (warehouse_id = 2) -> 403 Forbidden
        $this->actingAs($almacenista)
            ->post(route('movements.store'), [
                'product_id' => $product->id,
                'warehouse_id' => 2,
                'type' => 'entry',
                'quantity' => 10,
            ])
            ->assertStatus(403);

        // 3. Supervisor (con 'registrar movimiento') puede registrar para cualquier almacén
        $this->actingAs($supervisor)
            ->post(route('movements.store'), [
                'product_id' => $product->id,
                'warehouse_id' => 99,
                'type' => 'entry',
                'quantity' => 10,
            ])
            ->assertRedirect();

        // 4. Aprobación de movimientos
        $movement = Movement::create([
            'product_id' => $product->id,
            'warehouse_id' => 1,
            'user_id' => $almacenista->id,
            'type' => 'entry',
            'quantity' => 5,
            'status' => 'pending'
        ]);

        // Almacenista intenta aprobar -> 403 (no tiene permiso)
        $this->actingAs($almacenista)
            ->post(route('movements.approve', $movement))
            ->assertStatus(403);

        // Supervisor aprueba -> Exitoso y el stock del producto incrementa
        $initialStock = $product->fresh()->stock;

        $this->actingAs($supervisor)
            ->post(route('movements.approve', $movement))
            ->assertRedirect();

        $this->assertEquals($initialStock + 5, $product->fresh()->stock);
        $this->assertEquals('approved', $movement->fresh()->status);
    }

    /**
     * Parte D: API con guard api y aislamiento de tokens.
     */
    public function test_api_endpoints_isolation_and_permissions()
    {
        $repartidor = User::where('email', 'repartidor@almatrack.com')->first();
        $token = $repartidor->createToken('test-token')->plainTextToken;
        $product = Product::first();

        // 1. Acceso sin token -> 401 Unauthorized
        $this->getJson('/api/products')
            ->assertStatus(401);

        // 2. Repartidor con token puede consultar productos (GET /api/products) -> 200
        $this->getJson('/api/products', [
            'Authorization' => 'Bearer ' . $token
        ])->assertOk()
          ->assertJsonStructure(['status', 'data']);

        // 3. Repartidor con token puede confirmar entregas -> 200
        $this->postJson('/api/deliveries/15/confirm', [], [
            'Authorization' => 'Bearer ' . $token
        ])->assertOk()
          ->assertJsonStructure(['status', 'message', 'delivery_id', 'confirmed_at']);

        // 4. Repartidor con token intenta crear o eliminar un producto -> 403 Forbidden
        // Esto demuestra el aislamiento de tokens y la separación de guards.
        $this->postJson('/api/products', [
            'name' => 'Producto API Hack',
            'price' => 50,
            'stock' => 10
        ], [
            'Authorization' => 'Bearer ' . $token
        ])->assertStatus(403);

        $this->deleteJson('/api/products/' . $product->id, [], [
            'Authorization' => 'Bearer ' . $token
        ])->assertStatus(403);
    }

    /**
     * Parte E: CRUD dinámico de roles en RoleController.
     */
    public function test_roles_crud_and_safety_constraints()
    {
        $admin = User::where('email', 'admin@almatrack.com')->first();
        $supervisor = User::where('email', 'supervisor@almatrack.com')->first();

        // 1. Supervisor no puede acceder al CRUD de roles -> 403
        $this->actingAs($supervisor)
            ->get(route('roles.index'))
            ->assertStatus(403);
        // Limpiar caché de permisos entre cambios de usuario para evitar lecturas obsoletas
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // 2. Admin puede listar roles
        $this->actingAs($admin)
            ->get(route('roles.index'))
            ->assertOk();

        // 3. Admin crea un nuevo rol asignándole permisos del guard web
        $this->actingAs($admin)
            ->post(route('roles.store'), [
                'name' => 'auditor',
                'permissions' => ['ver productos']
            ])
            ->assertRedirect(route('roles.index'));

        $newRole = Role::where('name', 'auditor')->first();
        $this->assertNotNull($newRole);
        $this->assertTrue($newRole->hasPermissionTo('ver productos'));

        // 4. Admin edita el rol y actualiza sus permisos
        $this->actingAs($admin)
            ->put(route('roles.update', $newRole), [
                'name' => 'auditor_senior',
                'permissions' => ['ver productos', 'editar productos']
            ])
            ->assertRedirect(route('roles.index'));

        $newRole = $newRole->fresh();
        $this->assertEquals('auditor_senior', $newRole->name);
        $this->assertTrue($newRole->hasPermissionTo('editar productos'));

        // 5. Admin no puede renombrar el rol 'admin'
        $adminRole = Role::where('name', 'admin')->first();
        $this->actingAs($admin)
            ->put(route('roles.update', $adminRole), [
                'name' => 'superadmin_renombrado',
                'permissions' => ['ver productos', 'gestionar roles']
            ]);

        $this->assertEquals('admin', $adminRole->fresh()->name); // No cambió de nombre

        // 6. Admin intenta eliminar el rol 'admin' -> Redirecciona con error y NO lo elimina
        $this->actingAs($admin)
            ->delete(route('roles.destroy', $adminRole))
            ->assertRedirect(route('roles.index'))
            ->assertSessionHas('error');

        $this->assertNotNull(Role::where('name', 'admin')->first()); // Sigue existiendo

        // 7. Admin puede eliminar otros roles
        $this->actingAs($admin)
            ->delete(route('roles.destroy', $newRole))
            ->assertRedirect(route('roles.index'));

        $this->assertNull(Role::where('name', 'auditor_senior')->first());
    }
}
