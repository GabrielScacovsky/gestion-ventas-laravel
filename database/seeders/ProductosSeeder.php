<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProductosSeeder extends Seeder
{
    /**
     * Catálogo genérico de materiales para un taller de revestimientos y muebles a medida.
     * Los precios son por m2 (o por unidad) y salen de un costo base con tres listas.
     */
    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1002);

        // [nombre, tipoInsumo, subcategoria1, costo base]
        $catalogo = [
            ['Tablero melamínico', 'Tableros', 'Melamina', 18000],
            ['Tablero MDF', 'Tableros', 'MDF', 15000],
            ['Placa de terciado', 'Tableros', 'Terciado', 12000],
            ['Placa de cuarzo', 'Revestimientos', 'Cuarzo', 95000],
            ['Placa de granito', 'Revestimientos', 'Granito', 70000],
            ['Placa de porcelanato', 'Revestimientos', 'Porcelanato', 38000],
            ['Mesada de laminado', 'Mesadas', 'Laminado', 24000],
            ['Mesada de madera maciza', 'Mesadas', 'Madera', 52000],
            ['Zócalo MDF', 'Terminaciones', 'Zócalos', 4200],
            ['Cubrecanto PVC', 'Terminaciones', 'Cantos', 900],
            ['Bisagra cazoleta', 'Herrajes', 'Bisagras', 750],
            ['Corredera telescópica', 'Herrajes', 'Correderas', 3800],
            ['Tirador de aluminio', 'Herrajes', 'Tiradores', 1900],
            ['Sellador de poliuretano', 'Insumos', 'Selladores', 6500],
            ['Adhesivo de contacto', 'Insumos', 'Adhesivos', 8200],
        ];

        $modelos = ['Estándar', 'Premium', 'Económico'];
        $proveedores = \DB::table('proveedores')->pluck('ID_Proveedor')->all();

        foreach ($catalogo as $item) {
            list($nombre, $tipo, $sub1, $costoBase) = $item;

            // Cada material se ofrece en dos o tres modelos.
            foreach ($faker->randomElements($modelos, $faker->numberBetween(2, 3)) as $modelo) {
                $factor = $modelo === 'Premium' ? 1.25 : ($modelo === 'Económico' ? 0.85 : 1);
                $costo = round($costoBase * $factor);
                $enDolares = $tipo === 'Revestimientos' && $faker->boolean(40);

                \DB::table('productos')->insert([
                    'FK_ID_Proveedor' => $faker->randomElement($proveedores),
                    'nombre'          => $nombre,
                    'modelo'          => $modelo,
                    'tipoInsumo'      => $tipo,
                    'subcategoria1'   => $sub1,
                    'subcategoria2'   => $faker->randomElement(['Blanco', 'Gris', 'Roble', 'Nogal', 'Negro']),
                    'costo'           => $enDolares ? round($costo / 1000, 2) : $costo,
                    'precio1'         => $enDolares ? round($costo * 1.60 / 1000, 2) : round($costo * 1.60),
                    'precio2'         => $enDolares ? round($costo * 1.45 / 1000, 2) : round($costo * 1.45),
                    'precio3'         => $enDolares ? round($costo * 1.30 / 1000, 2) : round($costo * 1.30),
                    'descuento'       => 0,
                    'tipoMoneda'      => $enDolares ? 1 : 0, // 0 = pesos, 1 = dólares
                    'descripcion'     => $nombre . ' ' . mb_strtolower($modelo) . ' de uso general.',
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }
    }
}
