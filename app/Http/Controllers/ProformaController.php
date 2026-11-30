<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cliente;
use App\Proforma;
use App\ProformaItem;
use App\Configuracion;
use App\CuentaCorrienteVenta;
use App\Libraries\pdf;
use DB;

class ProformaController extends Controller
{

    public function index(Request $request)
    {
        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarProforma=trim($request->get("buscarProforma"));
        $palabras = explode(" ", $buscarProforma);


        $proformas = Proforma::select('ID_Proforma', 'numProforma', 'numPresupuestoVenta', 'clientes.nombre', 'proformas.fecha', 'proformas.total')
            ->join('clientes', 'proformas.FK_ID_Cliente', '=', 'clientes.ID_Cliente')
            ->where(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('numProforma', "LIKE", "%".$palabra."%");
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
                    $query->where('proformas.fecha', "LIKE", "%".$palabra."%");
                }
            })
            ->orderBy('numProforma', 'desc')
            ->paginate(10);

        $clientes = DB::table("clientes")
            ->select("ID_Cliente", "nombre", "correo", "domicilio", "telefono", "cuit_cuil")
            ->orderBy('nombre', 'asc')
            ->get();

        $insumos = DB::table("productos")
            ->select("ID_Producto", "nombre", "modelo", "precio1", "precio2", "precio3", "tipoMoneda")
            ->orderBy('nombre', 'asc')
            ->get();

        $datosProformas = Proforma::select('proformas.numProforma', 'proformas.numPresupuestoVenta', 'proformas.FK_ID_Cliente', 'proformas.fecha', 'proformas.operario', 'proformas.porcentajeIVA', 'proformas.adelanto',
            'proformas.descuento', 'proformas.resto', 'proformas.total', 'proformaItems.FK_ID_Producto', 'proformaItems.medidas', 'proformaItems.ancho', 'proformaItems.precio', 'proformaItems.m2', 'proformaItems.precioOriginal', 'proformaItems.tipoLista',
            'proformaItems.tipoIVA', 'proformaItems.descuento as descuentoUnitario', DB::raw('count(*) as materialesCant'))
            ->join('proformaItems', 'proformas.ID_Proforma', '=', 'proformaItems.FK_ID_Proforma')
            ->groupBy('proformas.numProforma', 'proformas.numPresupuestoVenta', 'proformas.FK_ID_Cliente', 'proformas.fecha', 'proformas.operario', 'proformas.porcentajeIVA',
                'proformas.adelanto', 'proformas.descuento', 'proformas.resto', 'proformas.total', 'proformaItems.FK_ID_Producto', 'proformaItems.medidas', 'proformaItems.ancho', 'proformaItems.precio', 'proformaItems.m2', 'proformaItems.precioOriginal', 'proformaItems.tipoLista', 'proformaItems.tipoIVA', 'proformaItems.descuento')
            ->orderBy('proformas.numProforma', 'asc')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;


        return view('proformas.index', ['buscador'=>$buscarProforma], compact('proformas','clientes', 'insumos', 'datosProformas', 'valorDolar', 'varVacia'));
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

        $configuracion = Configuracion::select('ID_Configuracion', 'ultimaProforma')->orderBy('ID_Configuracion', 'desc')->first();
        $configuracion->ultimaProforma = $configuracion->ultimaProforma + 1;
        $ultimoNumProforma = $configuracion->ultimaProforma;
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

        $proformas = new Proforma([
            'FK_ID_Cliente' => $clienteID,
            'numProforma' => $ultimoNumProforma,
            'fecha' => $request->get('crearFecha'),
            'operario' => $request->get('crearOperario'),
            'descuento' => $request->get('crearBCDescuento'),
            'porcentajeIVA' => $request->get('crearIVA'),
            //'numFactura' => $request->get('crearNumFactura'),
            //'adelanto' => $request->get('crearBCAdelanto'),
            //'resto' => $request->get('inputCrearBCResto'),
            'total' => $request->get('inputCrearBCTotal')
        ]);
        $proformas->save();


        $ultimaProforma = DB::table("proformas")->select('ID_Proforma')->orderBy('ID_Proforma', 'desc')->first();
        $ultimaProforma = $ultimaProforma->ID_Proforma;


        for ($i = 0; $i < count($material); $i++) {

            for ($e = 0; $e < $crearCantidad[$i]; $e++) {

                $proformaItem = new ProformaItem([
                    'FK_ID_Producto' => $material[$i],
                    'FK_ID_Proforma' => $ultimaProforma,
                    'medidas' => $crearMedidaLargo[$i]."x".$crearMedidaAlto[$i],
                    'ancho' => $crearMedidaAncho[$i],
                    'm2' => $crearM2[$i],
                    'precioOriginal' => $crearPrecioUnitarioOriginal[$i],
                    'precio' => $crearPrecioUnitario[$i],
                    //'tipoLista' => $crearLista[$i],
                    'tipoIVA' => $crearTipoIVA[$i],
                    'descuento' => $crearDescuentoUnitario[$i]
                ]);

                $proformaItem->save();
            }
        }

        $cuentaCorrienteVenta = new CuentaCorrienteVenta([
            'FK_ID_Cliente' => $clienteID,
            'numProforma' => $ultimoNumProforma,
            'numFactura' => $request->get('crearNumFactura'),
            'fecha' => $request->get('crearFecha'),
            'aporte' => "0",
            'deuda' => $request->get('inputCrearBCTotal')
        ]);

        try {
            $cuentaCorrienteVenta->save();
        }catch(\Illuminate\Database\QueryException $ex){
            return redirect('/proformas')->with('warning', 'No se puede generar este aporte.');
        }


        //return $this->show($ultimoNumProforma);

        if ($request->get('guardarProforma') == "mostrar"){
            return redirect('/proformas')->with('success', '¡Proforma Creada!')->with('valor', $ultimoNumProforma)->with('mostrarProforma', $ultimoNumProforma);
        }

        else{
            return redirect('/proformas')->with('success', '¡Proforma Creada!')->with('valor', $ultimoNumProforma);
        }
    }


    public function show($numProforma)
    {
        $proforma = Proforma::select('proformas.numProforma', 'clientes.nombre AS nombreCliente', 'clientes.domicilio', 'clientes.cuit_cuil', 'clientes.telefono',
            'proformas.fecha', 'proformas.adelanto', 'proformas.descuento', 'proformas.resto', 'proformas.porcentajeIVA', 'proformas.total',
            'productos.nombre AS nombreProducto', 'productos.descripcion', 'productos.modelo', 'proformaItems.medidas', 'proformaItems.ancho', 'proformaItems.m2', 'proformaItems.precioOriginal', 'proformaItems.precio',
            'proformaItems.descuento', 'proformaItems.tipoIVA', 'proformaItems.descuento as descuentoUnitario', DB::raw('count(*) as insumoCant'))
            ->join('proformaItems', 'proformas.ID_Proforma', '=', 'proformaItems.FK_ID_Proforma')
            ->join('clientes', 'clientes.ID_Cliente', '=', 'proformas.FK_ID_Cliente')
            ->join('productos', 'productos.ID_Producto', '=', 'proformaItems.FK_ID_Producto')
            ->where('numProforma', '=', $numProforma)
            ->groupBy('proformas.numProforma', 'clientes.nombre', 'clientes.domicilio', 'clientes.cuit_cuil', 'clientes.telefono', 'proformas.fecha', 'proformas.adelanto',
                'proformas.descuento', 'proformas.resto', 'proformas.porcentajeIVA', 'proformas.total', 'productos.nombre', 'productos.descripcion', 'productos.modelo',
                'proformaItems.medidas', 'proformaItems.ancho', 'proformaItems.m2', 'proformaItems.precioOriginal', 'proformaItems.precio', 'proformaItems.descuento', 'proformaItems.tipoIVA', 'proformaItems.descuento')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        $pdf = new Pdf;
        $pdf->crearProforma($proforma, $valorDolar);

        return view('proformas.show');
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

        $traerNumProforma = $request->get('modificarNumElegido');

        $proformasIDs = Proforma::select('ID_Proforma')
            ->where('numProforma', $traerNumProforma)
            ->get();


        try {

            $proformaItemsEliminar = ProformaItem::whereIn('FK_ID_Proforma', $proformasIDs)->delete();
            $proformaEliminar = Proforma::where('numProforma', $traerNumProforma)->delete();



        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/proformas')->with('warning', 'Esta proforma no se ha podido modificar.');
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


        $proformas = new Proforma([
            'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
            'numProforma' => $traerNumProforma,
            'fecha' => $request->get('modificarFecha'),
            'operario' => $request->get('modificarOperario'),
            'porcentajeIVA' => $request->get('modificarIVA'),
            'descuento' => $request->get('modificarBCDescuento'),
            'total' => $request->get('inputModificarBCTotal')
            //'resto' => $request->get('inputModificarBCResto'),
            //'adelanto' => $request->get('modificarBCAdelanto'),
            //'numFactura' => $request->get('modificarNumFactura'),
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
                    //'tipoLista' => $modificarLista[$i],
                ]);

                $proformaItems->save();
            }
        }


        $cuentaCorrienteVenta = CuentaCorrienteVenta::where('numProforma', $traerNumProforma)->first();

        if (isset($cuentaCorrienteVenta)){

            $cuentaCorrienteVenta->FK_ID_Cliente = $request->get('modificarBuscarCliente');
            $cuentaCorrienteVenta->numFactura = $request->get('modificarNumFactura');
            $cuentaCorrienteVenta->fecha = $request->get('modificarFecha');
            $cuentaCorrienteVenta->deuda = $request->get('inputModificarBCTotal');

            try {
                $cuentaCorrienteVenta->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/proformas')->with('warning', 'No se puede generar este aporte.');
            }
        }

        else{

            $cuentaCorrienteVenta = new CuentaCorrienteVenta([
                'FK_ID_Cliente' => $request->get('modificarBuscarCliente'),
                'numProforma' => $traerNumProforma,
                'numFactura' => $request->get('modificarNumFactura'),
                'fecha' => $request->get('modificarFecha'),
                'aporte' => "0",
                'deuda' => $request->get('inputModificarBCTotal')
            ]);

            try {
                $cuentaCorrienteVenta->save();
            }catch(\Illuminate\Database\QueryException $ex){
                return redirect('/proformas')->with('warning', 'No se puede generar este aporte.');
            }
        }

        if ($request->get('guardarProforma') == "mostrar"){
            return redirect('/proformas')->with('success', '¡Proforma Creada!')->with('valor', $traerNumProforma)->with('mostrarProforma', $traerNumProforma);
        }

        else{
            return redirect('/proformas')->with('success', '¡Proforma Creada!')->with('valor', $traerNumProforma);
        }
    }
    

    public function destroy(Request $request)
    {
        $traerNumProforma = $request->get('eliminarNumProforma');

        $proformasIDs = Proforma::select('ID_Proforma')
            ->where('numProforma', $traerNumProforma)
            ->get();



        try {

            $proformaEliminar = ProformaItem::whereIn('FK_ID_Proforma', $proformasIDs)->delete();
            $aporteEliminar = CuentaCorrienteVenta::where('numProforma', $traerNumProforma)->delete();
            $proformaEliminar = Proforma::where('numProforma', $traerNumProforma)->delete();


        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/proformas')->with('warning', 'Esta proforma no se ha podido eliminar.');
        }

        return redirect('/proformas')->with('success', '¡Proforma Eliminada!');
    }
}
