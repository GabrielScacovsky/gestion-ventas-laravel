<?php

namespace App\Http\Controllers;

use App\Autenticacion\VerificadorDeClaves;
use App\Usuario;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        if (session('logueado')) {
            return redirect('/clientes');
        }

        return view('login.index');
    }

    public function store(Request $request, VerificadorDeClaves $verificador)
    {
        $request->validate([
            'usuario' => 'required|string',
            'clave'   => 'required|string',
        ]);

        $usuario = Usuario::where('nombre', $request->input('usuario'))->first();

        if ($usuario && $verificador->verificar($usuario, $request->input('clave'))) {
            // Nuevo id de sesión al ingresar: evita que alguien reutilice una sesión previa.
            $request->session()->regenerate();

            session([
                'logueado'  => true,
                'usuario'   => $usuario->nombre,
                'seguridad' => $usuario->seguridad,
            ]);

            return redirect('/clientes');
        }

        return redirect('/login')->with('warning', true);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerate();

        return redirect('/login');
    }
}
