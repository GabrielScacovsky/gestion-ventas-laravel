<?php

namespace Tests\Feature;

use App\Cliente;
use App\CuentaCorrienteVenta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CuentaCorrienteTest extends TestCase
{
    use RefreshDatabase;


    /** Esta prueba necesita MySQL: SQLite es más estricto que la base real del sistema. */
    private function soloMysql($motivo)
    {
        if (\DB::connection()->getDriverName() === 'sqlite') {
            $this->markTestSkipped($motivo . ' (corré: vendor\\bin\\phpunit -c phpunit.mysql.xml)');
        }
    }

    private function sesion()
    {
        return $this->withSession(['logueado' => true, 'usuario' => 'admin', 'seguridad' => 1]);
    }

    public function testAporteSimpleSeGuardaYRedirigeALaCuentaDelCliente()
    {
        $cliente = Cliente::create(['nombre' => 'Cliente CC', 'telefono' => '1']);

        $respuesta = $this->sesion()->post('/cuentaCorrienteVenta', [
            'guardarAporte'      => 'aporteSimple',
            'crearBuscarCliente' => $cliente->ID_Cliente,
            'crearFecha'         => '2026-01-15',
            'crearHaber'         => 2500,
            'crearDebe'          => 0,
            'crearDescripcion'   => 'Pago parcial',
        ]);

        $respuesta->assertRedirect('/cuentaCorrienteVenta/' . $cliente->ID_Cliente . '/edit/');
        $this->assertDatabaseHas('cuentaCorrienteVenta', [
            'FK_ID_Cliente' => $cliente->ID_Cliente,
            'aporte'        => 2500,
            'deuda'         => 0,
            'descripcion'   => 'Pago parcial',
        ]);
    }

    public function testAporteSimpleExigeClienteYFecha()
    {
        $this->sesion()->post('/cuentaCorrienteVenta', ['guardarAporte' => 'aporteSimple'])
            ->assertSessionHasErrors(['crearBuscarCliente', 'crearFecha']);

        $this->assertEquals(0, CuentaCorrienteVenta::count());
    }

    public function testElSaldoEsDeudaMenosAportes()
    {
        $cliente = Cliente::create(['nombre' => 'Cliente saldo', 'telefono' => '1']);
        CuentaCorrienteVenta::create(['FK_ID_Cliente' => $cliente->ID_Cliente, 'fecha' => '2026-01-01', 'aporte' => 0, 'deuda' => 10000]);
        CuentaCorrienteVenta::create(['FK_ID_Cliente' => $cliente->ID_Cliente, 'fecha' => '2026-01-10', 'aporte' => 4000, 'deuda' => 0]);

        $this->assertEquals(6000, CuentaCorrienteVenta::where('FK_ID_Cliente', $cliente->ID_Cliente)->sum('deuda')
            - CuentaCorrienteVenta::where('FK_ID_Cliente', $cliente->ID_Cliente)->sum('aporte'));

        if (\DB::connection()->getDriverName() === 'sqlite') {
            // La pantalla de la cuenta usa "SET @csum=0" (saldo acumulado), válido solo en MySQL.
            $this->markTestIncomplete('La pantalla de la cuenta corriente solo se prueba en MySQL');
        }

        // La pantalla lee el valor del dólar de la configuración.
        $this->seed(\Database\Seeders\ConfiguracionesSeeder::class);

        $this->sesion()->get('/cuentaCorrienteVenta/' . $cliente->ID_Cliente . '/edit')->assertStatus(200);
    }

    public function testElPdfDeLaCuentaCorrienteSeDescarga()
    {
        $this->soloMysql('El PDF usa RIGHT JOIN, que SQLite no soporta');
        $cliente = Cliente::create(['nombre' => 'Cliente PDF', 'telefono' => '1']);
        CuentaCorrienteVenta::create(['FK_ID_Cliente' => $cliente->ID_Cliente, 'fecha' => '2026-01-01', 'aporte' => 0, 'deuda' => 500]);

        $respuesta = $this->sesion()->get('/cta-venta-pdf?elegirCtaPdf=' . $cliente->ID_Cliente);

        $respuesta->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $respuesta->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $respuesta->baseResponse->getContent() ?: '');
    }
}
