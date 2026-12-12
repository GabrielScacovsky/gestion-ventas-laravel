<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Carga datos de demostración. Todos son inventados con Faker (es_AR)
 * y se generan con una semilla fija, así que cada ejecución produce lo mismo.
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(ConfiguracionesSeeder::class);
        $this->call(UsuariosSeeder::class);
        $this->call(ProveedoresSeeder::class);
        $this->call(ProductosSeeder::class);
        $this->call(ClientesSeeder::class);
        $this->call(PresupuestosVentaSeeder::class);
        $this->call(BoletasVentaSeeder::class);
        $this->call(ProformasSeeder::class);
        $this->call(BoletasCompraSeeder::class);
        $this->call(ChequesSeeder::class);
    }
}
