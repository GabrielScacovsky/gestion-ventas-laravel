<?php

namespace Tests\Feature;

use App\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientesTest extends TestCase
{
    use RefreshDatabase;

    private function sesion()
    {
        return $this->withSession(['logueado' => true, 'usuario' => 'admin', 'seguridad' => 1]);
    }

    public function testCrearClienteLoGuarda()
    {
        $this->sesion()->post('/clientes', [
            'crearNombre'   => 'Cliente de prueba',
            'crearTelefono' => '1155550000',
        ]);

        $this->assertDatabaseHas('clientes', ['nombre' => 'Cliente de prueba', 'telefono' => '1155550000']);
    }

    public function testCrearClienteExigeNombreYTelefono()
    {
        $this->sesion()->post('/clientes', [])->assertSessionHasErrors(['crearNombre', 'crearTelefono']);
        $this->assertEquals(0, Cliente::count());
    }

    public function testModificarCliente()
    {
        $cliente = Cliente::create(['nombre' => 'Viejo', 'telefono' => '1']);

        $this->sesion()->put('/clientes/' . $cliente->ID_Cliente, [
            'modificarID_Cliente' => $cliente->ID_Cliente,
            'modificarNombre'     => 'Nuevo',
            'modificarTelefono'   => '2',
        ]);

        $this->assertDatabaseHas('clientes', ['ID_Cliente' => $cliente->ID_Cliente, 'nombre' => 'Nuevo', 'telefono' => '2']);
    }

    public function testEliminarCliente()
    {
        $cliente = Cliente::create(['nombre' => 'Borrar', 'telefono' => '1']);

        $this->sesion()->delete('/clientes/' . $cliente->ID_Cliente, ['eliminarID_Cliente' => $cliente->ID_Cliente]);

        $this->assertDatabaseMissing('clientes', ['ID_Cliente' => $cliente->ID_Cliente]);
    }
}
