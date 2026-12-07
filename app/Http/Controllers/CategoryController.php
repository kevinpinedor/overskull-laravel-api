<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use OpenApi\Attributes as OA;

#[OA\Info(title: 'API del catálogo', version: '1.0.0')]

class CategoryController extends Controller
{
    #[OA\Get(
    path: '/api/categories',
    summary: 'Lista todas las categorías',
    tags: ['Categorías'],
    responses: [
        new OA\Response(response: 200, description: 'Categorías consultadas.'),
    ],
    )]

    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'success' => true,
            'message' => 'Categorías consultadas.',
            'data' => $categories,
        ]);
    }

    #[OA\Post(
    path: '/api/categories',
    summary: 'Crea una categoría',
    tags: ['Categorías'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name'],
            properties: [
                new OA\Property(
                    property: 'name',
                    type: 'string',
                    maxLength: 120,
                    example: 'Categoria desde Swagger',
                ),
            ],
            type: 'object',
        ),
    ),
    responses: [
        new OA\Response(response: 201, description: 'Categoría creada.'),
        new OA\Response(response: 422, description: 'Nombre inválido o repetido.'),
    ],
)]
    
    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:categories,name'],
        ]);

        $category = Category::create($datos);

        return response()->json([
            'success' => true,
            'message' => 'Categoría creada.',
            'data' => $category,
        ], 201);
    }
    
    #[OA\Get(
    path: '/api/categories/{category}',
    summary: 'Consulta una categoría por su ID',
    tags: ['Categorías'],
    parameters: [
        new OA\Parameter(
            name: 'category',
            description: 'ID de la categoría',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer'),
            example: 1,
        ),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Categoría consultada.'),
        new OA\Response(response: 404, description: 'La categoría no existe.'),
    ],
)]

    public function show(Category $category)
    {
        return response()->json([
            'success' => true,
            'message' => 'Categoría consultada.',
            'data' => $category,
        ]);
    }
    
    #[OA\Put(
    path: '/api/categories/{category}',
    summary: 'Actualiza el nombre de una categoría',
    tags: ['Categorías'],
    parameters: [
        new OA\Parameter(
            name: 'category',
            description: 'ID de la categoría',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer'),
        ),
    ],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name'],
            properties: [
                new OA\Property(property: 'name', type: 'string', maxLength: 120),
            ],
            type: 'object',
            example: ['name' => 'Categoria temporal editada'],
        ),
    ),
    responses: [
        new OA\Response(response: 200, description: 'Categoría actualizada.'),
        new OA\Response(response: 404, description: 'La categoría no existe.'),
        new OA\Response(response: 422, description: 'Nombre inválido o repetido.'),
    ],
)]


    public function update(Request $request, Category $category)
    {
    $datos = $request->validate([
        'name' => [
            'required',
            'string',
            'max:120',
            Rule::unique('categories', 'name')->ignore($category),
        ],
    ]);

    $category->update($datos);

    return response()->json([
        'success' => true,
        'message' => 'Categoría actualizada.',
        'data' => $category,
    ]);
    }

    #[OA\Delete(
    path: '/api/categories/{category}',
    summary: 'Elimina una categoría',
    tags: ['Categorías'],
    parameters: [
        new OA\Parameter(
            name: 'category',
            description: 'ID de la categoría',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer'),
        ),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Categoría eliminada.'),
        new OA\Response(response: 404, description: 'La categoría no existe.'),
        new OA\Response(response: 409, description: 'La categoría tiene productos asociados.'),
    ],
)]

    public function destroy(Category $category)
   {
    try {
        $category->delete();
    } catch (QueryException $error) {
        if ((int) ($error->errorInfo[1] ?? 0) !== 1451) {
            throw $error;
        }

        abort(409, 'La categoría tiene productos asociados.');
    }

    return response()->json([
        'success' => true,
        'message' => 'Categoría eliminada.',
        'data' => null,
    ]);
    }

}