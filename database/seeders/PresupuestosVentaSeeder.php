<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PresupuestosVentaSeeder extends Seeder
{
    use GeneraLineasVenta;

    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1004);

        $productos = \DB::table('productos')->get();
        $clientes = \DB::table('clientes')->pluck('ID_Cliente')->all();
        $valorDolar = \DB::table('configuraciones')->value('valorDolar');

        $cantidad = 15;

        for ($num = 1; $num <= $cantidad; $num++) {
            $generado = $this->generarLineas($faker, $productos, $valorDolar);
            $iva = 21;
            $total = round($generado['subtotal'] * (1 + $iva / 100), 2);
            $adelanto = round($total * $faker->randomElement([0, 0.3, 0.5]), 2);

            $id = \DB::table('presupuestosVenta')->insertGetId([
                'FK_ID_Cliente'       => $faker->randomElement($clientes),
                'numPresupuestoVenta' => $num,
                'fecha'               => $faker->dateTimeBetween('-12 months', 'now')->format('Y-m-d'),
                'operario'            => $faker->randomElement(['admin', 'operador']),
                'porcentajeIVA'       => $iva,
                'adelanto'            => $adelanto,
                'descuento'           => 0,
                'resto'               => round($total - $adelanto, 2),
                'total'               => $total,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            foreach ($generado['lineas'] as $linea) {
                $linea['FK_ID_PresupuestoVenta'] = $id;
                \DB::table('consultas')->insert($linea);
            }
        }

        \DB::table('configuraciones')->update(['ultimoPresupuestoVenta' => $cantidad]);
    }
}
