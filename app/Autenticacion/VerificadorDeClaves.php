<?php

namespace App\Autenticacion;

use App\Usuario;

/**
 * Verifica la clave de un usuario.
 *
 * Las claves nuevas se guardan con bcrypt. Las cuentas viejas guardaban SHA1 en
 * mayúsculas: se aceptan una sola vez y se pasan a bcrypt en el mismo ingreso,
 * así no hace falta resetear a nadie.
 */
class VerificadorDeClaves
{
    public function verificar(Usuario $usuario, $clave)
    {
        $guardada = (string) $usuario->clave;
        $clave = (string) $clave;

        if ($guardada === '' || $clave === '') {
            return false;
        }

        if ($this->esSha1Antiguo($guardada)) {
            if (!hash_equals(strtoupper($guardada), strtoupper(sha1($clave)))) {
                return false;
            }

            $this->guardarHash($usuario, $clave);

            return true;
        }

        if (!password_verify($clave, $guardada)) {
            return false;
        }

        if (password_needs_rehash($guardada, PASSWORD_BCRYPT)) {
            $this->guardarHash($usuario, $clave);
        }

        return true;
    }

    public function hashear($clave)
    {
        return password_hash($clave, PASSWORD_BCRYPT);
    }

    private function esSha1Antiguo($valor)
    {
        return (bool) preg_match('/^[0-9A-Fa-f]{40}$/', $valor);
    }

    private function guardarHash(Usuario $usuario, $clave)
    {
        $usuario->clave = $this->hashear($clave);
        $usuario->save();
    }
}
