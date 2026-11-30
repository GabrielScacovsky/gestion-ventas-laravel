<?php

use Illuminate\Database\Seeder;

/**
 * Carga datos de demostración. Todos son inventados con Faker (es_AR)
 * y se generan con una semilla fija, así que cada ejecución produce lo mismo.
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('ConfiguracionesSeeder');
        $this->call('UsuariosSeeder');
        $this->call('ProveedoresSeeder');
        $this->call('ProductosSeeder');
        $this->call('ClientesSeeder');
        $this->call('PresupuestosVentaSeeder');
        $this->call('BoletasVentaSeeder');
        $this->call('ProformasSeeder');
        $this->call('BoletasCompraSeeder');
        $this->call('ChequesSeeder');
    }
}
