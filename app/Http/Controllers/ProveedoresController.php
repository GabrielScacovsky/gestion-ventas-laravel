<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Proveedor;
use App\Configuracion;
use DB;

class ProveedoresController extends Controller
{
    public function index(Request $request)
    {

        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarProveedor=trim($request->get("buscarProveedor"));

        if (session('buscarProveedorEdit') != ""){

            $buscarProveedor = session('buscarProveedorEdit');
        }

        $palabras = explode(" ", $buscarProveedor);

        /*
        $proveedores = Proveedor::select('ID_Proveedor','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'condicionIVA', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->leftjoin('cuentaCorrienteCompra', 'proveedores.ID_Proveedor', '=', 'cuentaCorrienteCompra.FK_ID_Proveedor')
            ->where('nombre', "LIKE", "%".$buscarProveedor."%")
            ->orwhere('cuit_cuil', "LIKE", "%".$buscarProveedor."%")
            ->orwhere('telefono', "LIKE", "%".$buscarProveedor."%")
            ->orwhere('domicilio', "LIKE", "%".$buscarProveedor."%")
            ->orwhere('correo', "LIKE", "%".$buscarProveedor."%")
            ->orwhere('condicionIVA', "LIKE", "%".$buscarProveedor."%")
            ->groupBy('ID_Proveedor','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'condicionIVA')
            ->orderBy('nombre', 'asc')
            ->paginate(10);
        */

        $proveedores = Proveedor::select('ID_Proveedor','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'localidad', 'condicionIVA', 'descuentoReal', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->leftjoin('cuentaCorrienteCompra', 'proveedores.ID_Proveedor', '=', 'cuentaCorrienteCompra.FK_ID_Proveedor')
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
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('descuentoReal', "LIKE", "%".$palabra."%");
                }
            })
            ->groupBy('ID_Proveedor','nombre', 'cuit_cuil', 'telefono', 'domicilio', 'correo', 'condicionIVA', 'descuentoReal')
            ->orderBy('nombre', 'asc')
            ->paginate(10);

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        return view('proveedores.index', ['buscador'=>$buscarProveedor], compact('proveedores','valorDolar', 'varVacia'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'crearNombre'=>'required',
            'crearTelefono'=>'required'
        ]);


        $proveedores = new Proveedor([
            'nombre' => $request->get('crearNombre'),
            'cuit_cuil' => $request->get('crearCuit'),
            'telefono' => $request->get('crearTelefono'),
            'domicilio' => $request->get('crearDomicilio'),
            'localidad' => $request->get('crearLocalidad'),
            'correo' => $request->get('crearCorreo'),
            'condicionIVA' => $request->get('crearCondicionIVA'),
            'descuentoReal' => $request->get('crearDescuentoReal'),
        ]);

        try {
            $proveedores->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/proveedores')->with('warning', 'Este proveedor ya existe.');
        }

        return redirect('/proveedores')->with('success', '¡Proveedor Creado!');
    }

    public function edit(Request $request, $proveedore = null)
    {
        $buscarSaldo=trim($request->get("buscarSaldo"));
        $palabras = explode(" ", $buscarSaldo);

        $sumaSaldo = 0;

        $saldos = Proveedor::select('ID_Proveedor','nombre', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->join('cuentaCorrienteCompra', 'proveedores.ID_Proveedor', '=', 'cuentaCorrienteCompra.FK_ID_Proveedor')
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('proveedores.nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->groupBy('ID_Proveedor','nombre')
            ->orderBy('nombre', 'asc')
            ->havingRaw('sum(-deuda) + sum(aporte) < 0')
            ->paginate(15);

        $ultimoPago = DB::select("SELECT ID_CuentaCorrienteCompra, FK_ID_Proveedor, fecha, aporte, descripcion
                                  FROM cuentaCorrienteCompra
                                  WHERE ID_CuentaCorrienteCompra 
                                  IN (SELECT MAX(ID_CuentaCorrienteCompra)
                                      FROM cuentaCorrienteCompra
                                      WHERE aporte > 0
                                      GROUP BY FK_ID_Proveedor);");

        $ultimaDeuda = DB::select("SELECT ID_CuentaCorrienteCompra, FK_ID_Proveedor, fecha, deuda, descripcion
                                  FROM cuentaCorrienteCompra
                                  WHERE ID_CuentaCorrienteCompra 
                                  IN (SELECT MAX(ID_CuentaCorrienteCompra)
                                      FROM cuentaCorrienteCompra
                                      WHERE deuda > 0
                                      GROUP BY FK_ID_Proveedor);");

        $saldoTotal = Proveedor::select('ID_Proveedor','nombre', DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->join('cuentaCorrienteCompra', 'proveedores.ID_Proveedor', '=', 'cuentaCorrienteCompra.FK_ID_Proveedor')
            ->groupBy('ID_Proveedor','nombre')
            ->orderBy('nombre', 'asc')
            ->havingRaw('sum(-deuda) + sum(aporte) < 0')
            ->get();

        foreach ($saldoTotal as $valor) {
            $sumaSaldo = $sumaSaldo + $valor->total;
        }


        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        return view('proveedores.saldo', ['buscador'=>$buscarSaldo], compact('saldos','sumaSaldo', 'ultimoPago', 'ultimaDeuda', 'valorDolar'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'modificarNombre'=>'required',
            'modificarTelefono'=>'required'
        ]);

        $buscarProveedorEdit=trim($request->get("buscarProveedorEdit"));

        $proveedor = Proveedor::find($request->get('modificarID_Proveedor'));
        $proveedor->cuit_cuil = $request->get('modificarCuit');
        $proveedor->nombre = $request->get('modificarNombre');
        $proveedor->telefono = $request->get('modificarTelefono');
        $proveedor->domicilio = $request->get('modificarDomicilio');
        $proveedor->localidad = $request->get('modificarLocalidad');
        $proveedor->correo = $request->get('modificarCorreo');
        $proveedor->condicionIVA = $request->get('modificarCondicionIVA');
        $proveedor->descuentoReal = $request->get('modificarDescuentoReal');

        try {
            $proveedor->save();
        }
        catch(\Illuminate\Database\QueryException $ex){
            return redirect('/proveedores')->with('warning', 'Ese nombre ya está en uso.');
        }


        return redirect('/proveedores')->with('success', '¡Proveedor Actualizado!')->with('buscarProveedorEdit', $buscarProveedorEdit);
    }

    public function destroy(Request $request)
    {
        $proveedor = Proveedor::find($request->get('eliminarID_Proveedor'));


        try {
            $proveedor->delete();
        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/proveedores')->with('warning', 'Este proveedor esta relacionado con insumos o boletas existentes.');
        }

        return redirect('/proveedores')->with('success', '¡Proveedor Eliminado!');
    }
}
