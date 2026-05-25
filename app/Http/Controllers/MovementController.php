<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MovementController extends Controller
{
    /**
     * Store a newly created movement in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|integer',
            'type' => 'required|in:entry,exit',
            'quantity' => 'required|integer|min:1',
        ]);

        // Crear una instancia temporal del movimiento para evaluarla en la Policy
        $movement = new Movement();
        $movement->product_id = $validated['product_id'];
        $movement->warehouse_id = $validated['warehouse_id'];
        $movement->user_id = $request->user()->id;
        $movement->type = $validated['type'];
        $movement->quantity = $validated['quantity'];
        $movement->status = 'pending';

        // Validar la política utilizando la función can nativa a través de Gate
        // Esto lanzará una excepción 403 si el usuario no tiene permiso
        // o si es almacenista y el warehouse_id no coincide con el suyo.
        Gate::authorize('create', $movement);

        $movement->save();

        return redirect()->back()->with('success', 'Movimiento registrado exitosamente.');
    }

    /**
     * Approve the specified movement.
     */
    public function approve(Request $request, Movement $movement)
    {
        // Validar la política utilizando la función can nativa a través de Gate
        Gate::authorize('approve', $movement);

        $movement->status = 'approved';
        $movement->save();

        // Si se aprueba, actualizamos el stock del producto real en almacén
        $product = $movement->product;
        if ($movement->type === 'entry') {
            $product->increment('stock', $movement->quantity);
        } else {
            // Aseguramos que el stock no sea negativo
            $newStock = max(0, $product->stock - $movement->quantity);
            $product->update(['stock' => $newStock]);
        }

        return redirect()->back()->with('success', 'Movimiento aprobado exitosamente y stock actualizado.');
    }
}
