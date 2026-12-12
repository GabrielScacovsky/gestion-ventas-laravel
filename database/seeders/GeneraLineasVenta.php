<?php

namespace Database\Seeders;

/**
 * Genera renglones (medidas, m2, precio) para presupuestos y boletas de venta,
 * con la misma lógica de precios que usa la aplicación: precio de lista × m2 − descuento.
 */
trait GeneraLineasVenta
{
    /**
     * @param  \Faker\Generator $faker
     * @param  \Illuminate\Support\Collection $productos filas de la tabla productos
     * @param  float $valorDolar cotización para pasar a pesos los productos en dólares
     * @return array ['lineas' => [...], 'subtotal' => float]
     */
    protected function generarLineas($faker, $productos, $valorDolar)
    {
        $lineas = [];
        $subtotal = 0;

        for ($i = 0, $n = $faker->numberBetween(1, 4); $i < $n; $i++) {
            $producto = $faker->randomElement($productos->all());

            $tipoLista = $faker->numberBetween(1, 3);
            $precioLista = $producto->{'precio' . $tipoLista};
            $precioOriginal = $producto->tipoMoneda == 1 ? $precioLista * $valorDolar : $precioLista;

            $largo = $faker->randomFloat(2, 0.4, 3.0);
            $alto = $faker->randomFloat(2, 0.3, 1.2);
            $ancho = $faker->randomElement([1.5, 1.8, 2, 3]);
            $m2 = round($largo * $alto, 2);
            $descuento = $faker->randomElement([0, 0, 5]);

            $precio = round($precioOriginal * $m2 * (1 - $descuento / 100), 2);
            $subtotal += $precio;

            $lineas[] = [
                'FK_ID_Producto' => $producto->ID_Producto,
                'medidas'        => $largo . 'x' . $alto,
                'ancho'          => $ancho,
                'm2'             => $m2,
                'precio'         => $precio,
                'precioOriginal' => round($precioOriginal, 2),
                'tipoLista'      => $tipoLista,
                'tipoIVA'        => 21,
                'descuento'      => $descuento,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }

        return ['lineas' => $lineas, 'subtotal' => round($subtotal, 2)];
    }
}
