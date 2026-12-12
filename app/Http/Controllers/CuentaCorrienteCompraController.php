<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Proveedor;
use App\CuentaCorrienteCompra;
use App\Configuracion;
use DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;


class CuentaCorrienteCompraController extends Controller
{
    public function index()
    {
        //
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {

        switch ($request->get('guardarAporte')) {
            case "aporteSimple":

                $request->validate([
                    'crearBuscarProveedor'=>'required',
                    'crearFecha'=>'required'
                ]);

                $cuentaCorrienteCompra = new CuentaCorrienteCompra([
                    'FK_ID_Proveedor' => $request->get('crearBuscarProveedor'),
                    'numFactura' => $request->get('crearNumFactura'),
                    'numBoletaCompraFisica' => $request->get('crearNumBoletaFisica'),
                    'fecha' => $request->get('crearFecha'),
                    'descripcion' => $request->get('crearDescripcion'),
                    'aporte' => $request->get('crearHaber'),
                    'deuda' => $request->get('crearDebe')

                ]);


                try {
                    $cuentaCorrienteCompra->save();
                }catch(\Illuminate\Database\QueryException $ex){
                    return redirect('/cuentaCorrienteCompra')->with('warning', 'No se puede generar este aporte.');
                }

                return redirect('/cuentaCorrienteCompra/'.$request->get('crearBuscarProveedor').'/edit/')->with('success', '¡Aporte Creado!');

            break;

            case "aporteMultiple":

                $request->validate([
                    'crearBuscarProveedorMultiple'=>'required'
                ]);

                $crearBuscarProveedorMultiple = $request->get('crearBuscarProveedorMultiple');
                $crearNumFacturaMultiple = $request->get('crearNumFacturaMultiple');
                $crearNumBoletaFisicaMultiple = $request->get('crearNumBoletaFisicaMultiple');
                $crearFechaMultiple = $request->get('crearFechaMultiple');
                $crearDescripcionMultiple = $request->get('crearDescripcionMultiple');
                $crearHaberMultiple = $request->get('crearHaberMultiple');
                $crearDebeMultiple = $request->get('crearDebeMultiple');


                for ($i = 0; $i < count($crearNumFacturaMultiple); $i++){

                    $cuentaCorrienteCompra = new CuentaCorrienteCompra([
                        'FK_ID_Proveedor' => $crearBuscarProveedorMultiple,
                        'numFactura' => $crearNumFacturaMultiple[$i],
                        'numBoletaCompraFisica' => $crearNumBoletaFisicaMultiple[$i],
                        'fecha' => $crearFechaMultiple[$i],
                        'descripcion' => $crearDescripcionMultiple[$i],
                        'aporte' => $crearHaberMultiple[$i],
                        'deuda' => $crearDebeMultiple[$i]
                    ]);


                    try {
                        $cuentaCorrienteCompra->save();
                    }catch(\Illuminate\Database\QueryException $ex){
                        return redirect('/cuentaCorrienteCompra')->with('warning', 'No se puede generar este aporte.');
                    }
                }

                return redirect('/cuentaCorrienteCompra/'.$request->get('crearBuscarProveedorMultiple').'/edit/')->with('success', '¡Aportes Creado!');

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

        $buscarCuentaCompraDesglosado=trim($request->get("buscarCuentaCompraDesglosado"));

        $proveedores = DB::table("proveedores")
            ->select("ID_Proveedor", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $cuentaCorrienteCompraDesglosado = CuentaCorrienteCompra::select('ID_CuentaCorrienteCompra', 'FK_ID_Proveedor', 'proveedores.nombre', 'numBoletaCompra', 'numBoletaCompraFisica', 'numFactura', 'descripcion', 'aporte', 'deuda', 'fecha')
            ->join('proveedores', 'cuentaCorrienteCompra.FK_ID_Proveedor', '=', 'proveedores.ID_Proveedor')
            ->where('FK_ID_Proveedor', "=", $id)
            ->where(function ($query) use ($buscarCuentaCompraDesglosado) {
                $query->where('cuentaCorrienteCompra.ID_CuentaCorrienteCompra', "LIKE", "%".$buscarCuentaCompraDesglosado."%")
                    ->orwhere('cuentaCorrienteCompra.numBoletaCompra', "LIKE", "%".$buscarCuentaCompraDesglosado."%")
                    ->orwhere('cuentaCorrienteCompra.numFactura', "LIKE", "%".$buscarCuentaCompraDesglosado."%")
                    ->orwhere('cuentaCorrienteCompra.numBoletaCompraFisica', "LIKE", "%".$buscarCuentaCompraDesglosado."%")
                    ->orwhere('cuentaCorrienteCompra.descripcion', "LIKE", "%".$buscarCuentaCompraDesglosado."%")
                    ->orwhere('cuentaCorrienteCompra.aporte', "LIKE", "%".$buscarCuentaCompraDesglosado."%")
                    ->orwhere('cuentaCorrienteCompra.deuda', "LIKE", "%".$buscarCuentaCompraDesglosado."%")
                    ->orwhere('cuentaCorrienteCompra.fecha', "LIKE", "%".$buscarCuentaCompraDesglosado."%");
            })
            ->orderBy('fecha', 'asc')
            ->orderBy('ID_CuentaCorrienteCompra', 'asc')
            ->paginate(10);

        $statement = DB::statement("SET @csum=0");
        $acumulacionSaldos = CuentaCorrienteCompra::select('ID_CuentaCorrienteCompra', DB::raw('(@csum := @csum - deuda + aporte) as saldo'))
            ->where('FK_ID_Proveedor', '=', $id)
            ->orderBy('fecha', 'asc')
            ->orderBy('ID_CuentaCorrienteCompra', 'asc')
            ->get();

        $totalCuentaCompra = CuentaCorrienteCompra::select('ID_Proveedor', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'localidad', 'correo', 'descuento', 'observaciones', DB::raw('sum(aporte) as aporte'), DB::raw('sum(deuda) as deuda'), DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->rightjoin('proveedores', 'cuentaCorrienteCompra.FK_ID_Proveedor', '=', 'proveedores.ID_Proveedor')
            ->where('ID_Proveedor', "=", $id)
            ->groupBy('ID_Proveedor', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'correo')
            ->first();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;


        return view('cuentaCorrienteCompra.desglosado', ['buscador'=>$buscarCuentaCompraDesglosado], compact('cuentaCorrienteCompraDesglosado', 'acumulacionSaldos', 'totalCuentaCompra', 'proveedores', 'valorDolar', 'varVacia'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'modificarBuscarProveedor'=>'required',
            'modificarFecha'=>'required'
        ]);


        $cuentaCorrienteCompra = CuentaCorrienteCompra::find($request->get('modificarID_CuentaCorrienteCompra'));
        $cuentaCorrienteCompra->FK_ID_Proveedor = $request->get('modificarBuscarProveedor');
        $cuentaCorrienteCompra->numBoletaCompraFisica = $request->get('modificarNumBoletaFisica');
        $cuentaCorrienteCompra->numFactura = $request->get('modificarNumFactura');
        $cuentaCorrienteCompra->fecha = $request->get('modificarFecha');
        $cuentaCorrienteCompra->descripcion = $request->get('modificarDescripcion');
        $cuentaCorrienteCompra->aporte = $request->get('modificarHaber');
        $cuentaCorrienteCompra->deuda = $request->get('modificarDebe');


        try {
            $cuentaCorrienteCompra->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/cuentaCorrienteCompra')->with('warning', 'No se puede modificar este aporte.');
        }


        return redirect('/cuentaCorrienteCompra/'.$request->get('modificarBuscarProveedor').'/edit/')->with('success', '¡Aporte Actualizado!');
    }


    public function destroy(Request $request)
    {
        $cuentaCorrienteCompra = CuentaCorrienteCompra::find($request->get('eliminarID_Aporte'));

        $proveedorElegido = CuentaCorrienteCompra::select('FK_ID_Proveedor')
            ->where('ID_CuentaCorrienteCompra', "=", $request->get('eliminarID_Aporte'))
            ->first();

        try {
            $cuentaCorrienteCompra->delete();
        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/cuentaCorrienteCompra')->with('warning', 'Este aporte no se puede eliminar.');
        }

        $comprobarOtrosAportes = CuentaCorrienteCompra::select('FK_ID_Proveedor')
            ->where('FK_ID_Proveedor', "=", $proveedorElegido->FK_ID_Proveedor)
            ->first();


        return redirect('/cuentaCorrienteCompra/'.$proveedorElegido->FK_ID_Proveedor.'/edit/')->with('success', '¡Aporte Eliminado!');
    }


    public function exportPDF(Request $request){

        $id = $request->get('elegirCtaPdf');

        $nombreProveedor = DB::table("proveedores")->select('nombre')->where('ID_Proveedor', '=', $id)->first();
        $nombreProveedor = $nombreProveedor->nombre;

        $cuentaCorrienteCompraDesglosado = CuentaCorrienteCompra::select('ID_CuentaCorrienteCompra', 'FK_ID_Proveedor', 'proveedores.nombre', 'numBoletaCompra', 'numBoletaCompraFisica', 'numFactura', 'descripcion', 'aporte', 'deuda', 'fecha')
            ->join('proveedores', 'cuentaCorrienteCompra.FK_ID_Proveedor', '=', 'proveedores.ID_Proveedor')
            ->where('FK_ID_Proveedor', "=", $id)
            ->orderBy('fecha', 'asc')
            ->get();

        $totalCuentaCompra = CuentaCorrienteCompra::select('ID_Proveedor', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'correo', DB::raw('sum(aporte) as aporte'), DB::raw('sum(deuda) as deuda'), DB::raw('sum(-deuda) + sum(aporte) as total'))
            ->rightjoin('proveedores', 'cuentaCorrienteCompra.FK_ID_Proveedor', '=', 'proveedores.ID_Proveedor')
            ->where('ID_Proveedor', "=", $id)
            ->groupBy('ID_Proveedor', 'nombre', 'telefono', 'cuit_cuil', 'condicionIVA', 'domicilio', 'correo')
            ->first();

        $pdf = PDF::loadView("cuentaCorrienteCompra.pdfCta", compact("cuentaCorrienteCompraDesglosado", "totalCuentaCompra"));


        return $pdf->download("CTA-".$nombreProveedor."-".date("Y-m-d").".pdf");
    }


    public function guardarExtra(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        // Guardar los campos adicionales
        $proveedor->descuento = $request->input('descuentoInformativo');
        $proveedor->observaciones = $request->input('observaciones');
        $proveedor->save();

        return redirect()->back()->with('success', 'Datos guardados correctamente.');
    }
}
