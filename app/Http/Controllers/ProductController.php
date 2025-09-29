<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::query();

        // Ordenamiento
        if ($request->has('sort_by') && $request->has('sort_order')) {
            $query->orderBy($request->sort_by, $request->sort_order);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Paginación
        $perPage  = $request->get('per_page', 10);
        $products = $query->paginate($perPage);

        return response()->json($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_code'    => 'required|string|unique:products|regex:/^[a-zA-Z0-9]+$/',
            'name'            => 'required|string|regex:/^[a-zA-Z0-9\s]+$/',
            'quantity'        => 'required|integer|min:0',
            'photo'           => 'nullable|image|mimes:jpeg,jpg,png,gif|max:1536',
            'price'           => 'required|numeric|min:0',
            'entry_date'      => 'required|date_format:d/m/Y',
            'expiration_date' => 'required|date_format:d/m/Y|after_or_equal:entry_date',
        ]);

        // Procesar la foto si existe
        if ($request->hasFile('photo')) {
            $path               = $request->file('photo')->store('products', 'public');
            $validated['photo'] = $path;
        }

        // Convertir fechas al formato de base de datos
        $validated['entry_date']      = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['entry_date'])->format('Y-m-d');
        $validated['expiration_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['expiration_date'])->format('Y-m-d');

        $product = Product::create($validated);

        return response()->json($product, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'product_code'    => 'required|string|regex:/^[a-zA-Z0-9]+$/|unique:products,product_code,' . $product->id,
            'name'            => 'required|string|regex:/^[a-zA-Z0-9\s]+$/',
            'quantity'        => 'required|integer|min:0',
            'photo'           => 'nullable|image|mimes:jpeg,jpg,png,gif|max:1536',
            'price'           => 'required|numeric|min:0',
            'entry_date'      => 'required|date_format:d/m/Y',
            'expiration_date' => 'required|date_format:d/m/Y|after_or_equal:entry_date',
        ]);

        // Procesar la foto si existe
        if ($request->hasFile('photo')) {
            // Eliminar foto anterior si existe
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }

            $path               = $request->file('photo')->store('products', 'public');
            $validated['photo'] = $path;
        }

        // Convertir fechas al formato de base de datos
        $validated['entry_date']      = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['entry_date'])->format('Y-m-d');
        $validated['expiration_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['expiration_date'])->format('Y-m-d');

        $product->update($validated);

        return response()->json($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        // Eliminar foto si existe
        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        $product->delete();

        return response()->json(null, 204);
    }

    public function checkProductCode(Request $request)
    {
        $request->validate([
            'product_code' => 'required|string',
            'exclude_id'   => 'nullable|integer',
        ]);

        try {
            $query = Product::where('product_code', $request->product_code);

            if ($request->has('exclude_id') && $request->exclude_id) {
                $query->where('id', '!=', $request->exclude_id);
            }

            $exists = $query->exists();

            return response()->json([
                'exists'  => $exists,
                'message' => $exists ? 'El código de producto ya existe' : 'Código disponible',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'exists'  => false,
                'message' => 'Error al verificar el código',
            ], 500);
        }
    }
}
