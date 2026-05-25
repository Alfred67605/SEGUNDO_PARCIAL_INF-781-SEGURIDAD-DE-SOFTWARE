<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    // Show list of roles - only for admins
    #[Middleware('permission:gestionar roles')]
    public function index(): View
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    // Show form to create a role
    #[Middleware('permission:gestionar roles')]
    public function create(): View
    {
        $permissions = Permission::where('guard_name', 'web')->get();
        return view('roles.create', compact('permissions'));
    }

    // Store new role
    #[Middleware('permission:gestionar roles')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->input('permissions'));
        }

        // Refrescar caché de permisos de Spatie (Requisito E.15)
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente con sus permisos.');
    }

    // Edit role form
    #[Middleware('permission:gestionar roles')]
    public function edit(string $id): View
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::where('guard_name', $role->guard_name)->get();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    // Update role
    #[Middleware('permission:gestionar roles')]
    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);

        $rules = [
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ];

        // Evitar cambiar el nombre del rol 'admin'
        if ($role->name !== 'admin') {
            $rules['name'] = 'required|string|max:255|unique:roles,name,' . $role->id;
        }

        $validated = $request->validate($rules);

        if ($role->name !== 'admin') {
            $role->update([
                'name' => $validated['name'],
            ]);
        }

        $role->syncPermissions($request->input('permissions', []));

        // Refrescar caché de permisos de Spatie (Requisito E.15)
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Rol y permisos actualizados correctamente.');
    }

    // Delete role
    #[Middleware('permission:gestionar roles')]
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        // Impedir eliminar el rol 'admin' (Requisito E.16)
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')->with('error', 'No es posible eliminar el rol admin ya que es crítico para el sistema.');
        }

        $role->delete();

        // Refrescar caché
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
