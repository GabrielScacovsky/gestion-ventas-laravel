<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cliente;
use App\CuentaCorrienteVenta;
use App\Configuracion;
use DB;

class ClientesController extends Controller
{
    public function index(Request $request)
    {

        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarCliente=trim($request->get("buscarCliente"));

        if (session('buscarClienteEdit') != ""){

            $buscarCliente = session('buscarClienteEdit');
        }
        $palabras = explode(" ", $buscarCliente);


        /*
            $clientes = Cliente::select('ID_Cliente','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'condicionIVA', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->leftjoin('cuentaCorrienteVenta', 'clientes.ID_Cliente', '=', 'cuentaCorrienteVenta.FK_ID_Cliente')
            ->where('nombre', "LIKE", "%".$buscarCliente."%")
            ->orwhere('cuit_cuil', "LIKE", "%".$buscarCliente."%")
            ->orwhere('telefono', "LIKE", "%".$buscarCliente."%")
            ->orwhere('domicilio', "LIKE", "%".$buscarCliente."%")
            ->orwhere('correo', "LIKE", "%".$buscarCliente."%")
            ->orwhere('condicionIVA', "LIKE", "%".$buscarCliente."%")
            //->orwhere('total', "LIKE", "%".$buscarCliente."%")
            ->groupBy('ID_Cliente','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'condicionIVA')
            ->orderBy('nombre', 'asc')
            ->paginate(10);
        */

        $clientes = Cliente::select('ID_Cliente','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'localidad', 'condicionIVA', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->leftjoin('cuentaCorrienteVenta', 'clientes.ID_Cliente', '=', 'cuentaCorrienteVenta.FK_ID_Cliente')
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('cuit_cuil', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('telefono', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('domicilio', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('localidad', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('correo', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('condicionIVA', "LIKE", "%".$palabra."%");
                }
            })
            ->groupBy('ID_Cliente','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'condicionIVA')
            ->orderBy('nombre', 'asc')
            ->paginate(10);

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        return view('clientes.index', ['buscador'=>$buscarCliente], compact('clientes','valorDolar', 'varVacia'));
    }

    public function create(Request $request)
    {

        $buscarVentas=trim($request->get("buscarVentas"));
        $palabras = explode(" ", $buscarVentas);
        $sumaVenta = 0;
        $sumaVentaElegida = 0;
        $fechaDesde = $request->get('fechaDesde');
        $fechaHasta = $request->get('fechaHasta');

        if ($fechaDesde == null){
            $fechaDesde = date('Y-m-01');
        }

        if ($fechaHasta == null){
            $fechaHasta = date('Y-m-t');
        }


        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        $ventasMes = Cliente::select('ID_Cliente','nombre', DB::raw('sum(aporte) as total'))
            ->join('cuentaCorrienteVenta', 'clientes.ID_Cliente', '=', 'cuentaCorrienteVenta.FK_ID_Cliente')
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('clientes.nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->where('aporte', '>', 0)
            //->where('cuentaCorrienteVenta.fecha', "=>", "2024-01-01")
            //->where('cuentaCorrienteVenta.fecha', "=<", $fechaHasta)
            ->whereBetween('cuentaCorrienteVenta.fecha', [$fechaDesde, $fechaHasta])
            ->groupBy('ID_Cliente','nombre')
            ->orderBy('nombre', 'asc')
            ->paginate(15);


        foreach ($ventasMes as $venta) {
            $sumaVentaElegida = $sumaVentaElegida + $venta->total;
        }



        $yearDesde = explode('-', $fechaDesde);
        $yearHasta = explode('-', $fechaHasta);

        $yearDesde = $yearDesde[0]."-01-"."01";

        //echo $yearDesde."\n";

       // echo $fechaDesde."\n";


        $yearHasta = $yearHasta[0]."-12-"."31";

        //echo $yearHasta."\n";

        //echo $fechaHasta."\n";

        $ventaAnual = CuentaCorrienteVenta::select('FK_ID_Cliente', DB::raw('sum(aporte) as total'))
            ->where('aporte', '>', 0)
            ->whereBetween('cuentaCorrienteVenta.fecha', [$yearDesde, $yearHasta])
            ->groupBy('FK_ID_Cliente')
            ->get();

        foreach ($ventaAnual as $venta) {
            $sumaVenta = $sumaVenta + $venta->total;
        }

        return view('clientes.ventaMensual', ['buscador'=>$buscarVentas], compact('ventasMes','sumaVenta', 'sumaVentaElegida', 'fechaDesde', 'fechaHasta', 'valorDolar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'crearNombre'=>'required',
            'crearTelefono'=>'required'
        ]);


        $cliente = new Cliente([
            'nombre' => $request->get('crearNombre'),
            'cuit_cuil' => $request->get('crearCuit'),
            'telefono' => $request->get('crearTelefono'),
            'domicilio' => $request->get('crearDomicilio'),
            'localidad' => $request->get('crearLocalidad'),
            'correo' => $request->get('crearCorreo'),
            'condicionIVA' => $request->get('crearCondicionIVA')
        ]);

        try {
            $cliente->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/clientes')->with('warning', 'Este cliente ya existe.');
        }

        return redirect('/clientes')->with('success', '¡Cliente Creado!');
    }

    public function edit(Request $request, $cliente = null)
    {

        $buscarSaldo=trim($request->get("buscarSaldo"));
        $palabras = explode(" ", $buscarSaldo);

        $sumaSaldo = 0;

        $saldos = Cliente::select('ID_Cliente','nombre', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->join('cuentaCorrienteVenta', 'clientes.ID_Cliente', '=', 'cuentaCorrienteVenta.FK_ID_Cliente')
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('clientes.nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->groupBy('ID_Cliente','nombre')
            ->orderBy('nombre', 'asc')
            ->havingRaw('sum(-deuda) + sum(aporte) < 0')
            ->paginate(15);

        /*
        $ultimoPago = CuentaCorrienteVenta::select('ID_CuentaCorrienteVenta','FK_ID_Cliente', 'fecha', 'aporte')
            ->where('ID_CuentaCorrienteVenta')
            ->orderBy('ID_CuentaCorrienteVenta', 'desc')
            ->first();
        */

        $ultimoPago = DB::select("SELECT ID_CuentaCorrienteVenta, FK_ID_Cliente, fecha, aporte, descripcion
                                  FROM cuentaCorrienteVenta
                                  WHERE ID_CuentaCorrienteVenta 
                                  IN (SELECT MAX(ID_CuentaCorrienteVenta)
                                      FROM cuentaCorrienteVenta
                                      WHERE aporte > 0
                                      GROUP BY FK_ID_Cliente);");

        $ultimaDeuda = DB::select("SELECT ID_CuentaCorrienteVenta, FK_ID_Cliente, fecha, deuda, descripcion
                                  FROM cuentaCorrienteVenta
                                  WHERE ID_CuentaCorrienteVenta 
                                  IN (SELECT MAX(ID_CuentaCorrienteVenta)
                                      FROM cuentaCorrienteVenta
                                      WHERE deuda > 0
                                      GROUP BY FK_ID_Cliente);");

        $saldoTotal = Cliente::select('ID_Cliente','nombre', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->join('cuentaCorrienteVenta', 'clientes.ID_Cliente', '=', 'cuentaCorrienteVenta.FK_ID_Cliente')
            ->groupBy('ID_Cliente','nombre')
            ->orderBy('nombre', 'asc')
            ->havingRaw('sum(-deuda) + sum(aporte) < 0')
            ->get();

        foreach ($saldoTotal as $valor) {
            $sumaSaldo = $sumaSaldo + $valor->total;
        }


        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        return view('clientes.saldo', ['buscador'=>$buscarSaldo], compact('saldos','sumaSaldo', 'ultimoPago', 'ultimaDeuda', 'valorDolar'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'modificarNombre'=>'required',
            'modificarTelefono'=>'required'
        ]);

        $buscarClienteEdit=trim($request->get("buscarClienteEdit"));

        $cliente = Cliente::find($request->get('modificarID_Cliente'));
        $cliente->cuit_cuil = $request->get('modificarCuit');
        $cliente->nombre = $request->get('modificarNombre');
        $cliente->telefono = $request->get('modificarTelefono');
        $cliente->domicilio = $request->get('modificarDomicilio');
        $cliente->localidad = $request->get('modificarLocalidad');
        $cliente->correo = $request->get('modificarCorreo');
        $cliente->condicionIVA = $request->get('modificarCondicionIVA');


        try {
            $cliente->save();
        }
        catch(\Illuminate\Database\QueryException $ex){
            return redirect('/clientes')->with('warning', 'Ese nombre ya está en uso.');
        }


        return redirect('/clientes')->with('success', '¡Cliente Actualizado!')->with('buscarClienteEdit', $buscarClienteEdit);
    }

    public function destroy(Request $request)
    {
        $cliente = Cliente::find($request->get('eliminarID_Cliente'));

        try {
            $cliente->delete();
        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/clientes')->with('warning', 'Este cliente esta relacionado con boletas existentes.');
        }

        return redirect('/clientes')->with('success', '¡Cliente Eliminado!');
    }
}
