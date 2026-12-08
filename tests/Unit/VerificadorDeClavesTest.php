<?php

namespace Tests\Unit;

use App\Autenticacion\VerificadorDeClaves;
use App\Usuario;
use PHPUnit\Framework\TestCase;

/**
 * Prueba la lógica de claves sin base de datos ni framework.
 * Es la parte más fácil de romper al cambiar de versión de PHP (password_hash, hash_equals).
 */
class VerificadorDeClavesTest extends TestCase
{
    private function usuarioConClave($clave)
    {
        // Usuario falso que no toca la base: guardar() solo anota que se guardó.
        $usuario = new class extends Usuario {
            public $guardado = false;

            public function save(array $options = [])
            {
                $this->guardado = true;

                return true;
            }
        };
        $usuario->clave = $clave;

        return $usuario;
    }

    public function testAceptaUnaClaveBcryptCorrecta()
    {
        $verificador = new VerificadorDeClaves;
        $usuario = $this->usuarioConClave($verificador->hashear('secreto'));

        $this->assertTrue($verificador->verificar($usuario, 'secreto'));
        $this->assertFalse($usuario->guardado, 'No debe reescribir una clave bcrypt vigente');
    }

    public function testRechazaUnaClaveBcryptIncorrecta()
    {
        $verificador = new VerificadorDeClaves;
        $usuario = $this->usuarioConClave($verificador->hashear('secreto'));

        $this->assertFalse($verificador->verificar($usuario, 'otra'));
    }

    public function testRechazaClavesVacias()
    {
        $verificador = new VerificadorDeClaves;

        $this->assertFalse($verificador->verificar($this->usuarioConClave(''), 'algo'));
        $this->assertFalse($verificador->verificar($this->usuarioConClave($verificador->hashear('x')), ''));
    }

    public function testAceptaSha1AntiguoEnMayusculasYLoPasaABcrypt()
    {
        $verificador = new VerificadorDeClaves;
        $usuario = $this->usuarioConClave(strtoupper(sha1('secreto')));

        $this->assertTrue($verificador->verificar($usuario, 'secreto'));
        $this->assertTrue($usuario->guardado, 'Debe guardar el hash nuevo');
        $this->assertTrue(password_verify('secreto', $usuario->clave));
        $this->assertStringStartsWith('$2y$', $usuario->clave);
    }

    public function testRechazaSha1AntiguoConClaveIncorrecta()
    {
        $verificador = new VerificadorDeClaves;
        $usuario = $this->usuarioConClave(strtoupper(sha1('secreto')));

        $this->assertFalse($verificador->verificar($usuario, 'incorrecta'));
        $this->assertFalse($usuario->guardado);
    }
}
