<?php

namespace App\Policies;

use App\Models\Movement;
use App\Models\User;

class MovementPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ver productos');
    }

    /**
     * Determine whether the user can create models.
     * Un almacenista solo puede registrar movimientos de SU propio almacén (campo warehouse_id).
     */
    public function create(User $user, Movement $movement): bool
    {
        // Debe tener el permiso 'registrar movimiento'
        if (!$user->hasPermissionTo('registrar movimiento')) {
            return false;
        }

        // Si es almacenista, solo puede registrar de SU propio almacén (campo warehouse_id)
        if ($user->hasRole('almacenista')) {
            return $user->warehouse_id !== null && (int)$user->warehouse_id === (int)$movement->warehouse_id;
        }

        // admin y supervisor pueden registrar movimientos en cualquier almacén
        return true;
    }

    /**
     * Determine whether the user can approve the movement.
     * 'aprobar movimiento' solo lo puede ejecutar quien tenga ese permiso.
     */
    public function approve(User $user, Movement $movement): bool
    {
        return $user->hasPermissionTo('aprobar movimiento');
    }
}
