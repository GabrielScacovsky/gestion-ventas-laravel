<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Producto;
use App\Configuracion;

class InsumosController extends Controller
{

    public function index(Request $request)
    {

        if (session('logueado') == false){

            return redirect('/login');
        }

        $varVacia = 0;

        $buscarInsumo=trim($request->get("buscarInsumo"));

        if (session('buscarInsumoEdit') != ""){

            $buscarInsumo = session('buscarInsumoEdit');
        }

        $palabras = explode(" ", $buscarInsumo);
        //$palabra1 = strstr($buscarInsumo," ", true);
        //$palabra2 = substr(strstr($buscarInsumo," "), 1);


        /*
        $insumos = Producto::select('proveedores.ID_Proveedor','proveedores.nombre as proveedorNombre', 'productos.ID_Producto', 'productos.nombre', 'productos.modelo', 'productos.tipoInsumo', 'productos.subcategoria1', 'productos.subcategoria2', 'productos.costo', 'productos.precio1', 'productos.precio2', 'productos.precio3', 'productos.tipoMoneda', 'productos.descripcion', 'productos.created_at')
            ->join('proveedores', 'proveedores.ID_Proveedor', '=', 'productos.FK_ID_Proveedor')
            ->where('proveedores.nombre', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.nombre', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.modelo', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.tipoInsumo', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.subcategoria1', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.subcategoria2', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.costo', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.precio1', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.precio2', "LIKE", "%".$buscarInsumo."%")
            ->orwhere('productos.precio3', "LIKE", "%".$buscarInsumo."%")
            ->orderBy('nombre', 'asc')
            ->paginate(10);
*/

        $insumos = Producto::select('proveedores.ID_Proveedor','proveedores.nombre as proveedorNombre', 'productos.ID_Producto', 'productos.nombre', 'productos.modelo', 'productos.tipoInsumo', 'productos.subcategoria1', 'productos.subcategoria2', 'productos.costo', 'productos.precio1', 'productos.precio2', 'productos.precio3', 'productos.tipoMoneda', 'productos.descripcion', 'productos.descuento', 'productos.created_at', 'productos.updated_at')
            ->join('proveedores', 'proveedores.ID_Proveedor', '=', 'productos.FK_ID_Proveedor')
            ->where(function ($query) use ($palabras) {
                //$query->where('productos.nombre', "LIKE", "%".$palabra1."%")
                //      ->where('productos.nombre', "LIKE", "%".$palabra2."%");
                foreach ($palabras as $palabra){
                    $query->where('proveedores.nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.nombre', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.modelo', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.tipoInsumo', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.subcategoria1', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.subcategoria2', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.costo', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.precio1', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.precio2', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.precio3', "LIKE", "%".$palabra."%");
                }
            })
            ->orwhere(function ($query) use ($palabras) {
                foreach ($palabras as $palabra){
                    $query->where('productos.updated_at', "LIKE", "%".$palabra."%");
                }
            })
            ->orderBy('nombre', 'asc')
            ->paginate(10);

        $proveedores = DB::table("proveedores")
            ->select("ID_Proveedor", "nombre", "cuit_cuil", "domicilio")
            ->orderBy('nombre', 'asc')
            ->get();

        $elegirModelos = Producto::select('productos.modelo')
            ->groupBy('productos.modelo')
            ->get();

        $elegirTipoInsumos = Producto::select('productos.tipoInsumo')
            ->groupBy('productos.tipoInsumo')
            ->get();

        $elegirSubcategorias1 = Producto::select('productos.subcategoria1')
            ->groupBy('productos.subcategoria1')
            ->get();

        $elegirSubcategorias2 = Producto::select('productos.subcategoria2')
            ->groupBy('productos.subcategoria2')
            ->get();

        /*
        $elegirProveedores = Producto::select('productos.FK_ID_Proveedor', 'proveedores.nombre')
            ->join('proveedores', 'proveedores.ID_Proveedor', '=', 'productos.FK_ID_Proveedor')
            ->groupBy('productos.FK_ID_Proveedor', 'proveedores.nombre')
            ->get();
*/

        $elegirProveedores = DB::table("proveedores")
            ->select('productos.FK_ID_Proveedor', 'proveedores.nombre')
            ->join('productos', 'proveedores.ID_Proveedor', '=', 'productos.FK_ID_Proveedor')
            ->groupBy('productos.FK_ID_Proveedor', 'proveedores.nombre')
            ->get();

        $configuracion = Configuracion::select('ID_Configuracion', 'valorDolar')->orderBy('ID_Configuracion', 'desc')->first();
        $valorDolar = $configuracion->valorDolar;

        /*
                $cantidadMateriales = Presupuesto::select('presupuestos.numPresupuesto', 'presupuestos.ID_Presupuesto', 'consultas.FK_ID_Material', 'consultas.FK_ID_Bacha', 'consultas.FK_ID_Trasforo', 'consultas.servicio', 'consultas.itemPrecio', 'consultas.tipoMoneda', DB::raw('count(*) as bachaCant'))
                    ->join('consultas', 'presupuestos.ID_Presupuesto', '=', 'consultas.FK_ID_Presupuesto')
                    ->groupBy('numPresupuesto', 'ID_Presupuesto', 'FK_ID_Material', 'FK_ID_Bacha', 'consultas.FK_ID_Trasforo', 'consultas.servicio', 'consultas.itemPrecio', 'consultas.tipoMoneda')
                    ->orderBy('presupuestos.ID_Presupuesto', 'asc')
                    ->get();
        */

        return view('insumos.index', ['buscador'=>$buscarInsumo], compact('insumos','proveedores', 'elegirModelos', 'elegirTipoInsumos', 'elegirSubcategorias1', 'elegirSubcategorias2', 'elegirProveedores', 'valorDolar', 'varVacia'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $request->validate([
            'crearNombre'=>'required',
            'crearTipoMoneda'=>'required',
            'crearBuscarProveedor'=>'required'
        ]);

        $tipoInsumo = $request->get('crearTipoInsumo');
        $subcategoria1 = $request->get('crearSubcategoria1');
        $subcategoria2 = $request->get('crearSubcategoria2');


        if(!$request->filled('crearTipoInsumo')) {

            $tipoInsumo = "";
        }

        if(!$request->filled('crearSubcategoria1')) {

            $subcategoria1 = "";
        }

        if(!$request->filled('crearSubcategoria2')) {

            $subcategoria2 = "";
        }


        $insumo = new Producto([
            'FK_ID_Proveedor' => $request->get('crearBuscarProveedor'),
            'nombre' => $request->get('crearNombre'),
            'modelo' => $request->get('crearModelo'),
            'tipoInsumo' => $tipoInsumo,
            'subcategoria1' => $subcategoria1,
            'subcategoria2' => $subcategoria2,
            'costo' => $request->get('crearCosto'),
            'precio1' => $request->get('crearPrecio1'),
            'precio2' => $request->get('crearPrecio2'),
            'precio3' => $request->get('crearPrecio3'),
            'descuento' => $request->get('crearDescuento'),
            'tipoMoneda' => $request->get('crearTipoMoneda'),
            'descripcion' => $request->get('crearDescripcion')
        ]);

        $insumo->save();

        return redirect('/insumos')->with('success', '¡Material Creado!');
    }


    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {
        $request->validate([
            'elegirModelo'=>'required',
            'elegirTipo'=>'required',
            'elegirProveedor'=>'required',
            'elegirSubcategoria1'=>'required',
            'elegirSubcategoria2'=>'required',
            'elegirListaPrecio'=>'required',
            'elegirPorcentaje'=>'required'
        ]);

        $modelo = $request->get('elegirModelo');
        $tipo = $request->get('elegirTipo');
        $proveedor = $request->get('elegirProveedor');
        $subcategoria1 = $request->get('elegirSubcategoria1');
        $subcategoria2 = $request->get('elegirSubcategoria2');
        $porcentaje = $request->get('elegirPorcentaje');
        $listaPrecio = $request->get('elegirListaPrecio');


        /*
        Producto::where('modelo', "LIKE", "%".$modelo."%")
            ->where('tipoInsumo', "LIKE", "%".$tipo."%")
            ->where('FK_ID_Proveedor', "LIKE", "%".$proveedor."%")
            ->where('subcategoria1', "LIKE", "%".$subcategoria1."%")
            ->where('subcategoria2', "LIKE", "%".$subcategoria2."%")
            ->update([
                $listaPrecio => DB::raw(('TRUNCATE('.$listaPrecio.'*'.$porcentaje.'/100').'+'.$listaPrecio.', 0)')
                //'precio1' => 100
            ]);
        */



        Producto::where(function ($query) use ($modelo){
            if ($modelo != "0"){
                $query->where('modelo', $modelo);
            }
        })
            ->where(function ($query) use ($tipo){
                if ($tipo != "0"){
                    $query->where('tipoInsumo', $tipo);
                }
            })
            ->where(function ($query) use ($proveedor){
                if ($proveedor != "0"){
                    $query->where('FK_ID_Proveedor', $proveedor);
                }
            })
            ->where(function ($query) use ($subcategoria1){
                if ($subcategoria1 != "0"){
                    $query->where('subcategoria1', $subcategoria1);
                }
            })
            ->where(function ($query) use ($subcategoria2){
                if ($subcategoria2 != "0"){
                    $query->where('subcategoria2', $subcategoria2);
                }
            })
            ->update([
                $listaPrecio => DB::raw(('ROUND(TRUNCATE('.$listaPrecio.'*'.$porcentaje.'/100').'+'.$listaPrecio.', 2))')
                //'precio1' => 100
            ]);


        return redirect('/insumos')->with('success', '¡Precios Actualizados!');
    }


    public function update(Request $request)
    {
        $request->validate([
            'modificarNombre'=>'required',
            'modificarTipoMoneda'=>'required',
        ]);

        $buscarInsumoEdit=trim($request->get("buscarInsumoEdit"));

        $tipoInsumo = $request->get('modificarTipoInsumo');
        $subcategoria1 = $request->get('modificarSubcategoria1');
        $subcategoria2 = $request->get('modificarSubcategoria2');


        if(!$request->filled('modificarTipoInsumo')) {

            $tipoInsumo = "";
        }

        if(!$request->filled('modificarSubcategoria1')) {

            $subcategoria1 = "";
        }

        if(!$request->filled('modificarSubcategoria2')) {

            $subcategoria2 = "";
        }


        $insumo = Producto::find($request->get('modificarID_Insumo'));
        $insumo->FK_ID_Proveedor = $request->get('modificarBuscarProveedor');
        $insumo->nombre = $request->get('modificarNombre');
        $insumo->modelo = $request->get('modificarModelo');
        $insumo->tipoInsumo = $tipoInsumo;
        $insumo->subcategoria1 = $subcategoria1;
        $insumo->subcategoria2 = $subcategoria2;
        $insumo->costo = $request->get('modificarCosto');
        $insumo->precio1 = $request->get('modificarPrecio1');
        $insumo->precio2 = $request->get('modificarPrecio2');
        $insumo->precio3 = $request->get('modificarPrecio3');
        $insumo->descuento = $request->get('modificarDescuento');
        $insumo->tipoMoneda = $request->get('modificarTipoMoneda');
        $insumo->descripcion = $request->get('modificarDescripcion');


        try {
            $insumo->save();
        }
        catch(\Illuminate\Database\QueryException $ex){
            return redirect('/insumos')->with('warning', 'Ese nombre ya está en uso.');
        }

        return redirect('/insumos')->with('success', '¡Material Actualizado!')->with('buscarInsumoEdit', $buscarInsumoEdit);
    }


    public function destroy(Request $request)
    {
        $insumo = Producto::find($request->get('eliminarID_Insumo'));

        try {
            $insumo->delete();
        } catch(\Illuminate\Database\QueryException $ex){
            return redirect('/insumos')->with('warning', 'Este material esta relacionado con boletas existentes.');
        }

        return redirect('/insumos')->with('success', '¡Material Eliminado!');
    }

}

