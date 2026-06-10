<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Str;

class CategoriaProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            'iPhone',
            'Mac',
            'iPad',
            'Apple Watch',
            'AirPods',
            'Apple Pencil',
            'Magic Keyboard',
            'Accesorios'
        ];

        foreach ($categorias as $nombre) {

            $categoria = Categoria::create([
                'nombre' => $nombre,
                'slug' => Str::slug($nombre),
                'descripcion' => 'Productos oficiales Apple de la categoría ' . $nombre,
            ]);

            for ($i = 1; $i <= 5; $i++) {

                Producto::create([

                    'nombre' => match($nombre) {

                        'iPhone' => collect([
                            'iPhone 13',
                            'iPhone 14',
                            'iPhone 15',
                            'iPhone 15 Pro Max',
                            'iPhone 16 Pro'
                        ])->random(),

                        'Mac' => collect([
                            'MacBook Air M3',
                            'MacBook Pro M4',
                            'iMac M3',
                            'Mac Mini'
                        ])->random(),

                        'iPad' => collect([
                            'iPad Air',
                            'iPad Pro',
                            'iPad Mini',
                            'iPad 10th Gen'
                        ])->random(),

                        'Apple Watch' => collect([
                            'Apple Watch Series 10',
                            'Apple Watch Ultra',
                            'Apple Watch SE'
                        ])->random(),

                        'AirPods' => collect([
                            'AirPods 3',
                            'AirPods Pro 2',
                            'AirPods Max'
                        ])->random(),

                        'Apple Pencil' => collect([
                            'Apple Pencil USB-C',
                            'Apple Pencil 2',
                            'Apple Pencil Pro'
                        ])->random(),

                        'Magic Keyboard' => collect([
                            'Magic Keyboard para iPad',
                            'Magic Keyboard Touch ID'
                        ])->random(),

                        'Accesorios' => collect([
                            'Cargador MagSafe',
                            'Cable USB-C Apple',
                            'Funda FineWoven',
                            'Adaptador USB-C'
                        ])->random(),

                        default => $nombre . ' ' . $i,
                    },

                    'descripcion' =>
                        'Producto premium Apple con excelente rendimiento, diseño elegante y tecnología avanzada.',

                    'precio' => rand(2500, 45000),

                    'stock' => rand(3, 25),

                    'categoria_id' => $categoria->id,
                ]);
            }
        }
    }
}