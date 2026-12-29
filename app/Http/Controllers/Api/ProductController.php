<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    // GET /api/products
    public function index(Request $request)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'price_min' => ['sometimes', 'numeric', 'min:0'],
            'price_max' => ['sometimes', 'numeric', 'min:0', 'gte:price_min'],
            'sort' => ['sometimes', 'string', 'max:100'],
            'direction' => ['sometimes', 'in:asc,desc'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $query = Product::query();

        if (!empty($validated['name'])) {
            $query->where('name', 'like', '%'.$validated['name'].'%');
        }

        if (isset($validated['price_min'])) {
            $query->where('price', '>=', $validated['price_min']);
        }

        if (isset($validated['price_max'])) {
            $query->where('price', '<=', $validated['price_max']);
        }

        $allowedSorts = ['id', 'name', 'price', 'quantity', 'created_at'];
        $sortFields = array_map('trim', explode(',', $validated['sort'] ?? 'id'));
        $direction = $validated['direction'] ?? 'asc';
        $appliedSorts = [];

        foreach ($sortFields as $field) {
            if (in_array($field, $allowedSorts, true) && !in_array($field, $appliedSorts, true)) {
                $query->orderBy($field, $direction);
                $appliedSorts[] = $field;
            }
        }

        if ($appliedSorts === []) {
            $query->orderBy('id', 'asc');
        } elseif (!in_array('id', $appliedSorts, true)) {
            $query->orderBy('id', 'asc');
        }

        return ProductResource::collection(
            $query->paginate(10)->withQueryString()
        )->response();
    }

    // POST /api/products
    public function store(ProductStoreRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return response()->json([
            'message' => 'Produit créé avec succès',
            'data' => new ProductResource($product),
        ], 201);
    }

    // GET /api/products/{product}
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product);
    }

    // PUT/PATCH /api/products/{product}
    public function update(ProductUpdateRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        return response()->json([
            'message' => 'Produit mis à jour avec succès',
            'data' => new ProductResource($product->fresh()),
        ]);
    }

    // DELETE /api/products/{product}
    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }
}
