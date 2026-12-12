<?php

namespace Tests\Feature;

use App\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Login, logout y protección de rutas.
 */
class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    /** Páginas principales: todas deben exigir sesión. */
    private $rutasProtegidas = [
        '/clientes',
        '/insumos',
        '/proveedores',
        '/boletasVenta',
        '/boletasCompra',
        '/presupuestosVenta',
        '/cuentaCorrienteVenta',
        '/cuentaCorrienteCompra',
        '/proformas',
        '/cheques',
        '/configuracion',
    ];

    public function testLaPantallaDeLoginSeMuestra()
    {
        $this->get('/login')->assertStatus(200);
        $this->get('/')->assertStatus(200);
    }

    public function testSinSesionTodasLasPaginasRedirigenAlLogin()
    {
        foreach ($this->rutasProtegidas as $ruta) {
            $this->get($ruta)->assertRedirect('/login');
        }
    }

    public function testSinSesionNoSePuedeCrearBorrarNiModificar()
    {
        $this->post('/clientes', ['crearNombre' => 'Intruso', 'crearTelefono' => '1'])
            ->assertRedirect('/login');
        $this->assertDatabaseMissing('clientes', ['nombre' => 'Intruso']);

        $this->delete('/clientes/1', ['eliminarID_Cliente' => 1])->assertRedirect('/login');
        $this->put('/clientes/1', [])->assertRedirect('/login');
    }

    public function testConUnaPeticionJsonSinSesionDevuelve401()
    {
        $this->getJson('/clientes')->assertStatus(401);
    }

    public function testLoginCorrectoGuardaLaSesionYVaAClientes()
    {
        $this->seed(\Database\Seeders\UsuariosSeeder::class);

        $respuesta = $this->post('/login', ['usuario' => 'admin', 'clave' => 'admin123']);

        $respuesta->assertRedirect('/clientes');
        $respuesta->assertSessionHas('logueado', true);
        $respuesta->assertSessionHas('usuario', 'admin');
        $respuesta->assertSessionHas('seguridad', 1);
    }

    public function testElOperadorEntraConSeguridadCero()
    {
        $this->seed(\Database\Seeders\UsuariosSeeder::class);

        $this->post('/login', ['usuario' => 'operador', 'clave' => 'operador123'])
            ->assertRedirect('/clientes')
            ->assertSessionHas('seguridad', 0);
    }

    public function testLoginIncorrectoVuelveAlLoginConAviso()
    {
        $this->seed(\Database\Seeders\UsuariosSeeder::class);

        $respuesta = $this->post('/login', ['usuario' => 'admin', 'clave' => 'mala']);

        $respuesta->assertRedirect('/login');
        $respuesta->assertSessionHas('warning');
        $respuesta->assertSessionMissing('logueado');
    }

    public function testLoginConUsuarioInexistenteFalla()
    {
        $this->seed(\Database\Seeders\UsuariosSeeder::class);

        $this->post('/login', ['usuario' => 'nadie', 'clave' => 'admin123'])
            ->assertRedirect('/login')
            ->assertSessionMissing('logueado');
    }

    public function testLoginExigeUsuarioYClave()
    {
        $this->post('/login', [])->assertSessionHasErrors(['usuario', 'clave']);
    }

    public function testUnaClaveSha1AntiguaSeMigraABcryptAlIngresar()
    {
        Usuario::create([
            'nombre'    => 'viejo',
            'clave'     => strtoupper(sha1('secreto')),
            'seguridad' => 0,
        ]);

        $this->post('/login', ['usuario' => 'viejo', 'clave' => 'secreto'])
            ->assertRedirect('/clientes');

        $guardada = Usuario::where('nombre', 'viejo')->first()->clave;
        $this->assertStringStartsWith('$2y$', $guardada);
        $this->assertTrue(password_verify('secreto', $guardada));
    }

    public function testDespuesDeIngresarSePuedeVerLaListaDeClientes()
    {
        $this->seed(\Database\Seeders\UsuariosSeeder::class);
        $this->seed(\Database\Seeders\ConfiguracionesSeeder::class);

        $this->post('/login', ['usuario' => 'admin', 'clave' => 'admin123']);

        $this->get('/clientes')->assertStatus(200);
    }

    public function testLaPantallaDeLoginRedirigeAClientesSiYaHaySesion()
    {
        $this->withSession(['logueado' => true])->get('/login')->assertRedirect('/clientes');
    }

    public function testSalirCierraLaSesion()
    {
        $this->withSession(['logueado' => true, 'usuario' => 'admin'])
            ->post('/salir')
            ->assertRedirect('/login');

        $this->get('/clientes')->assertRedirect('/login');
    }

    public function testElLoginLimitaLosIntentosACincoPorMinuto()
    {
        $this->seed(\Database\Seeders\UsuariosSeeder::class);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['usuario' => 'admin', 'clave' => 'mala'])->assertRedirect('/login');
        }

        $this->post('/login', ['usuario' => 'admin', 'clave' => 'mala'])->assertStatus(429);
    }
}
