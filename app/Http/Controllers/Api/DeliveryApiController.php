<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeliveryApiController extends Controller
{
    /**
     * Confirm a delivery.
     * Protegido por el guard api y el permiso 'confirmar entrega'.
     */
    public function confirm(Request $request, $id)
    {
        return response()->json([
            'status' => 'success',
            'message' => "Entrega con ID {$id} ha sido confirmada con éxito por el repartidor " . $request->user()->name . ".",
            'delivery_id' => (int)$id,
            'confirmed_at' => now()->toIso8601String()
        ]);
    }
}
