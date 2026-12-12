<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ConfiguracionesSeeder extends Seeder
{
    public function run()
    {
        // Los números de boleta se actualizan al final de BoletasVenta/BoletasCompra/PresupuestosVenta.
        \DB::table('configuraciones')->insert([
            'ultimaBoletaCompra'     => 0,
            'ultimaBoletaVenta'      => 0,
            'ultimoPresupuestoVenta' => 0,
            'ultimaProforma'         => 0,
            'correo'                 => 'demo@example.com',
            'valorDolar'             => 1000,
            'created_at'             => now(),
            'updated_at'             => now(),
        ]);
    }
}
