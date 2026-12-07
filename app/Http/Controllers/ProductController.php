<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use OpenApi\Attributes as OA;

class ProductController extends Controller
{
    #[OA\Get(
    path: '/api/products',
    summary: 'Lista los productos con sus categorías',
    tags: ['Productos'],
    responses: [
        new OA\Response(response: 200, description: 'Productos consultados.'),
    ],
)]

    public function index()
    {
        $products = Product::with('category')->get();

        return response()->json([
            'success' => true,
            'message' => 'Productos consultados.',
            'data' => $products,
        ]);
    }
    
    #[OA\Post(
    path: '/api/products',
    summary: 'Crea un producto',
    tags: ['Productos'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'price', 'stock', 'category_id'],
            properties: [
                new OA\Property(property: 'name', type: 'string', maxLength: 120),
                new OA\Property(property: 'description', type: 'string', maxLength: 1000, nullable: true),
                new OA\Property(property: 'price', type: 'number', minimum: 0.01, maximum: 99999999.99),
                new OA\Property(property: 'stock', type: 'integer', minimum: 0, maximum: 2147483647),
                new OA\Property(property: 'category_id', type: 'integer', description: 'ID de una categoría existente'),
            ],
            type: 'object',
            example: [
                'name' => 'Polo desde Swagger',
                'description' => 'Producto para probar la documentación',
                'price' => 35.90,
                'stock' => 12,
                'category_id' => 1,
            ],
        ),
    ),
    responses: [
        new OA\Response(response: 201, description: 'Producto creado.'),
        new OA\Response(response: 422, description: 'Datos del producto inválidos.'),
    ],
)]

    public function store(Request $request)
    {
    $datos = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'description' => ['nullable', 'string', 'max:1000'],
        'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
        'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
        'category_id' => ['required', 'integer', 'exists:categories,id'],
    ]);

    $product = Product::create($datos);
    $product->load('category');

    return response()->json([
        'success' => true,
        'message' => 'Producto creado.',
        'data' => $product,
    ], 201);
    }
    
    
    #[OA\Get(
    path: '/api/products/{product}',
    summary: 'Consulta un producto por su ID',
    tags: ['Productos'],
    parameters: [
        new OA\Parameter(
            name: 'product',
            description: 'ID del producto',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer'),
        ),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Producto consultado.'),
        new OA\Response(response: 404, description: 'El producto no existe.'),
    ],
)]
    
    public function show(Product $product)
    { 
    $product->load('category');

    return response()->json([
        'success' => true,
        'message' => 'Producto consultado.',
        'data' => $product,
    ]);
    }
    
    #[OA\Patch(
    path: '/api/products/{product}',
    summary: 'Actualiza los campos enviados de un producto',
    tags: ['Productos'],
    parameters: [
        new OA\Parameter(
            name: 'product',
            description: 'ID del producto',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer'),
        ),
    ],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', maxLength: 120),
                new OA\Property(property: 'description', type: 'string', maxLength: 1000, nullable: true),
                new OA\Property(property: 'price', type: 'number', minimum: 0.01, maximum: 99999999.99),
                new OA\Property(property: 'stock', type: 'integer', minimum: 0, maximum: 2147483647),
                new OA\Property(property: 'category_id', type: 'integer', description: 'ID de una categoría existente'),
            ],
            type: 'object',
            example: ['stock' => 8],
        ),
    ),
    responses: [
        new OA\Response(response: 200, description: 'Producto actualizado.'),
        new OA\Response(response: 404, description: 'El producto no existe.'),
        new OA\Response(response: 422, description: 'Datos del producto inválidos.'),
    ],
)]


    public function update(Request $request, Product $product)
    {
    $datos = $request->validate([
        'name' => ['sometimes', 'required', 'string', 'max:120'],
        'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
        'price' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
        'stock' => ['sometimes', 'required', 'integer', 'min:0', 'max:2147483647'],
        'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
    ]);

    $product->update($datos);
    $product->load('category');

    return response()->json([
        'success' => true,
        'message' => 'Producto actualizado.',
        'data' => $product,
    ]);
    }
    
    #[OA\Delete(
    path: '/api/products/{product}',
    summary: 'Elimina un producto',
    tags: ['Productos'],
    parameters: [
        new OA\Parameter(
            name: 'product',
            description: 'ID del producto que se eliminará',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer'),
        ),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Producto eliminado.'),
        new OA\Response(response: 404, description: 'El producto no existe.'),
    ],
)]

    public function destroy(Product $product)
    {
    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Producto eliminado.',
        'data' => null,
    ]);
    }
}