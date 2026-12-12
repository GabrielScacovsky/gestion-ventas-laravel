<?php

namespace Database\Seeders;

use DateTime;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ChequesSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1007);

        $clientes = \DB::table('clientes')->pluck('ID_Cliente')->all();
        $bancos = ['Banco Nación', 'Banco Provincia', 'Banco Galicia', 'Santander', 'BBVA', 'Banco Macro', 'ICBC'];

        for ($i = 0; $i < 25; $i++) {
            $entrada = $faker->dateTimeBetween('-8 months', 'now');
            $fechaCheque = (clone $entrada)->modify('+' . $faker->numberBetween(0, 90) . ' days');
            // Algunos cheques ya se depositaron o entregaron (tienen fecha de salida).
            $salida = $faker->boolean(50) && $fechaCheque <= new DateTime()
                ? (clone $fechaCheque)->modify('+' . $faker->numberBetween(0, 5) . ' days')->format('Y-m-d')
                : null;

            \DB::table('cheques')->insert([
                'FK_ID_Cliente' => $faker->randomElement($clientes),
                'banco'         => $faker->randomElement($bancos),
                'numCheque'     => $faker->numerify('########'),
                'importe'       => $faker->numberBetween(20, 600) * 1000,
                'identificacionPropia' => $i + 1, // identificador interno
                'observaciones' => $faker->boolean(25) ? 'Cheque a 30 días.' : null,
                'fechaEntrada'  => $entrada->format('Y-m-d'),
                'fechaCheque'   => $fechaCheque->format('Y-m-d'),
                'fechaSalida'   => $salida,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }
}
