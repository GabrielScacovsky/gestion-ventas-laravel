<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class BoletasCompraSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1006);

        // Solo proveedores que tienen productos cargados.
        $porProveedor = \DB::table('productos')->get()->groupBy('FK_ID_Proveedor');
        $proveedores = $porProveedor->keys()->all();

        $cantidad = 15;

        for ($num = 1; $num <= $cantidad; $num++) {
            $proveedor = $faker->randomElement($proveedores);
            $productos = $porProveedor[$proveedor]->all();
            $fecha = $faker->dateTimeBetween('-12 months', 'now');
            $numFactura = sprintf('0003-%08d', $faker->numberBetween(100, 99999));

            $lineas = [];
            $total = 0;
            for ($i = 0, $n = $faker->numberBetween(1, min(3, count($productos))); $i < $n; $i++) {
                $producto = $faker->randomElement($productos);
                $unidades = $faker->numberBetween(1, 10);
                $precio = round($producto->costo * $unidades * ($producto->tipoMoneda == 1 ? 1000 : 1), 2);
                $total += $precio;
                $lineas[] = ['FK_ID_Producto' => $producto->ID_Producto, 'precio' => $precio];
            }

            $total = round($total, 2);
            $adelanto = round($total * $faker->randomElement([0, 0.5]), 2);

            $id = \DB::table('boletasCompra')->insertGetId([
                'FK_ID_Proveedor' => $proveedor,
                'numBoletaCompra' => $num,
                'numFactura'      => $numFactura,
                'fecha'           => $fecha->format('Y-m-d'),
                'operario'        => $faker->randomElement(['admin', 'operador']),
                'adelanto'        => $adelanto,
                'descuento'       => 0,
                'resto'           => round($total - $adelanto, 2),
                'total'           => $total,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            foreach ($lineas as $linea) {
                \DB::table('compras')->insert($linea + [
                    'FK_ID_BoletaCompra' => $id,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
            }

            // Cuenta corriente con el proveedor.
            $this->movimiento($proveedor, $num, $numFactura, "Compra N° $num", 0, $total, $fecha);

            if ($adelanto > 0) {
                $this->movimiento($proveedor, $num, $numFactura, "Adelanto compra N° $num", $adelanto, 0, $fecha);
            }
        }

        \DB::table('configuraciones')->update(['ultimaBoletaCompra' => $cantidad]);
    }

    private function movimiento($proveedor, $num, $numFactura, $descripcion, $aporte, $deuda, $fecha)
    {
        \DB::table('cuentaCorrienteCompra')->insert([
            'FK_ID_Proveedor'       => $proveedor,
            'numBoletaCompra'       => $num,
            'numBoletaCompraFisica' => $num,
            'numFactura'            => $numFactura,
            'descripcion'           => $descripcion,
            'aporte'                => $aporte,
            'deuda'                 => $deuda,
            'fecha'                 => $fecha->format('Y-m-d'),
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);
    }
}
