<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'API Tienda Online',
    version: '1.0.0',
    description: 'Documentación de la API REST'
)]

#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Servidor local'
)]

#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum Token'
)]

/*
|--------------------------------------------------------------------------
| PRODUCTOS
|--------------------------------------------------------------------------
*/

#[OA\Get(
    path: '/api/v1/productos',
    tags: ['Productos'],
    summary: 'Listar productos',
    description: 'Obtiene una lista de productos.',
    responses: [
        new OA\Response(
            response: 200,
            description: 'Lista obtenida correctamente'
        )
    ]
)]

#[OA\Post(
    path: '/api/v1/productos',
    tags: ['Productos'],
    summary: 'Crear producto',
    description: 'Crea un nuevo producto.',
    security: [['bearerAuth' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['nombre', 'precio', 'stock'],
            properties: [
                new OA\Property(
                    property: 'nombre',
                    type: 'string',
                    example: 'AirPods Pro'
                ),
                new OA\Property(
                    property: 'precio',
                    type: 'number',
                    example: 4999
                ),
                new OA\Property(
                    property: 'stock',
                    type: 'integer',
                    example: 10
                )
            ]
        )
    ),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Producto creado correctamente'
        )
    ]
)]

#[OA\Get(
    path: '/api/v1/productos/{producto}',
    tags: ['Productos'],
    summary: 'Mostrar producto',
    description: 'Obtiene un producto por ID.',
    parameters: [
        new OA\Parameter(
            name: 'producto',
            description: 'ID del producto',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        )
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Producto encontrado'
        ),
        new OA\Response(
            response: 404,
            description: 'Producto no encontrado'
        )
    ]
)]

/*
|--------------------------------------------------------------------------
| PEDIDOS
|--------------------------------------------------------------------------
*/

#[OA\Post(
    path: '/api/v1/pedidos',
    tags: ['Pedidos'],
    summary: 'Crear pedido',
    description: 'Registra un nuevo pedido.',
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['nombre_cliente', 'email_cliente'],
            properties: [
                new OA\Property(
                    property: 'nombre_cliente',
                    type: 'string',
                    example: 'Juan Pérez'
                ),
                new OA\Property(
                    property: 'email_cliente',
                    type: 'string',
                    example: 'juan@gmail.com'
                )
            ]
        )
    ),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Pedido creado correctamente'
        )
    ]
)]

#[OA\Get(
    path: '/api/v1/pedidos/{pedido}',
    tags: ['Pedidos'],
    summary: 'Mostrar pedido',
    description: 'Obtiene un pedido por ID.',
    parameters: [
        new OA\Parameter(
            name: 'pedido',
            description: 'ID del pedido',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        )
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Pedido encontrado'
        ),
        new OA\Response(
            response: 404,
            description: 'Pedido no encontrado'
        )
    ]
)]

class SwaggerInfo
{
    //
}