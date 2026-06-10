<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\User;

class ProductoPolicy
{
    /**
     * Ver productos
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Ver producto
     */
    public function view(User $user, Producto $producto): bool
    {
        return true;
    }

    /**
     * Crear producto
     */
    public function create(User $user): bool
    {
        return in_array($user->rol, [
            'admin',
            'editor'
        ]);
    }

    /**
     * Editar producto
     */
    public function update(User $user, Producto $producto): bool
    {
        return in_array($user->rol, [
            'admin',
            'editor'
        ]);
    }

    /**
     * Eliminar producto
     */
    public function delete(User $user, Producto $producto): bool
    {
        return $user->esAdmin();
    }

    /**
     * Restaurar producto
     */
    public function restore(User $user, Producto $producto): bool
    {
        return false;
    }

    /**
     * Eliminar permanentemente
     */
    public function forceDelete(User $user, Producto $producto): bool
    {
        return false;
    }
}
