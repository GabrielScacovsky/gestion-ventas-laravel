<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ClientesSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1003);

        $condiciones = ['Responsable Inscripto', 'Monotributista', 'Consumidor Final'];
        $localidades = ['Buenos Aires', 'La Plata', 'Quilmes', 'Morón', 'San Isidro', 'Lanús', 'Tigre', 'Pilar'];

        for ($i = 0; $i < 40; $i++) {
            $esEmpresa = $faker->boolean(35);

            \DB::table('clientes')->insert([
                'nombre'        => $esEmpresa ? $faker->company : $faker->name,
                'dni'           => $faker->unique()->numerify('########'),
                'cuit_cuil'     => ($esEmpresa ? '30-' : '20-') . $faker->numerify('########') . '-' . $faker->numberBetween(0, 9),
                'correo'        => $faker->unique()->safeEmail,
                'telefono'      => $faker->numerify('011 ####-####'),
                'domicilio'     => $faker->streetAddress,
                'localidad'     => $faker->randomElement($localidades),
                'condicionIVA'  => $esEmpresa ? 'Responsable Inscripto' : $faker->randomElement($condiciones),
                'descuento'     => $faker->randomElement([0, 0, 5, 10]),
                'observaciones' => $faker->boolean(20) ? 'Cliente frecuente.' : null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }
}
