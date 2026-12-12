<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cliente;
use App\CuentaCorrienteVenta;
use App\Configuracion;
use DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class CuentaCorrienteVentaController extends Controller
{
    public function index(Request $request)
    {

        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarCuentaVenta=trim($request->get("buscarCuentaVenta"));

        $clientes = DB::table("clientes")
            ->select("ID_Cliente", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $cuentaCorrienteVenta = CuentaCorrienteVenta::select('cuentaCorrienteVenta.FK_ID_Cliente', 'clientes.nombre', DB::raw('sum(aporte) as aporte'), DB::raw('sum(deuda) as deuda'), DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->join('clientes', 'cuentaCorrienteVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where('clientes.nombre', "LIKE", "%".$buscarCuentaVenta."%")
            ->groupBy('cuentaCorrienteVenta.FK_ID_Cliente', 'clientes.nombre')
            ->orderBy('clientes.ID_Cliente', 'desc')
            ->paginate(10);

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;


        return view('cuentaCorrienteVenta.index', ['buscador'=>$buscarCuentaVenta], compact('cuentaCorrienteVenta','clientes', 'valorDolar', 'varVacia'));
    }


    public function create()
    {
        return view('cuentaCorrienteVenta.create');
    }


    public function store(Request $request)
    {

        switch ($request->get('guardarAporte')) {
            case "aporteSimple":

                $request->validate([
                    'crearBuscarCliente'=>'required',
                    'crearFecha'=>'required'
                ]);


                $cuentaCorrienteVenta = new CuentaCorrienteVenta([
                    'FK_ID_Cliente' => $request->get('crearBuscarCliente'),
                    'numFactura' => $request->get('crearNumFactura'),
                    'numBoletaVentaFisica' => $request->get('crearNumBoletaFisica'),
                    'fecha' => $request->get('crearFecha'),
                    'descripcion' => $request->get('crearDescripcion'),
                    'aporte' => $request->get('crearHaber'),
                    'deuda' => $request->get('crearDebe')

                ]);


                try {
                    $cuentaCorrienteVenta->save();
                }catch(\Illuminate\Database\QueryException $ex){
                    return redirect('/cuentaCorrienteVenta')->with('warning', 'No se puede generar este aporte.');
                }

                return redirect('/cuentaCorrienteVenta/'.$request->get('crearBuscarCliente').'/edit/')->with('success', '¡Aporte Creado!');

            break;


            case "aporteMultiple":

                $request->validate([
                    'crearBuscarClienteMultiple'=>'required'
                ]);

                $crearBuscarClienteMultiple = $request->get('crearBuscarClienteMultiple');
                $crearNumFacturaMultiple = $request->get('crearNumFacturaMultiple');
                $crearNumBoletaFisicaMultiple = $request->get('crearNumBoletaFisicaMultiple');
                $crearFechaMultiple = $request->get('crearFechaMultiple');
                $crearDescripcionMultiple = $request->get('crearDescripcionMultiple');
                $crearHaberMultiple = $request->get('crearHaberMultiple');
                $crearDebeMultiple = $request->get('crearDebeMultiple');


                for ($i = 0; $i < count($crearNumFacturaMultiple); $i++){

                    $cuentaCorrienteVenta = new CuentaCorrienteVenta([
                        'FK_ID_Cliente' => $crearBuscarClienteMultiple,
                        'numFactura' => $crearNumFacturaMultiple[$i],
                        'numBoletaVentaFisica' => $crearNumBoletaFisicaMultiple[$i],
                        'fecha' => $crearFechaMultiple[$i],
                        'descripcion' => $crearDescripcionMultiple[$i],
                        'aporte' => $crearHaberMultiple[$i],
                        'deuda' => $crearDebeMultiple[$i]
                    ]);


                    try {
                        $cuentaCorrienteVenta->save();
                    }catch(\Illuminate\Database\QueryException $ex){
                        return redirect('/cuentaCorrienteVenta')->with('warning', 'No se puede generar este aporte.');
                    }
                }

                return redirect('/cuentaCorrienteVenta/'.$request->get('crearBuscarClienteMultiple').'/edit/')->with('success', '¡Aportes Creado!');

            break;
        }
    }


    public function show($id)
    {
        //
    }


    public function edit(Request $request, $id)
    {
        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarCuentaVentaDesglosado=trim($request->get("buscarCuentaVentaDesglosado"));

        $clientes = DB::table("clientes")
            ->select("ID_Cliente", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $cuentaCorrienteVentaDesglosado = CuentaCorrienteVenta::select('ID_CuentaCorrienteVenta', 'FK_ID_Cliente', 'clientes.nombre', 'numProforma', 'numBoletaVenta', 'numBoletaVentaFisica', 'numFactura', 'descripcion', 'aporte', 'deuda', 'fecha')
            ->join('clientes', 'cuentaCorrienteVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where('FK_ID_Cliente', "=", $id)
            ->where(function ($query) use ($buscarCuentaVentaDesglosado) {
                $query->where('cuentaCorrienteVenta.numProforma', "LIKE", "%".$buscarCuentaVentaDesglosado."%")
                    ->orwhere('cuentaCorrienteVenta.numBoletaVenta', "LIKE", "%".$buscarCuentaVentaDesglosado."%")
                    ->orwhere('cuentaCorrienteVenta.numBoletaVentaFisica', "LIKE", "%".$buscarCuentaVentaDesglosado."%")
                    ->orwhere('cuentaCorrienteVenta.numFactura', "LIKE", "%".$buscarCuentaVentaDesglosado."%")
                    ->orwhere('cuentaCorrienteVenta.descripcion', "LIKE", "%".$buscarCuentaVentaDesglosado."%")
                    ->orwhere('cuentaCorrienteVenta.aporte', "LIKE", "%".$buscarCuentaVentaDesglosado."%")
                    ->orwhere('cuentaCorrienteVenta.deuda', "LIKE", "%".$buscarCuentaVentaDesglosado."%")
                    ->orwhere('cuentaCorrienteVenta.fecha', "LIKE", "%".$buscarCuentaVentaDesglosado."%");
            })
            ->orderBy('fecha', 'asc')
            ->orderBy('ID_CuentaCorrienteVenta', 'asc')
            ->paginate(10);

        $statement = DB::statement("SET @csum=0");
        $acumulacionSaldos = CuentaCorrienteVenta::select('ID_CuentaCorrienteVenta', DB::raw('(@csum := @csum - deuda + aporte) as saldo'))
            ->where('FK_ID_Cliente', '=', $id)
            ->orderBy('fecha', 'asc')
            ->orderBy('ID_CuentaCorrienteVenta', 'asc')
            ->get();

        $totalCuentaVenta = CuentaCorrienteVenta::select('ID_Cliente', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'localidad', 'correo', 'descuento', 'observaciones', DB::raw('sum(aporte) as aporte'), DB::raw('sum(deuda) as deuda'), DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->rightjoin('clientes', 'cuentaCorrienteVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where('ID_Cliente', "=", $id)
            ->groupBy('ID_Cliente', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'correo')
            ->first();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;


        return view('cuentaCorrienteVenta.desglosado', ['buscador'=>$buscarCuentaVentaDesglosado], compact('cuentaCorrienteVentaDesglosado','totalCuentaVenta', 'acumulacionSaldos', 'clientes', 'valorDolar', 'varVacia'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'modificarBuscarCliente'=>'required',
            'modificarFecha'=>'required'
        ]);


        $cuentaCorrienteVenta = CuentaCorrienteVenta::find($request->get('modificarID_CuentaCorrienteVenta'));
        $cuentaCorrienteVenta->FK_ID_Cliente = $request->get('modificarBuscarCliente');
        $cuentaCorrienteVenta->numBoletaVentaFisica = $request->get('modificarNumBoletaFisica');
        $cuentaCorrienteVenta->numFactura = $request->get('modificarNumFactura');
        $cuentaCorrienteVenta->fecha = $request->get('modificarFecha');
        $cuentaCorrienteVenta->descripcion = $request->get('modificarDescripcion');
        $cuentaCorrienteVenta->aporte = $request->get('modificarHaber');
        $cuentaCorrienteVenta->deuda = $request->get('modificarDebe');


        try {
            $cuentaCorrienteVenta->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/cuentaCorrienteVenta')->with('warning', 'No se puede modificar este aporte.');
        }


        return redirect('/cuentaCorrienteVenta/'.$request->get('modificarBuscarCliente').'/edit/')->with('success', '¡Aporte Actualizado!');
    }


    public function destroy(Request $request)
    {

        $cuentaCorrienteVenta = CuentaCorrienteVenta::find($request->get('eliminarID_Aporte'));

        $clienteElegido = CuentaCorrienteVenta::select('FK_ID_Cliente')
            ->where('ID_CuentaCorrienteVenta', "=", $request->get('eliminarID_Aporte'))
            ->first();

        try {
            $cuentaCorrienteVenta->delete();
        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/cuentaCorrienteVenta')->with('warning', 'Este aporte no se puede eliminar.');
        }

        $comprobarOtrosAportes = CuentaCorrienteVenta::select('FK_ID_Cliente')
            ->where('FK_ID_Cliente', "=", $clienteElegido->FK_ID_Cliente)
            ->first();

        /*
        if ($comprobarOtrosAportes != null)
        {
            return redirect('/cuentaCorrienteVenta/'.$clienteElegido->FK_ID_Cliente.'/edit/')->with('success', '¡Aporte Eliminado!');
        }

        else
            return redirect('/cuentaCorrienteVenta')->with('success', '¡Aporte Eliminado!');
        }
        */
        return redirect('/cuentaCorrienteVenta/'.$clienteElegido->FK_ID_Cliente.'/edit/')->with('success', '¡Aporte Eliminado!');
    }


    public function exportPDF(Request $request){

        $id = $request->get('elegirCtaPdf');

        //$nombreCliente = DB::table("clientes")->select('nombre')->orderBy('ID_Cliente', 'desc')->first();
        $nombreCliente = DB::table("clientes")->select('nombre')->where('ID_Cliente', '=', $id)->first();
        $nombreCliente = $nombreCliente->nombre;

        $cuentaCorrienteVentaDesglosado = CuentaCorrienteVenta::select('ID_CuentaCorrienteVenta', 'FK_ID_Cliente', 'clientes.nombre', 'numBoletaVenta', 'numBoletaVentaFisica', 'numFactura', 'descripcion', 'aporte', 'deuda', 'fecha')
            ->join('clientes', 'cuentaCorrienteVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where('FK_ID_Cliente', "=", $id)
            ->orderBy('fecha', 'asc')
            ->get();

        $totalCuentaVenta = CuentaCorrienteVenta::select('ID_Cliente', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'correo', DB::raw('sum(aporte) as aporte'), DB::raw('sum(deuda) as deuda'), DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->rightjoin('clientes', 'cuentaCorrienteVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where('ID_Cliente', "=", $id)
            ->groupBy('ID_Cliente', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'correo')
            ->first();

        $pdf = PDF::loadView("cuentaCorrienteVenta.pdfCta", compact("cuentaCorrienteVentaDesglosado", "totalCuentaVenta"));


        return $pdf->download("CTA-".$nombreCliente."-".date("Y-m-d").".pdf");
    }


    public function guardarExtra(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        // Guardar los campos adicionales
        $cliente->descuento = $request->input('descuentoInformativo');
        $cliente->observaciones = $request->input('observaciones');
        $cliente->save();

        return redirect()->back()->with('success', 'Datos guardados correctamente.');
    }

}
