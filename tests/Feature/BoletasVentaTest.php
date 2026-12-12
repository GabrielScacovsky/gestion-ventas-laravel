<?php

namespace Tests\Feature;

use App\BoletasVenta;
use App\Cliente;
use App\Configuracion;
use App\CuentaCorrienteVenta;
use App\Producto;
use App\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * El flujo que más dinero mueve: emitir y anular una boleta de venta.
 */
class BoletasVentaTest extends TestCase
{
    use RefreshDatabase;

    private $cliente;
    private $producto;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\ConfiguracionesSeeder::class);
        $this->cliente = Cliente::create(['nombre' => 'Cliente boleta', 'telefono' => '1', 'domicilio' => 'Calle 1']);
        $this->producto = Producto::first() ?: $this->crearProducto();
    }

    private function crearProducto()
    {
        $this->seed(\Database\Seeders\ProveedoresSeeder::class);
        $this->seed(\Database\Seeders\ProductosSeeder::class);

        return Producto::first();
    }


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

    private function datosBoleta($cantidad = 3)
    {
        return [
            'crearFecha'         => '2026-02-01',
            'crearBuscarCliente' => $this->cliente->ID_Cliente,
            'crearNombre'        => 'Cliente boleta',
            'crearTelefono'      => '1',
            'crearDomicilio'     => 'Calle 1',
            'crearOperario'      => 'admin',
            'crearBCDescuento'   => 0,
            'crearIVA'           => 21,
            'inputCrearBCTotal'  => 9000,
            'crearNumFactura'    => 'A-0001',
            'guardarBoletaVenta' => 'guardar',

            'selectCrearInsumo'                 => [$this->producto->ID_Producto],
            'crearMedidaLargo'                  => [100],
            'crearMedidaAlto'                   => [50],
            'crearMedidaAncho'                  => [10],
            'crearM2'                           => [0.5],
            'crearCantidad'                     => [$cantidad],
            'crearPrecioM2'                     => [3000],
            'crearPrecioUnitario'               => [3000],
            'selectCrearCampoIVA'               => [21],
            'selectCrearCampoDescuentoUnitario' => [0],
        ];
    }

    public function testCrearBoletaExigeFecha()
    {
        $this->sesion()->post('/boletasVenta', [])->assertSessionHasErrors('crearFecha');
        $this->assertEquals(0, BoletasVenta::count());
    }

    public function testCrearBoletaGeneraBoletaVentasYCuentaCorriente()
    {
        $this->soloMysql('Crear boletas necesita MySQL (numPresupuestoVenta es obligatorio en SQLite)');
        $antes = Configuracion::first()->ultimaBoletaVenta;

        $this->sesion()->post('/boletasVenta', $this->datosBoleta(3))
            ->assertRedirect('/boletasVenta')
            ->assertSessionHas('success', '¡Boleta Creada!');

        $this->assertEquals(1, BoletasVenta::count());
        $this->assertEquals(3, Venta::count(), 'Una fila de ventas por unidad');
        $this->assertEquals($antes + 1, Configuracion::first()->ultimaBoletaVenta);

        $cc = CuentaCorrienteVenta::where('FK_ID_Cliente', $this->cliente->ID_Cliente)->first();
        $this->assertNotNull($cc);
        $this->assertEquals($antes + 1, $cc->numBoletaVenta);
        $this->assertEquals(0, $cc->aporte);
        $this->assertEquals(9000, $cc->deuda);
        $this->assertEquals('A-0001', $cc->numFactura);
    }

    public function testDosBoletasSeguidasTienenNumerosConsecutivos()
    {
        $this->soloMysql('Crear boletas necesita MySQL (numPresupuestoVenta es obligatorio en SQLite)');
        $this->sesion()->post('/boletasVenta', $this->datosBoleta(1));
        $this->sesion()->post('/boletasVenta', $this->datosBoleta(1));

        $numeros = BoletasVenta::orderBy('ID_BoletaVenta')->pluck('numBoletaVenta')->all();
        $this->assertEquals($numeros[0] + 1, $numeros[1]);
    }

    public function testEliminarBoletaBorraBoletaVentasYCuentaCorriente()
    {
        $this->soloMysql('Crear boletas necesita MySQL (numPresupuestoVenta es obligatorio en SQLite)');
        $this->sesion()->post('/boletasVenta', $this->datosBoleta(2));
        $numero = BoletasVenta::first()->numBoletaVenta;

        $this->sesion()->delete('/boletasVenta/1', ['eliminarNumBoleta' => $numero])
            ->assertRedirect('/boletasVenta')
            ->assertSessionHas('success', '¡Boleta Eliminada!');

        $this->assertEquals(0, BoletasVenta::count());
        $this->assertEquals(0, Venta::count());
        $this->assertEquals(0, CuentaCorrienteVenta::where('numBoletaVenta', $numero)->count());
    }
}
