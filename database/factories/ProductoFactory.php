<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Categoria;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'nombre' => fake()->words(3, true),

            'descripcion' => fake()->paragraph(),

            'precio' => fake()->randomFloat(2, 100, 50000),

            'stock' => fake()->numberBetween(0, 100),

            'categoria_id' => Categoria::factory(),

            'imagen' => null,

        ];
    }
}