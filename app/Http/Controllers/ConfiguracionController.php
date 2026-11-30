<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Configuracion;

class ConfiguracionController extends Controller
{

    public function index(Request $request)
    {
        $varVacia = 0;


        return view('layout.menu', compact( 'varVacia'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request)
    {
        $configuracion = Configuracion::find(1);
        $configuracion->valorDolar = $request->get('valorPrecioDolar');


        try {
            $configuracion->save();
        }
        catch(\Illuminate\Database\QueryException $ex){
            return redirect('/clientes+')->with('warning', 'Ese nombre ya está en uso.');
        }


        //return redirect('/clientes')->with('success', '¡Cliente Actualizado!');
        return redirect()->back()->with('success', '¡Precio del dolar actualizado con exito!');
    }


    public function destroy($id)
    {
        //
    }
}
