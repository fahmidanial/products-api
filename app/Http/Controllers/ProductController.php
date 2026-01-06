<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Check permission
        abort_if(
            !$user->can('products-view'),
            403,
            'You do not have permission to view products.'
        );

        $products = Product::all();

        return response()->json([
            'data' => $products,
            'message' => 'Products retrieved successfully'
        ], 200);
    }

    /**
     * Display the specified product.
     */
    public function show(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Check permission
        abort_if(
            !$user->can('products-view'),
            403,
            'You do not have permission to view this product.'
        );

        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'data' => $product,
            'message' => 'Product retrieved successfully'
        ], 200);
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Check permission
        abort_if(
            !$user->can('products-create'),
            403,
            'You do not have permission to create products.'
        );

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Validation failed'
            ], 422);
        }

        $product = Product::create($request->all());

        return response()->json([
            'data' => $product,
            'message' => 'Product created successfully'
        ], 201);
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Check permission
        abort_if(
            !$user->can('products-update'),
            403,
            'You do not have permission to update products.'
        );

        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric',
            'stock' => 'sometimes|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Validation failed'
            ], 422);
        }

        $product->update($request->all());

        return response()->json([
            'data' => $product,
            'message' => 'Product updated successfully'
        ], 200);
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Request $request, $id)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        // Check permission
        abort_if(
            !$user->can('products-delete'),
            403,
            'You do not have permission to delete products.'
        );

        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }

    /**
     * Get current users product permissions.
     */
    public function permissions(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        return response()->json([
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name'),
                'can' => [
                    'view_products' => $user->can('products-view'),
                    'create_products' => $user->can('products-create'),
                    'update_products' => $user->can('products-update'),
                    'delete_products' => $user->can('products-delete'),
                ]
            ]
        ]);
    }
}