<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    /**
     * Display a listing of the products.
     * Protegido por el guard api y el permiso 'ver productos'.
     */
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'status' => 'success',
            'data' => $products
        ]);
    }

    /**
     * Store a newly created product via API.
     * Protegido por el guard api y el permiso 'crear productos'.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Producto creado vía API exitosamente.',
            'data' => $product
        ], 201);
    }

    /**
     * Remove the specified product via API.
     * Protegido por el guard api y el permiso 'eliminar productos'.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Producto eliminado vía API exitosamente.'
        ]);
    }
}
