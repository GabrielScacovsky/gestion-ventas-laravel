<?php

namespace Database\Seeders;

use DateTime;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class BoletasVentaSeeder extends Seeder
{
    use GeneraLineasVenta;

    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1005);

        $productos = \DB::table('productos')->get();
        $clientes = \DB::table('clientes')->pluck('ID_Cliente')->all();
        $valorDolar = \DB::table('configuraciones')->value('valorDolar');

        $cantidad = 30;

        for ($num = 1; $num <= $cantidad; $num++) {
            $generado = $this->generarLineas($faker, $productos, $valorDolar);
            $iva = 21;
            $total = round($generado['subtotal'] * (1 + $iva / 100), 2);
            $adelanto = round($total * $faker->randomElement([0, 0.3, 0.5]), 2);
            $fecha = $faker->dateTimeBetween('-12 months', 'now');
            $cliente = $faker->randomElement($clientes);
            $numFactura = $faker->boolean(70) ? sprintf('0001-%08d', $num) : null;

            $id = \DB::table('boletasVenta')->insertGetId([
                'FK_ID_Cliente'       => $cliente,
                'numBoletaVenta'      => $num,
                // Las primeras 10 boletas salen de un presupuesto; el resto es venta directa (0).
                'numPresupuestoVenta' => $num <= 10 ? $num : 0,
                'numFactura'          => $numFactura,
                'fecha'               => $fecha->format('Y-m-d'),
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
                $linea['FK_ID_BoletaVenta'] = $id;
                \DB::table('ventas')->insert($linea);
            }

            // Cuenta corriente del cliente: la boleta genera deuda, los pagos generan aportes.
            $this->movimiento($cliente, $num, $numFactura, "Boleta N° $num", 0, $total, $fecha);

            if ($adelanto > 0) {
                $this->movimiento($cliente, $num, $numFactura, "Adelanto boleta N° $num", $adelanto, 0, $fecha);
            }

            if ($faker->boolean(60)) {
                $pago = round(($total - $adelanto) * $faker->randomElement([0.5, 1]), 2);
                $fechaPago = (clone $fecha)->modify('+' . $faker->numberBetween(5, 40) . ' days');
                if ($fechaPago > new DateTime()) {
                    $fechaPago = new DateTime();
                }
                $this->movimiento($cliente, $num, $numFactura, "Pago a cuenta boleta N° $num", $pago, 0, $fechaPago);
            }
        }

        \DB::table('configuraciones')->update(['ultimaBoletaVenta' => $cantidad]);
    }

    private function movimiento($cliente, $num, $numFactura, $descripcion, $aporte, $deuda, $fecha)
    {
        \DB::table('cuentaCorrienteVenta')->insert([
            'FK_ID_Cliente'        => $cliente,
            'numBoletaVenta'       => $num,
            'numBoletaVentaFisica' => $num,
            'numFactura'           => $numFactura,
            'descripcion'          => $descripcion,
            'aporte'               => $aporte,
            'deuda'                => $deuda,
            'fecha'                => $fecha->format('Y-m-d'),
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);
    }
}
