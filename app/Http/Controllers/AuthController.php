<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AuthController extends Controller
{
    /**
     * Usuario autenticado + permisos
     */
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([

            'id' => $user->id,

            'name' => $user->name,

            'email' => $user->email,

            'rol' => $user->rol,

            'permisos' => [

                'crear' => Gate::allows('crear-producto'),

                'editar' => Gate::allows('editar-producto'),

                'eliminar' => Gate::allows('eliminar-producto'),

            ],

        ]);
    }
}