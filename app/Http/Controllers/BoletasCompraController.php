<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Proveedor;
use App\BoletasCompra;
use App\Compra;
use App\Configuracion;
use App\Libraries\pdf;
use DB;

class BoletasCompraController extends Controller
{

    public function index(Request $request)
    {

        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarBoletaCompra=trim($request->get("buscarBoletaCompra"));

        $boletasCompra = BoletasCompra::select('ID_BoletaCompra', 'numBoletaCompra', 'proveedores.nombre', 'boletasCompra.fecha', 'boletasCompra.total')
            ->join('proveedores', 'boletasCompra.FK_ID_Proveedor', '=', 'proveedores.ID_Proveedor')
            ->where('numBoletaCompra', "LIKE", "%".$buscarBoletaCompra."%")
            ->orwhere('proveedores.nombre', "LIKE", "%".$buscarBoletaCompra."%")
            ->orwhere('boletasCompra.fecha', "LIKE", "%".$buscarBoletaCompra."%")
            ->orderBy('numBoletaCompra', 'desc')
            ->paginate(10);

        $proveedores = DB::table("proveedores")
            ->select("ID_Proveedor", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $insumos = DB::table("productos")
            ->select("ID_Producto", "nombre", "precio1")
            ->orderBy('nombre', 'asc')
            ->get();

        $datosBoletas = BoletasCompra::select('boletasCompra.numBoletaCompra', 'boletasCompra.FK_ID_Proveedor', 'boletasCompra.numFactura', 'boletasCompra.fecha', 'boletasCompra.operario', 'boletasCompra.adelanto',
            'boletasCompra.descuento', 'boletasCompra.resto', 'boletasCompra.total', 'compras.FK_ID_Producto', 'compras.precio', DB::raw('count(*) as insumoCant'))
            ->join('compras', 'boletasCompra.ID_BoletaCompra', '=', 'compras.FK_ID_BoletaCompra')
            ->groupBy('boletasCompra.numBoletaCompra', 'boletasCompra.FK_ID_Proveedor', 'boletasCompra.numFactura', 'boletasCompra.fecha', 'boletasCompra.operario', 'boletasCompra.adelanto', 'boletasCompra.descuento', 'boletasCompra.resto', 'boletasCompra.total', 'compras.FK_ID_Producto', 'compras.precio')
            ->orderBy('boletasCompra.numBoletaCompra', 'asc')
            ->get();


        return view('boletasCompra.index', ['buscador'=>$buscarBoletaCompra], compact('boletasCompra','proveedores', 'insumos', 'datosBoletas', 'varVacia'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $request->validate([
            'crearFecha' => 'required'
        ]);


        $checkboxCrearProveedor = $request->get('proveedorNuevo');
        $proveedorID = $request->get('crearBuscarProveedor');


        if ($checkboxCrearProveedor == 1){

            $proveedor = new Proveedor([
                'nombre' => $request->get('crearProveedorNombre'),
                'cuit_cuil' => $request->get('crearProveedorCuit'),
                'telefono' => $request->get('crearProveedorTelefono'),
                'domicilio' => $request->get('crearProveedorDomicilio'),
                'correo' => $request->get('crearProveedorCorreo')
            ]);

            try {
                $proveedor->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/proveedores')->with('warning', 'Este proveedor ya existe.');
            }

            $ultimoProveedor = DB::table("proveedores")->select('ID_Proveedor')->orderBy('ID_Proveedor', 'desc')->first();
            $proveedorID = $ultimoProveedor->ID_Proveedor;
        }

        else{
            $proveedor = Proveedor::find($request->get('crearBuscarProveedor'));
            $proveedor->nombre = $request->get('crearNombre');
            $proveedor->telefono = $request->get('crearTelefono');
            $proveedor->domicilio = $request->get('crearDomicilio');

            try {
                $proveedor->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/proveedores')->with('warning', 'Ese nombre ya está en uso.');
            }
        }

        $configuracion = Configuracion::select('ID_Configuracion', 'ultimaBoletaCompra')->orderBy('ID_Configuracion', 'desc')->first();
        $configuracion->ultimaBoletaCompra = $configuracion->ultimaBoletaCompra + 1;
        $ultimoNumBoletaCompra = $configuracion->ultimaBoletaCompra;

        $configuracion->save();


        $insumo = $request->get('selectCrearInsumo');
        $crearCantidad = $request->get('crearCantidad');
        $crearPrecioUnitario = $request->get('crearPrecioUnitario');


        $boletasCompra = new BoletasCompra([
            'FK_ID_Proveedor' => $proveedorID,
            'numBoletaCompra' => $ultimoNumBoletaCompra,
            'fecha' => $request->get('crearFecha'),
            'operario' => $request->get('crearOperario'),
            'numFactura' => $request->get('crearNumFactura'),
            'adelanto' => $request->get('crearBCAdelanto'),
            'descuento' => $request->get('crearBCDescuento'),
            'resto' => $request->get('inputCrearBCResto'),
            'total' => $request->get('inputCrearBCTotal')
        ]);
        $boletasCompra->save();


        $ultimoBoletaCompra = DB::table("boletasCompra")->select('ID_BoletaCompra')->orderBy('ID_BoletaCompra', 'desc')->first();
        $ultimoBoletaCompra = $ultimoBoletaCompra->ID_BoletaCompra;


        for ($i = 0; $i < count($insumo); $i++) {

            for ($e = 0; $e < $crearCantidad[$i]; $e++) {

                $compra = new Compra([
                    'FK_ID_Producto' => $insumo[$i],
                    'FK_ID_BoletaCompra' => $ultimoBoletaCompra,
                    'precio' => $crearPrecioUnitario[$i]
                ]);

                $compra->save();
            }
        }

        return redirect('/boletasCompra')->with('success', '¡Boleta Creada!')->with('valor', $ultimoNumBoletaCompra);
    }


    public function show($numBoletaCompra)
    {

        $boletaCompra = BoletasCompra::select('boletasCompra.numBoletaCompra', 'proveedores.nombre AS nombreProveedor', 'proveedores.domicilio', 'proveedores.cuit_cuil', 'proveedores.telefono',
            'boletasCompra.numFactura', 'boletasCompra.fecha', 'boletasCompra.adelanto', 'boletasCompra.descuento', 'boletasCompra.resto', 'boletasCompra.total', 'productos.nombre AS nombreProducto',
            'productos.descripcion', 'compras.precio', DB::raw('count(*) as insumoCant'))
            ->join('compras', 'boletasCompra.ID_BoletaCompra', '=', 'compras.FK_ID_BoletaCompra')
            ->join('proveedores', 'proveedores.ID_Proveedor', '=', 'boletasCompra.FK_ID_Proveedor')
            ->join('productos', 'productos.ID_Producto', '=', 'compras.FK_ID_Producto')
            ->where('numBoletaCompra', "LIKE", "%".$numBoletaCompra."%")
            ->groupBy('boletasCompra.numBoletaCompra', 'proveedores.nombre', 'proveedores.domicilio', 'proveedores.cuit_cuil', 'proveedores.telefono', 'boletasCompra.numFactura', 'boletasCompra.fecha',
                'boletasCompra.adelanto', 'boletasCompra.descuento', 'boletasCompra.resto', 'boletasCompra.total', 'productos.nombre', 'productos.descripcion', 'compras.precio')
            ->get();


        $pdf = new Pdf;
        $pdf->crearBoletaCompra($boletaCompra);

        return view('boletasCompra.show');
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'modificarFecha' => 'required',
            'modificarBuscarProveedor' => 'required'
        ]);

        $proveedor = Proveedor::find($request->get('modificarBuscarProveedor'));
        $proveedor->nombre = $request->get('modificarNombre');
        $proveedor->telefono = $request->get('modificarTelefono');
        $proveedor->domicilio = $request->get('modificarDomicilio');

        try {
            $proveedor->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/proveedores')->with('warning', 'Ese nombre ya está en uso.');
        }

        $traerNumBoleta = $request->get('modificarNumElegido');

        $boletasIDs = BoletasCompra::select('ID_BoletaCompra')
            ->where('numBoletaCompra', $traerNumBoleta)
            ->get();


        try {

            $compraEliminar = Compra::whereIn('FK_ID_BoletaCompra', $boletasIDs)->delete();
            $boletaEliminar = BoletasCompra::where('numBoletaCompra', $traerNumBoleta)->delete();



        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/boletasCompra')->with('warning', 'Esta boleta no se ha podido modificar.');
        }


        $insumo = $request->get('selectModificarInsumo');
        $modificarCantidad = $request->get('modificarCantidad');
        $modificarPrecioUnitario = $request->get('modificarPrecioUnitario');


        $boletasCompra = new BoletasCompra([
            'FK_ID_Proveedor' => $request->get('modificarBuscarProveedor'),
            'numBoletaCompra' => $traerNumBoleta,
            'fecha' => $request->get('modificarFecha'),
            'operario' => $request->get('modificarOperario'),
            'numFactura' => $request->get('modificarNumFactura'),
            'adelanto' => $request->get('modificarBCAdelanto'),
            'descuento' => $request->get('modificarBCDescuento'),
            'resto' => $request->get('inputModificarBCResto'),
            'total' => $request->get('inputModificarBCTotal')
        ]);
        $boletasCompra->save();


        $ultimoBoletaCompra = DB::table("boletasCompra")->select('ID_BoletaCompra')->orderBy('ID_BoletaCompra', 'desc')->first();
        $ultimoBoletaCompra = $ultimoBoletaCompra->ID_BoletaCompra;


        for ($i = 0; $i < count($insumo); $i++) {

            for ($e = 0; $e < $modificarCantidad[$i]; $e++) {

                $compra = new Compra([
                    'FK_ID_Producto' => $insumo[$i],
                    'FK_ID_BoletaCompra' => $ultimoBoletaCompra,
                    'precio' => $modificarPrecioUnitario[$i]
                ]);

                $compra->save();
            }
        }

        return redirect('/boletasCompra')->with('success', '¡Boleta Modificada!')->with('valor', $traerNumBoleta);
    }


    public function destroy(Request $request)
    {
        $traerNumBoleta = $request->get('eliminarNumBoleta');

        $boletasIDs = BoletasCompra::select('ID_BoletaCompra')
            ->where('numBoletaCompra', $traerNumBoleta)
            ->get();

        try {

            $compraEliminar = Compra::whereIn('FK_ID_BoletaCompra', $boletasIDs)->delete();
            $boletaEliminar = BoletasCompra::where('numBoletaCompra', $traerNumBoleta)->delete();


        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/boletasCompra')->with('warning', 'Esta boleta no se ha podido eliminar.');
        }

        return redirect('/boletasCompra')->with('success', '¡Boleta Eliminada!');
    }
}
