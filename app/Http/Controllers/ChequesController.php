<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Configuracion;
use App\Cheque;
use DB;

class ChequesController extends Controller
{
    public function index(Request $request)
    {

        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;


        $buscarCheque=trim($request->get("buscarCheque"));


        if (session('buscarChequeEdit') != ""){

            $buscarCheque = session('buscarChequeEdit');
        }
        $palabras = explode(" ", $buscarCheque);


        $cheques = Cheque::select('ID_Cheque', 'clientes.nombre', 'banco', 'numCheque', 'importe', 'identificacionPropia', 'cheques.observaciones', 'fechaEntrada', 'fechaCheque', 'fechaSalida')
            ->join('clientes', 'clientes.ID_Cliente', '=', 'cheques.FK_ID_Cliente')
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('clientes.nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('banco', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('numCheque', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('importe', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('identificacionPropia', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('cheques.observaciones', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('fechaEntrada', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('fechaCheque', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('fechaSalida', "LIKE", "%".$palabra."%");
                }
            })
            ->orderBy('identificacionPropia', 'desc')
            ->paginate(10);

        $clientes = DB::table("clientes")
            ->select("ID_Cliente", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        return view('cheques.index', ['buscador'=>$buscarCheque], compact('cheques','clientes', 'valorDolar', 'varVacia'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $request->validate([
            'crearFechaEntrada'=>'required',
            'crearBuscarCliente'=>'required',
            'crearBanco'=>'required',
            'crearNumCheque'=>'required',
            'crearImporte'=>'required',
            'crearFechaCheque'=>'required'
        ]);


        $cheques = new Cheque([
            'fechaEntrada' => $request->get('crearFechaEntrada'),
            'FK_ID_Cliente' => $request->get('crearBuscarCliente'),
            'banco' => $request->get('crearBanco'),
            'numCheque' => $request->get('crearNumCheque'),
            'importe' => $request->get('crearImporte'),
            'fechaCheque' => $request->get('crearFechaCheque'),
            'fechaSalida' => $request->get('crearFechaSalida'),
            'identificacionPropia' => $request->get('crearIdentificacion'),
            'observaciones' => $request->get('crearObservacion')
        ]);

        $cheques->save();


        /*
        try {
            $cheques->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/cheques')->with('warning', 'Este cheque ya existe.');
        }
        */

        return redirect('/cheques')->with('success', '¡Cheques Creado!');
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

        $request->validate([
            'modificarFechaEntrada'=>'required',
            'modificarBuscarCliente'=>'required',
            'modificarBanco'=>'required',
            'modificarNumCheque'=>'required',
            'modificarImporte'=>'required',
            'modificarFechaCheque'=>'required'
        ]);

        $buscarChequeEdit=trim($request->get("buscarChequeEdit"));

        $cheque = Cheque::find($request->get('modificarID_Cheque'));
        $cheque->fechaEntrada = $request->get('modificarFechaEntrada');
        $cheque->FK_ID_Cliente = $request->get('modificarBuscarCliente');
        $cheque->banco = $request->get('modificarBanco');
        $cheque->numCheque = $request->get('modificarNumCheque');
        $cheque->importe = $request->get('modificarImporte');
        $cheque->fechaCheque = $request->get('modificarFechaCheque');
        $cheque->fechaSalida = $request->get('modificarFechaSalida');
        $cheque->identificacionPropia = $request->get('modificarIdentificacion');
        $cheque->observaciones = $request->get('modificarObservacion');

        try {
            $cheque->save();
        }
        catch(\Illuminate\Database\QueryException $ex){
            return redirect('/cheques')->with('warning', 'Ese nombre ya está en uso.');
        }

        return redirect('/cheques')->with('success', '¡Cheque Actualizado!')->with('buscarChequeEdit', $buscarChequeEdit);
    }


    public function destroy(Request $request)
    {
        $cheque = Cheque::find($request->get('eliminarID_Cheque'));

        try {
            $cheque->delete();
        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/cheques')->with('warning', 'Este cheque no se ha podido eliminar.');
        }

        return redirect('/cheques')->with('success', '¡Cheque Eliminado!');
    }
}
