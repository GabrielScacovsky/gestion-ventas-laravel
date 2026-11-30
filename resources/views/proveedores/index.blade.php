@extends('layout/app')

@section('scripts')
    <script type="application/javascript">

        /*
            $(document).ready(function() {
                $('').tablesort();
            } );
        */
            $(document).ready(function() {

                //Agrego el estilo a los links para cambiar de pagina
                $('.page-item').addClass("ui button");
                $('ul.pagination').css('float','right');

                //Copio el link en las etiquetas "a" dentro de las etiquetas "li", para aumentar el tamaño de la hitbox
                $('li a[href^="http://"]').each(function(){
                    var url = $(this).attr("href");
                    //console.log(url);
                    url = "location.href='" + url + "';";
                    $(this).parent().attr("onclick", url);
                });


                //$('.page-link').addClass("ui button");
                //$('.pagination').addClass("ui menu");


            } );

    </script>
@endsection

@section('container')
    <!--Creamos el encabezado-->
    <h1 class="ui dividing header blue ">
        Proveedores
    </h1>

    <!--Mostramos el mensaje de error si es que existe-->
    @if(session()->get('warning'))
        <div class="ui negative message">
            <i class="close icon"></i>
            <div class="header">
                {{ session()->get('warning') }}
            </div>
        </div>
    @endif

    <!--Mostramos el mensaje de que la operación se realizó con exito-->
    @if(session()->get('success'))
        <div class="ui info message">
            <i class="close icon"></i>
            <div class="header">
                {{ session()->get('success') }}
            </div>
        </div>
    @endif

    <!--Creamos la tabla con los parametros deseados-->
    <table class="ui striped selectable celled table sortable compact small">
        <!--Creamos el encabezado-->
        <thead>
        <tr>
            <th colspan="5">
                <!--Mostramos el Modal para crear proveedores-->
                <button class="ui black button" onclick="crearProveedor()">Nuevo Proveedor</button>
                <a class="ui black button" href="{{ route('proveedores.edit', "0")}}">Saldo Pendiente</a>
            </th>
            <th colspan="2">
                @include('proveedores.buscador')
            </th>
        </tr>
        <tr>
            <th class="three wide" style="color: blue">Nombre</th>
            <th class="three wide" style="color: blue">Cuit/Cuil</th>
            <th class="three wide" style="color: blue">Domicilio</th>
            <th class="two wide" style="color: blue">Condición de IVA</th>
            <th class="two wide" style="color: blue">Descuento</th>
            <th class="two wide" style="color: blue">Saldo</th>
            <th class="one wide" style="color: blue">Acciones</th>
        </tr>
        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>

        @foreach($proveedores as $proveedor)
            <tr>
                <td style="font-weight: bold" class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{$proveedor->nombre}}</a></td>
                <td class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{$proveedor->cuit_cuil}}</a></td>
                <td class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{$proveedor->domicilio}}</a></td>
                <td class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{$proveedor->condicionIVA}}</a></td>
                <td class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{$proveedor->descuentoReal}}</a></td>

                @if($proveedor->total > 0)

                    <td colspan="" style="font-weight: bold; color: DarkSeaGreen;" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{number_format($proveedor->total, 2, ',', '.')}}</a></td>

                @endif

                @if($proveedor->total < 0)

                    <td colspan="" style="font-weight: bold; color: red;" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{number_format($proveedor->total, 2, ',', '.')}}</a></td>

                @endif

                @if($proveedor->total == null)

                    <td style="font-weight: bold; color: DarkSeaGreen;" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$proveedor->ID_Proveedor)}}">{{$proveedor->total}}</a></td>

                @endif

                <td>
                    <!--Creamos los botones de acción-->
                    <div class="ui buttons">
                    <!--<a class="ui blue button" href="{{ route('proveedores.edit',$proveedor->ID_Proveedor)}}">Modificar</a>-->
                        <!--
                        <button class="ui blue button" onclick="modificarProveedor({{$proveedor}});">Modificar</button>
                        <div class="or" data-text="O"></div>
                        <button form="pr" class="ui orange button" onclick="eliminarProveedor({{$proveedor}});">Eliminar</button>
                        -->


                        <button class="ui icon button blue" onclick="modificarProveedor({{$proveedor}});"><i class="edit icon"></i></button>
                        <button form="pr" class="ui icon button basic" onclick="eliminarProveedor({{$proveedor}});"><i class="trash alternate icon"></i></button>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $proveedores->appends(Request::except('page'))->links() }}

@endsection

<!--Incluimos la vista de crear proveedores-->
@include('proveedores.create')

<!--Incluimos la vista de modificar proveedores-->
@include('proveedores.edit')

<!--Incluimos la vista de advertencia-->
@include('proveedores.delete')
