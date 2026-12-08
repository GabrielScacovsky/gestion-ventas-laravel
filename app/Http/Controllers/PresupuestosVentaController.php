<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cliente;
use App\PresupuestosVenta;
use App\Consulta;
use App\Configuracion;
use App\BoletasVenta;
use App\Venta;
use App\Proforma;
use App\ProformaItem;
use App\CuentaCorrienteVenta;
use App\Libraries\pdf;
use DB;

class PresupuestosVentaController extends Controller
{

    public function index(Request $request)
    {
        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarPresupuestoVenta=trim($request->get("buscarPresupuestoVenta"));
        $palabras = explode(" ", $buscarPresupuestoVenta);



        $presupuestosVenta = PresupuestosVenta::select('ID_PresupuestoVenta', 'numPresupuestoVenta', 'clientes.nombre', 'presupuestosVenta.fecha', 'presupuestosVenta.total')
            ->join('clientes', 'presupuestosVenta.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where(function ($query) use ($palabras) {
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
                    $query->where('presupuestosVenta.fecha', "LIKE", "%".$palabra."%");
                }
            })
            ->orderBy('numPresupuestoVenta', 'desc')
            ->paginate(10);

        $clientes = DB::table("clientes")
            ->select("ID_Cliente", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $insumos = DB::table("productos")
            ->select("ID_Producto", "nombre", "modelo", "precio1", "precio2", "precio3", "tipoMoneda")
            ->orderBy('nombre', 'asc')
            ->get();

        $datosPresupuestos = PresupuestosVenta::select('presupuestosVenta.numPresupuestoVenta', 'presupuestosVenta.FK_ID_Cliente', 'presupuestosVenta.fecha', 'presupuestosVenta.operario', 'presupuestosVenta.porcentajeIVA', 'presupuestosVenta.adelanto',
            'presupuestosVenta.descuento', 'presupuestosVenta.resto', 'presupuestosVenta.total', 'consultas.FK_ID_Producto', 'consultas.medidas', 'consultas.ancho', 'consultas.precio', 'consultas.m2', 'consultas.precioOriginal', 'consultas.tipoLista',
            'consultas.tipoIVA', 'consultas.descuento as descuentoUnitario', DB::raw('count(*) as materialesCant'))
            ->join('consultas', 'presupuestosVenta.ID_PresupuestoVenta', '=', 'consultas.FK_ID_PresupuestoVenta')
            ->groupBy('presupuestosVenta.numPresupuestoVenta', 'presupuestosVenta.FK_ID_Cliente', 'presupuestosVenta.fecha', 'presupuestosVenta.operario', 'presupuestosVenta.porcentajeIVA',
                'presupuestosVenta.adelanto', 'presupuestosVenta.descuento', 'presupuestosVenta.resto', 'presupuestosVenta.total', 'consultas.FK_ID_Producto', 'consultas.medidas', 'consultas.ancho', 'consultas.precio', 'consultas.m2', 'consultas.precioOriginal', 'consultas.tipoLista', 'consultas.tipoIVA', 'consultas.descuento')
            ->orderBy('presupuestosVenta.numPresupuestoVenta', 'asc')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;


        return view('presupuestosVenta.index', ['buscador'=>$buscarPresupuestoVenta], compact('presupuestosVenta','clientes', 'insumos', 'datosPresupuestos', 'valorDolar', 'varVacia'));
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

        $configuracion = Configuracion::select('ID_Configuracion', 'ultimoPresupuestoVenta')->orderBy('ID_Configuracion', 'desc')->first();
        $configuracion->ultimoPresupuestoVenta = $configuracion->ultimoPresupuestoVenta + 1;
        $ultimoNumPresupuestoVenta = $configuracion->ultimoPresupuestoVenta;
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

        $presupuestosVenta = new PresupuestosVenta([
            'FK_ID_Cliente' => $clienteID,
            'numPresupuestoVenta' => $ultimoNumPresupuestoVenta,
            'fecha' => $request->get('crearFecha'),
            'operario' => $request->get('crearOperario'),
            'descuento' => $request->get('crearBCDescuento'),
            'porcentajeIVA' => $request->get('crearIVA'),
            //'numFactura' => $request->get('crearNumFactura'),
            //'adelanto' => $request->get('crearBCAdelanto'),
            //'resto' => $request->get('inputCrearBCResto'),
            'total' => $request->get('inputCrearBCTotal')
        ]);
        $presupuestosVenta->save();


        $ultimoPresupuestoVenta = DB::table("presupuestosVenta")->select('ID_PresupuestoVenta')->orderBy('ID_PresupuestoVenta', 'desc')->first();
        $ultimoPresupuestoVenta = $ultimoPresupuestoVenta->ID_PresupuestoVenta;


        for ($i = 0; $i < count($material); $i++) {

            for ($e = 0; $e < $crearCantidad[$i]; $e++) {

                $consulta = new Consulta([
                    'FK_ID_Producto' => $material[$i],
                    'FK_ID_PresupuestoVenta' => $ultimoPresupuestoVenta,
                    'medidas' => $crearMedidaLargo[$i]."x".$crearMedidaAlto[$i],
                    'ancho' => $crearMedidaAncho[$i],
                    'm2' => $crearM2[$i],
                    'precioOriginal' => $crearPrecioUnitarioOriginal[$i],
                    'precio' => $crearPrecioUnitario[$i],
                    //'tipoLista' => $crearLista[$i],
                    'tipoIVA' => $crearTipoIVA[$i],
                    'descuento' => $crearDescuentoUnitario[$i]
                ]);

                $consulta->save();
            }
        }

        /*
        $cuentaCorrienteVenta = new CuentaCorrienteVenta([
            'FK_ID_Cliente' => $clienteID,
            'numPresupuestoVenta' => $ultimoNumPresupuestoVenta,
            'numFactura' => $request->get('crearNumFactura'),
            'fecha' => $request->get('crearFecha'),
            'aporte' => "0",
            'deuda' => $request->get('inputCrearBCTotal')
        ]);

        try {
            $cuentaCorrienteVenta->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/presupuestosVenta')->with('warning', 'No se puede generar este aporte.');
        }
        */


        if ($request->get('guardarPresupuestoVenta') == "mostrar"){
            return redirect('/presupuestosVenta')->with('success', '¡Presupuesto Creado!')->with('valor', $ultimoNumPresupuestoVenta)->with('mostrarPresupuestoVenta', $ultimoNumPresupuestoVenta);
        }

        else{
            return redirect('/presupuestosVenta')->with('success', '¡Presupuesto Creado!')->with('valor', $ultimoNumPresupuestoVenta);
        }
    }


    public function show($numPresupuestoVenta)
    {
        $presupuestoVenta = PresupuestosVenta::select('presupuestosVenta.numPresupuestoVenta', 'clientes.nombre AS nombreCliente', 'clientes.domicilio', 'clientes.cuit_cuil', 'clientes.telefono',
            'presupuestosVenta.fecha', 'presupuestosVenta.adelanto', 'presupuestosVenta.descuento', 'presupuestosVenta.resto', 'presupuestosVenta.porcentajeIVA', 'presupuestosVenta.total',
            'productos.nombre AS nombreProducto', 'productos.descripcion', 'productos.modelo', 'consultas.medidas', 'consultas.ancho', 'consultas.m2', 'consultas.precioOriginal', 'consultas.precio',
            'consultas.descuento', 'consultas.tipoIVA', 'consultas.descuento as descuentoUnitario', DB::raw('count(*) as insumoCant'))
            ->join('consultas', 'presupuestosVenta.ID_PresupuestoVenta', '=', 'consultas.FK_ID_PresupuestoVenta')
            ->join('clientes', 'clientes.ID_Cliente', '=', 'presupuestosVenta.FK_ID_Cliente')
            ->join('productos', 'productos.ID_Producto', '=', 'consultas.FK_ID_Producto')
            ->where('numPresupuestoVenta', '=', $numPresupuestoVenta)
            ->groupBy('presupuestosVenta.numPresupuestoVenta', 'clientes.nombre', 'clientes.domicilio', 'clientes.cuit_cuil', 'clientes.telefono', 'presupuestosVenta.fecha', 'presupuestosVenta.adelanto',
                'presupuestosVenta.descuento', 'presupuestosVenta.resto', 'presupuestosVenta.porcentajeIVA', 'presupuestosVenta.total', 'productos.nombre', 'productos.descripcion', 'productos.modelo',
                'consultas.medidas', 'consultas.ancho', 'consultas.m2', 'consultas.precioOriginal', 'consultas.precio', 'consultas.descuento', 'consultas.tipoIVA', 'consultas.descuento')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        $pdf = new Pdf;
        $pdf->crearPresupuestoVenta($presupuestoVenta, $valorDolar);

        return view('presupuestosVenta.show');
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


        if ($request->get('guardarPresupuestoVenta') == "guardar" || $request->get('guardarPresupuestoVenta') == "mostrar"){

            $traerNumPresupuesto = $request->get('modificarNumElegido');

            $presupuestosIDs = PresupuestosVenta::select('ID_PresupuestoVenta')
                ->where('numPresupuestoVenta', $traerNumPresupuesto)
                ->get();

            try {

                $consultaEliminar = Consulta::whereIn('FK_ID_PresupuestoVenta', $presupuestosIDs)->delete();
                $PresupuestoEliminar = PresupuestosVenta::where('numPresupuestoVenta', $traerNumPresupuesto)->delete();



            } catch(\Illuminate\Database\QueryException $ex){
                return redirect('/presupuestosVenta')->with('warning', 'Este presupuesto no se ha podido modificar.');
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


            $presupuestosVenta = new PresupuestosVenta([
                'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
                'numPresupuestoVenta' => $traerNumPresupuesto,
                'fecha' => $request->get('modificarFecha'),
                'operario' => $request->get('modificarOperario'),
                'porcentajeIVA' => $request->get('modificarIVA'),
                'descuento' => $request->get('modificarBCDescuento'),
                'total' => $request->get('inputModificarBCTotal')
                //'resto' => $request->get('inputModificarBCResto'),
                //'adelanto' => $request->get('modificarBCAdelanto'),
                //'numFactura' => $request->get('modificarNumFactura'),
            ]);
            $presupuestosVenta->save();


            $ultimoPresupuestoVenta = DB::table("presupuestosVenta")->select('ID_PresupuestoVenta')->orderBy('ID_PresupuestoVenta', 'desc')->first();
            $ultimoPresupuestoVenta = $ultimoPresupuestoVenta->ID_PresupuestoVenta;


            for ($i = 0; $i < count($material); $i++) {

                for ($e = 0; $e < $modificarCantidad[$i]; $e++) {

                    $consulta = new Consulta([
                        'FK_ID_Producto' => $material[$i],
                        'FK_ID_PresupuestoVenta' => $ultimoPresupuestoVenta,
                        'medidas' => $modificarMedidaLargo[$i]."x".$modificarMedidaAlto[$i],
                        'ancho' => $modificarMedidaAncho[$i],
                        'm2' => $modificarM2[$i],
                        'precioOriginal' => $modificarPrecioUnitarioOriginal[$i],
                        'precio' => $modificarPrecioUnitario[$i],
                        'tipoIVA' => $modificarTipoIVA[$i],
                        'descuento' => $modificarDescuentoUnitario[$i]
                        //'tipoLista' => $modificarLista[$i],
                    ]);

                    $consulta->save();
                }
            }

            //return redirect('/presupuestosVenta')->with('success', '¡Presupuesto Modificado!')->with('valor', $traerNumPresupuesto);

            if ($request->get('guardarPresupuestoVenta') == "mostrar"){
                return redirect('/presupuestosVenta')->with('success', '¡Presupuesto Modificado!')->with('valor', $traerNumPresupuesto)->with('mostrarPresupuestoVenta', $traerNumPresupuesto);
            }

            else{
                return redirect('/presupuestosVenta')->with('success', '¡Presupuesto Modificado!')->with('valor', $traerNumPresupuesto);
            }
        }


        if ($request->get('guardarPresupuestoVenta') == "crearBoleta"){


            $traerNumPresupuesto = $request->get('modificarNumElegido');

            $configuracion = Configuracion::select('ID_Configuracion', 'ultimaBoletaVenta')->orderBy('ID_Configuracion', 'desc')->first();
            $configuracion->ultimaBoletaVenta = $configuracion->ultimaBoletaVenta + 1;
            $ultimoNumBoletaVenta = $configuracion->ultimaBoletaVenta;
            $configuracion->save();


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


            $boletasVenta = new boletasVenta([
                'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
                'numBoletaVenta' => $ultimoNumBoletaVenta,
                'numPresupuestoVenta' => $traerNumPresupuesto,
                'fecha' => $request->get('modificarFecha'),
                'operario' => $request->get('modificarOperario'),
                'porcentajeIVA' => $request->get('modificarIVA'),
                'descuento' => $request->get('modificarBCDescuento'),
                'total' => $request->get('inputModificarBCTotal')
            ]);
            $boletasVenta->save();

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
                    ]);

                    $venta->save();
                }
            }

            $cuentaCorrienteVenta = new CuentaCorrienteVenta([
                'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
                'numBoletaVenta' => $ultimoNumBoletaVenta,
                'fecha' => $request->get('modificarFecha'),
                'aporte' => "0",
                'deuda' => $request->get('inputModificarBCTotal')
            ]);

            try {
                $cuentaCorrienteVenta->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/presupuestosVenta')->with('warning', 'No se puede generar este aporte.');
            }

            return redirect('/boletasVenta')->with('success', '¡Boleta Creada!')->with('valor', $ultimoNumBoletaVenta);
        }


        if ($request->get('guardarPresupuestoVenta') == "crearProforma"){


            $traerNumPresupuesto = $request->get('modificarNumElegido');

            $configuracion = Configuracion::select('ID_Configuracion', 'ultimaProforma')->orderBy('ID_Configuracion', 'desc')->first();
            $configuracion->ultimaProforma = $configuracion->ultimaProforma + 1;
            $ultimoNumProforma = $configuracion->ultimaProforma;
            $configuracion->save();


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


            $proformas = new Proforma([
                'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
                'numProforma' => $ultimoNumProforma,
                'numPresupuestoVenta' => $traerNumPresupuesto,
                'fecha' => $request->get('modificarFecha'),
                'operario' => $request->get('modificarOperario'),
                'porcentajeIVA' => $request->get('modificarIVA'),
                'descuento' => $request->get('modificarBCDescuento'),
                'total' => $request->get('inputModificarBCTotal')
            ]);
            $proformas->save();

            $ultimaProforma = DB::table("proformas")->select('ID_Proforma')->orderBy('ID_Proforma', 'desc')->first();
            $ultimaProforma = $ultimaProforma->ID_Proforma;

            for ($i = 0; $i < count($material); $i++) {

                for ($e = 0; $e < $modificarCantidad[$i]; $e++) {

                    $proformaItems = new ProformaItem([
                        'FK_ID_Producto' => $material[$i],
                        'FK_ID_Proforma' => $ultimaProforma,
                        'medidas' => $modificarMedidaLargo[$i]."x".$modificarMedidaAlto[$i],
                        'ancho' => $modificarMedidaAncho[$i],
                        'm2' => $modificarM2[$i],
                        'precioOriginal' => $modificarPrecioUnitarioOriginal[$i],
                        'precio' => $modificarPrecioUnitario[$i],
                        'tipoIVA' => $modificarTipoIVA[$i],
                        'descuento' => $modificarDescuentoUnitario[$i]
                    ]);

                    $proformaItems->save();
                }
            }

            $cuentaCorrienteVenta = new CuentaCorrienteVenta([
                'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
                'numProforma' => $ultimoNumProforma,
                'fecha' => $request->get('modificarFecha'),
                'aporte' => "0",
                'deuda' => $request->get('inputModificarBCTotal')
            ]);

            try {
                $cuentaCorrienteVenta->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/presupuestosVenta')->with('warning', 'No se puede generar este aporte.');
            }

            return redirect('/proformas')->with('success', '¡Proforma Creada!')->with('valor', $ultimoNumProforma);
        }
    }


    public function destroy(Request $request)
    {
        $traerNumPresupuesto = $request->get('eliminarNumPresupuesto');

        $presupuestosIDs = PresupuestosVenta::select('ID_PresupuestoVenta')
            ->where('numPresupuestoVenta', $traerNumPresupuesto)
            ->get();

        try {

            $ventaEliminar = Consulta::whereIn('FK_ID_PresupuestoVenta', $presupuestosIDs)->delete();
            //$aporteEliminar = CuentaCorrienteVenta::where('numPresupuestoVenta', $traerNumPresupuesto)->delete();
            $presupuestoEliminar = PresupuestosVenta::where('numPresupuestoVenta', $traerNumPresupuesto)->delete();


        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/presupuestosVenta')->with('warning', 'Este presupuesto no se ha podido eliminar.');
        }

        return redirect('/presupuestosVenta')->with('success', '¡Presupuesto Eliminado!');
    }
}
