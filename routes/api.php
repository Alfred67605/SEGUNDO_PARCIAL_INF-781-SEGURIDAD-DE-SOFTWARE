<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\DeliveryApiController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Endpoint público para obtener un token de acceso (Sanctum)
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Credenciales inválidas.'
        ], 401);
    }

    // Crear token con Sanctum
    $token = $user->createToken('repartidor-token')->plainTextToken;

    return response()->json([
        'status' => 'success',
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
        ]
    ]);
});

// Rutas protegidas por Sanctum y control de roles/permisos del guard 'api'
Route::middleware('auth:api')->group(function () {
    
    // Obtener información del usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // 11. GET /api/products protegido para el guard api con permiso 'ver productos'
    Route::get('/products', [ProductApiController::class, 'index'])
        ->middleware('permission:ver productos,api');

    // Rutas de pruebas: Crear y eliminar productos protegidos para el guard api
    // Estas rutas permiten demostrar que un repartidor con token de API
    // NO tiene permiso 'crear productos' ni 'eliminar productos' del guard api,
    // por lo que cualquier intento de consumirlas resultará en 403 Forbidden.
    Route::post('/products', [ProductApiController::class, 'store'])
        ->middleware('permission:crear productos,api');
    
    Route::delete('/products/{product}', [ProductApiController::class, 'destroy'])
        ->middleware('permission:eliminar productos,api');

    // 12. POST /api/deliveries/{id}/confirm que exige el permiso 'confirmar entrega' del guard api
    Route::post('/deliveries/{id}/confirm', [DeliveryApiController::class, 'confirm'])
        ->middleware('permission:confirmar entrega,api');
});
