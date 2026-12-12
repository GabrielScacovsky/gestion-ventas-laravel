<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProveedoresSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('es_AR');
        $faker->seed(1001);

        $condiciones = ['Responsable Inscripto', 'Monotributista', 'Exento'];
        $localidades = ['Córdoba', 'Rosario', 'Mendoza', 'La Plata', 'Tucumán', 'Mar del Plata', 'San Juan', 'Salta'];

        for ($i = 0; $i < 10; $i++) {
            $descuento = $faker->randomElement([0, 5, 10, 15]);

            \DB::table('proveedores')->insert([
                'nombre'        => $faker->company,
                'cuit_cuil'     => '30-' . $faker->numerify('########') . '-' . $faker->numberBetween(0, 9),
                'correo'        => $faker->unique()->companyEmail,
                'telefono'      => $faker->numerify('011 ####-####'),
                'domicilio'     => $faker->streetAddress,
                'localidad'     => $faker->randomElement($localidades),
                'condicionIVA'  => $faker->randomElement($condiciones),
                'descuento'     => $descuento,
                'descuentoReal' => $descuento,
                'observaciones' => $faker->boolean(30) ? 'Entrega en 72 hs.' : null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }
}
