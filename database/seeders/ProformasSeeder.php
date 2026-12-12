<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProformasSeeder extends Seeder
{
    use GeneraLineasVenta;

    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1008);

        $productos = \DB::table('productos')->get();
        $clientes = \DB::table('clientes')->pluck('ID_Cliente')->all();
        $valorDolar = \DB::table('configuraciones')->value('valorDolar');

        $cantidad = 12;

        for ($num = 1; $num <= $cantidad; $num++) {
            $generado = $this->generarLineas($faker, $productos, $valorDolar);
            $iva = 21;
            $total = round($generado['subtotal'] * (1 + $iva / 100), 2);
            $cliente = $faker->randomElement($clientes);
            $fecha = $faker->dateTimeBetween('-12 months', 'now');

            $id = \DB::table('proformas')->insertGetId([
                'FK_ID_Cliente' => $cliente,
                'numProforma'   => $num,
                'fecha'         => $fecha->format('Y-m-d'),
                'operario'      => $faker->randomElement(['admin', 'operador']),
                'porcentajeIVA' => $iva,
                'descuento'     => 0,
                'total'         => $total,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            foreach ($generado['lineas'] as $linea) {
                $linea['FK_ID_Proforma'] = $id;
                \DB::table('proformaItems')->insert($linea);
            }

            // Igual que la app: cada proforma genera una deuda en la cuenta corriente del cliente.
            \DB::table('cuentaCorrienteVenta')->insert([
                'FK_ID_Cliente' => $cliente,
                'numProforma'   => $num,
                'numFactura'    => $faker->boolean(60) ? sprintf('0001-%08d', 1000 + $num) : null,
                'descripcion'   => "Proforma N° $num",
                'aporte'        => 0,
                'deuda'         => $total,
                'fecha'         => $fecha->format('Y-m-d'),
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        \DB::table('configuraciones')->update(['ultimaProforma' => $cantidad]);
    }
}
