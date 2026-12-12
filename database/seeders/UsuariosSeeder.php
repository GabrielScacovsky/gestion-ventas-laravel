<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsuariosSeeder extends Seeder
{
    /**
     * Usuarios de demostración.
     *
     * Las claves se guardan con bcrypt (ver App\Autenticacion\VerificadorDeClaves).
     * seguridad = 1: administrador (ve costos). seguridad = 0: operador.
     * Estas claves son solo para la demo, no las uses en un sistema real.
     */
    public function run()
    {
        $usuarios = [
            ['nombre' => 'admin',    'clave' => 'admin123',    'seguridad' => 1],
            ['nombre' => 'operador', 'clave' => 'operador123', 'seguridad' => 0],
        ];

        foreach ($usuarios as $u) {
            \DB::table('usuarios')->insert([
                'nombre'     => $u['nombre'],
                'clave'      => password_hash($u['clave'], PASSWORD_BCRYPT),
                'seguridad'  => $u['seguridad'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
