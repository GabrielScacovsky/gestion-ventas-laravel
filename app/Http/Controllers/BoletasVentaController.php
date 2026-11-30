<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cliente;
use App\BoletasVenta;
use App\Venta;
use App\Configuracion;
use App\CuentaCorrienteVenta;
use App\Libraries\pdf;
use DB;

class BoletasVentaController extends Controller
{

    public function index(Request $request)
    {
        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarBoletaVenta=trim($request->get("buscarBoletaVenta"));
        $palabras = explode(" ", $buscarBoletaVenta);

        /*
        $boletasVenta = BoletasVenta::select('ID_BoletaVenta', 'numBoletaVenta', 'clientes.nombre', 'boletasVenta.fecha', 'boletasVenta.total')
            ->join('clientes', 'boletasVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where('numBoletaVenta', "LIKE", "%".$buscarBoletaVenta."%")
            ->orwhere('clientes.nombre', "LIKE", "%".$buscarBoletaVenta."%")
            ->orwhere('boletasVenta.fecha', "LIKE", "%".$buscarBoletaVenta."%")
            ->orderBy('numBoletaVenta', 'desc')
            ->paginate(10);
        */

        $boletasVenta = BoletasVenta::select('ID_BoletaVenta', 'numBoletaVenta', 'numPresupuestoVenta', 'clientes.nombre', 'boletasVenta.fecha', 'boletasVenta.total')
            ->join('clientes', 'boletasVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('numBoletaVenta', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('numPresupuestoVenta', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('clientes.nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('boletasVenta.fecha', "LIKE", "%".$palabra."%");
                }
            })
            ->orderBy('numBoletaVenta', 'desc')
            ->paginate(10);

        $clientes = DB::table("clientes")
            ->select("ID_Cliente", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $insumos = DB::table("productos")
            ->select("ID_Producto", "nombre", "modelo", "precio1", "precio2", "precio3", "tipoMoneda")
            ->orderBy('nombre', 'asc')
            ->get();

        $datosBoletas = BoletasVenta::select('boletasVenta.numBoletaVenta', 'boletasVenta.numPresupuestoVenta', 'boletasVenta.FK_ID_Cliente', 'boletasVenta.fecha', 'boletasVenta.operario', 'boletasVenta.porcentajeIVA', 'boletasVenta.adelanto',
            'boletasVenta.descuento', 'boletasVenta.resto', 'boletasVenta.total', 'ventas.FK_ID_Producto', 'ventas.medidas', 'ventas.ancho', 'ventas.precio', 'ventas.m2', 'ventas.precioOriginal', 'ventas.tipoLista',
            'ventas.tipoIVA', 'ventas.descuento as descuentoUnitario', DB::raw('count(*) as materialesCant'))
            ->join('ventas', 'boletasVenta.ID_BoletaVenta', '=', 'ventas.FK_ID_BoletaVenta')
            ->groupBy('boletasVenta.numBoletaVenta', 'boletasVenta.numPresupuestoVenta', 'boletasVenta.FK_ID_Cliente', 'boletasVenta.fecha', 'boletasVenta.operario', 'boletasVenta.porcentajeIVA',
                'boletasVenta.adelanto', 'boletasVenta.descuento', 'boletasVenta.resto', 'boletasVenta.total', 'ventas.FK_ID_Producto', 'ventas.medidas', 'ventas.ancho', 'ventas.precio', 'ventas.m2', 'ventas.precioOriginal', 'ventas.tipoLista', 'ventas.tipoIVA', 'ventas.descuento')
            ->orderBy('boletasVenta.numBoletaVenta', 'asc')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;


        return view('boletasVenta.index', ['buscador'=>$buscarBoletaVenta], compact('boletasVenta','clientes', 'insumos', 'datosBoletas', 'valorDolar', 'varVacia'));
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


        $checkboxCrearCliente = $request->get('clienteNuevo');
        $clienteID = $request->get('crearBuscarCliente');


        if ($checkboxCrearCliente == 1){

            $cliente = new Cliente([
                'nombre' => $request->get('crearClienteNombre'),
                'cuit_cuil' => $request->get('crearClienteCuit'),
                'telefono' => $request->get('crearClienteTelefono'),
                'domicilio' => $request->get('crearClienteDomicilio'),
                'correo' => $request->get('crearClienteCorreo')
            ]);

            try {
                $cliente->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/clientes')->with('warning', 'Este cliente ya existe.');
            }

            $ultimoCliente = DB::table("clientes")->select('ID_Cliente')->orderBy('ID_Cliente', 'desc')->first();
            $clienteID = $ultimoCliente->ID_Cliente;
        }

        else{
            $cliente = Cliente::find($request->get('crearBuscarCliente'));
            $cliente->nombre = $request->get('crearNombre');
            $cliente->telefono = $request->get('crearTelefono');
            $cliente->domicilio = $request->get('crearDomicilio');

            try {
                $cliente->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/clientes')->with('warning', 'Ese nombre ya está en uso.');
            }
        }

        $configuracion = Configuracion::select('ID_Configuracion', 'ultimaBoletaVenta')->orderBy('ID_Configuracion', 'desc')->first();
        $configuracion->ultimaBoletaVenta = $configuracion->ultimaBoletaVenta + 1;
        $ultimoNumBoletaVenta = $configuracion->ultimaBoletaVenta;
        $configuracion->save();


        $material = $request->get('selectCrearInsumo');
        $crearMedidaLargo = $request->get('crearMedidaLargo');
        $crearMedidaAlto = $request->get('crearMedidaAlto');
        $crearMedidaAncho = $request->get('crearMedidaAncho');
        $crearM2 = $request->get('crearM2');
        $crearCantidad = $request->get('crearCantidad');
        //$crearLista = $request->get('selectCrearLista');
        $crearPrecioUnitarioOriginal = $request->get('crearPrecioM2');
        $crearPrecioUnitario = $request->get('crearPrecioUnitario');
        $crearTipoIVA = $request->get('selectCrearCampoIVA');
        $crearDescuentoUnitario = $request->get('selectCrearCampoDescuentoUnitario');

        $boletasVenta = new BoletasVenta([
            'FK_ID_Cliente' => $clienteID,
            'numBoletaVenta' => $ultimoNumBoletaVenta,
            'fecha' => $request->get('crearFecha'),
            'operario' => $request->get('crearOperario'),
            'descuento' => $request->get('crearBCDescuento'),
            'porcentajeIVA' => $request->get('crearIVA'),
            //'numPresupuestoVenta' => 0,
            //'numFactura' => $request->get('crearNumFactura'),
            //'adelanto' => $request->get('crearBCAdelanto'),
            //'resto' => $request->get('inputCrearBCResto'),
            'total' => $request->get('inputCrearBCTotal')
        ]);
        $boletasVenta->save();


        $ultimaBoletaVenta = DB::table("boletasVenta")->select('ID_BoletaVenta')->orderBy('ID_BoletaVenta', 'desc')->first();
        $ultimaBoletaVenta = $ultimaBoletaVenta->ID_BoletaVenta;


        for ($i = 0; $i < count($material); $i++) {

            for ($e = 0; $e < $crearCantidad[$i]; $e++) {

                $venta = new Venta([
                    'FK_ID_Producto' => $material[$i],
                    'FK_ID_BoletaVenta' => $ultimaBoletaVenta,
                    'medidas' => $crearMedidaLargo[$i]."x".$crearMedidaAlto[$i],
                    'ancho' => $crearMedidaAncho[$i],
                    'm2' => $crearM2[$i],
                    'precioOriginal' => $crearPrecioUnitarioOriginal[$i],
                    'precio' => $crearPrecioUnitario[$i],
                    //'tipoLista' => $crearLista[$i],
                    'tipoIVA' => $crearTipoIVA[$i],
                    'descuento' => $crearDescuentoUnitario[$i]
                ]);

                $venta->save();
            }
        }






        $cuentaCorrienteVenta = new CuentaCorrienteVenta([
            'FK_ID_Cliente' => $clienteID,
            'numBoletaVenta' => $ultimoNumBoletaVenta,
            'numFactura' => $request->get('crearNumFactura'),
            'fecha' => $request->get('crearFecha'),
            'aporte' => "0",
            'deuda' => $request->get('inputCrearBCTotal')
        ]);

        try {
            $cuentaCorrienteVenta->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/boletasVenta')->with('warning', 'No se puede generar este aporte.');
        }


        //return $this->show($ultimoNumBoletaVenta);

        if ($request->get('guardarBoletaVenta') == "mostrar"){
            return redirect('/boletasVenta')->with('success', '¡Boleta Creada!')->with('valor', $ultimoNumBoletaVenta)->with('mostrarBoleta', $ultimoNumBoletaVenta);
        }

        else{
            return redirect('/boletasVenta')->with('success', '¡Boleta Creada!')->with('valor', $ultimoNumBoletaVenta);
        }
    }


    public function show($numBoletaVenta)
    {
        $boletaVenta = BoletasVenta::select('boletasVenta.numBoletaVenta', 'clientes.nombre AS nombreCliente', 'clientes.domicilio', 'clientes.cuit_cuil', 'clientes.telefono',
            'boletasVenta.fecha', 'boletasVenta.adelanto', 'boletasVenta.descuento', 'boletasVenta.resto', 'boletasVenta.porcentajeIVA', 'boletasVenta.total',
            'productos.nombre AS nombreProducto', 'productos.descripcion', 'productos.modelo', 'ventas.medidas', 'ventas.ancho', 'ventas.m2', 'ventas.precioOriginal', 'ventas.precio',
            'ventas.descuento', 'ventas.tipoIVA', 'ventas.descuento as descuentoUnitario', DB::raw('count(*) as insumoCant'))
            ->join('ventas', 'boletasVenta.ID_BoletaVenta', '=', 'ventas.FK_ID_BoletaVenta')
            ->join('clientes', 'clientes.ID_Cliente', '=', 'boletasVenta.FK_ID_Cliente')
            ->join('productos', 'productos.ID_Producto', '=', 'ventas.FK_ID_Producto')
            ->where('numBoletaVenta', '=', $numBoletaVenta)
            ->groupBy('boletasVenta.numBoletaVenta', 'clientes.nombre', 'clientes.domicilio', 'clientes.cuit_cuil', 'clientes.telefono', 'boletasVenta.fecha', 'boletasVenta.adelanto',
                'boletasVenta.descuento', 'boletasVenta.resto', 'boletasVenta.porcentajeIVA', 'boletasVenta.total', 'productos.nombre', 'productos.descripcion', 'productos.modelo',
                'ventas.medidas', 'ventas.ancho', 'ventas.m2', 'ventas.precioOriginal', 'ventas.precio', 'ventas.descuento', 'ventas.tipoIVA', 'ventas.descuento')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        $pdf = new Pdf;
        $pdf->crearBoletaVenta($boletaVenta, $valorDolar);

        return view('boletasVenta.show');
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'modificarFecha' => 'required',
            'modificarBuscarCliente' => 'required'
        ]);

        $cliente = Cliente::find($request->get('modificarBuscarCliente'));
        $cliente->nombre = $request->get('modificarNombre');
        $cliente->telefono = $request->get('modificarTelefono');
        $cliente->domicilio = $request->get('modificarDomicilio');

        try {
            $cliente->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/clientes')->with('warning', 'Ese nombre ya está en uso.');
        }

        $traerNumBoleta = $request->get('modificarNumElegido');

        $boletasIDs = BoletasVenta::select('ID_BoletaVenta')
            ->where('numBoletaVenta', $traerNumBoleta)
            ->get();


        try {

            $ventaEliminar = Venta::whereIn('FK_ID_BoletaVenta', $boletasIDs)->delete();
            $boletaEliminar = BoletasVenta::where('numBoletaVenta', $traerNumBoleta)->delete();



        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/boletasVenta')->with('warning', 'Esta boleta no se ha podido modificar.');
        }


        $material = $request->get('selectModificarInsumo');
        $modificarMedidaLargo = $request->get('modificarMedidaLargo');
        $modificarMedidaAlto = $request->get('modificarMedidaAlto');
        $modificarMedidaAncho = $request->get('modificarMedidaAncho');
        $modificarM2 = $request->get('modificarM2');
        $modificarCantidad = $request->get('modificarCantidad');
        $modificarPrecioUnitarioOriginal = $request->get('modificarPrecioM2');
        $modificarPrecioUnitario = $request->get('modificarPrecioUnitario');
        $modificarTipoIVA = $request->get('selectModificarCampoIVA');
        $modificarDescuentoUnitario = $request->get('selectModificarCampoDescuentoUnitario');
        //$modificarLista = $request->get('selectModificarLista');


        $boletassVenta = new boletasVenta([
            'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
            'numBoletaVenta' => $traerNumBoleta,
            'fecha' => $request->get('modificarFecha'),
            'operario' => $request->get('modificarOperario'),
            'porcentajeIVA' => $request->get('modificarIVA'),
            'descuento' => $request->get('modificarBCDescuento'),
            //'numPresupuestoVenta' => 0,
            'total' => $request->get('inputModificarBCTotal')
            //'resto' => $request->get('inputModificarBCResto'),
            //'adelanto' => $request->get('modificarBCAdelanto'),
            //'numFactura' => $request->get('modificarNumFactura'),
        ]);
        $boletassVenta->save();


        $ultimaBoletaVenta = DB::table("boletasVenta")->select('ID_BoletaVenta')->orderBy('ID_BoletaVenta', 'desc')->first();
        $ultimaBoletaVenta = $ultimaBoletaVenta->ID_BoletaVenta;


        for ($i = 0; $i < count($material); $i++) {

            for ($e = 0; $e < $modificarCantidad[$i]; $e++) {

                $venta = new Venta([
                    'FK_ID_Producto' => $material[$i],
                    'FK_ID_BoletaVenta' => $ultimaBoletaVenta,
                    'medidas' => $modificarMedidaLargo[$i]."x".$modificarMedidaAlto[$i],
                    'ancho' => $modificarMedidaAncho[$i],
                    'm2' => $modificarM2[$i],
                    'precioOriginal' => $modificarPrecioUnitarioOriginal[$i],
                    'precio' => $modificarPrecioUnitario[$i],
                    'tipoIVA' => $modificarTipoIVA[$i],
                    'descuento' => $modificarDescuentoUnitario[$i]
                    //'tipoLista' => $modificarLista[$i],
                ]);

                $venta->save();
            }
        }


        $cuentaCorrienteVenta = CuentaCorrienteVenta::where('numBoletaVenta', $traerNumBoleta)->first();

        if (isset($cuentaCorrienteVenta)){

            $cuentaCorrienteVenta->FK_ID_Cliente = $request->get('modificarBuscarCliente');
            $cuentaCorrienteVenta->numFactura = $request->get('modificarNumFactura');
            $cuentaCorrienteVenta->fecha = $request->get('modificarFecha');
            $cuentaCorrienteVenta->deuda = $request->get('inputModificarBCTotal');

            try {
                $cuentaCorrienteVenta->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/boletasVenta')->with('warning', 'No se puede generar este aporte.');
            }
        }

        else{

            $cuentaCorrienteVenta = new CuentaCorrienteVenta([
                'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
                'numBoletaVenta' => $traerNumBoleta,
                'numFactura' => $request->get('modificarNumFactura'),
                'fecha' => $request->get('modificarFecha'),
                'aporte' => "0",
                'deuda' => $request->get('inputModificarBCTotal')
            ]);

            try {
                $cuentaCorrienteVenta->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/boletasVenta')->with('warning', 'No se puede generar este aporte.');
            }
        }

        if ($request->get('guardarBoletaVenta') == "mostrar"){
            return redirect('/boletasVenta')->with('success', '¡Boleta Creada!')->with('valor', $traerNumBoleta)->with('mostrarBoleta', $traerNumBoleta);
        }

        else{
            return redirect('/boletasVenta')->with('success', '¡Boleta Creada!')->with('valor', $traerNumBoleta);
        }
    }


    public function destroy(Request $request)
    {
        $traerNumBoleta = $request->get('eliminarNumBoleta');

        $boletasIDs = BoletasVenta::select('ID_BoletaVenta')
            ->where('numBoletaVenta', $traerNumBoleta)
            ->get();

        try {

            $ventaEliminar = Venta::whereIn('FK_ID_BoletaVenta', $boletasIDs)->delete();
            $aporteEliminar = CuentaCorrienteVenta::where('numBoletaVenta', $traerNumBoleta)->delete();
            $boletaEliminar = BoletasVenta::where('numBoletaVenta', $traerNumBoleta)->delete();


        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/boletasVenta')->with('warning', 'Esta boleta no se ha podido eliminar.');
        }

        return redirect('/boletasVenta')->with('success', '¡Boleta Eliminada!');
    }
}
