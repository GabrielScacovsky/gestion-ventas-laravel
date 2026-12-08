@extends('layout/app')

@section('scripts')
    <script type="application/javascript">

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
        } );

    </script>
@endsection

@section('container')
    <!--Creamos el encabezado-->
    <h1 class="ui dividing header blue ">
        Materiales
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
    <table class="ui striped selectable celled table compact small">
        <!--Creamos el encabezado-->
        <thead>
        <tr>
            @if(session()->get('seguridad') == 1)
                <th colspan="8">
            @endif

            @if(session()->get('seguridad') == 0)
                <th colspan="7">
            @endif
                <button class="ui black button" onclick="crearInsumo()">Nuevo Material</button>
            </th>
            <th colspan="1">
                <button class="ui black button fluid" onclick="modificarPreciosGlobal()">Modificar Precios</button>
            </th>
            <th colspan="2">
                @include('insumos.buscador')
            </th>
        </tr>
        <tr>
            <th class="two wide" style="color: blue">Nombre</th>
            <th class="two wide" style="color: blue">Modelo</th>
            <th class="two wide" style="color: blue">Tipo</th>
            <th class="two wide" style="color: blue">Proveedor</th>
            <th class="one wide" style="color: blue">Subcategoria 1</th>
            <th class="one wide" style="color: blue">Subcategoria 2</th>
            <th class="one wide" style="color: blue">Moneda</th>
            @if(session()->get('seguridad') == 1)
                <th class="one wide" style="color: blue">Costo</th>
            @endif
            <th class="two wide" style="color: blue">Precio m2</th>
            <th class="one wide" style="color: blue">Fecha de Modificación</th>
            <th class="one wide" style="color: blue">Acciones</th>
        </tr>
        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>

        @foreach($insumos as $insumo)
            <tr>
                <td style="font-weight: bold">{{$insumo->nombre}}</td>
                <td>{{$insumo->modelo}}</td>
                <td>{{$insumo->tipoInsumo}}</td>
                <td>{{$insumo->proveedorNombre}}</td>
                <td>{{$insumo->subcategoria1}}</td>
                <td>{{$insumo->subcategoria2}}</td>
                @if($insumo->tipoMoneda == 0)
                    <td>Pesos</td>
                @endif

                @if($insumo->tipoMoneda == 1)
                    <td>Dólares</td>
                @endif

                @if(session()->get('seguridad') == 1)
                    <td>{{number_format($insumo->costo, 2, ',', '.')}}</td>
                @endif

                <td>{{number_format($insumo->precio1, 2, ',', '.')}}</td>
                <td>{{date('d-m-Y', strtotime($insumo->updated_at))}}</td>
                <td>
                    <!--Creamos los botones de acción-->
                    <div class="ui buttons">
                        <button class="ui icon button blue" onclick="modificarInsumo({{$insumo}});"><i class="edit icon"></i></button>
                        <button form="pr" class="ui icon button basic" onclick="eliminarInsumo({{$insumo}});"><i class="trash alternate icon"></i></button>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $insumos->appends(Request::except('page'))->links() }}

@endsection

<!--Incluimos la vista de crear Material-->
@include('insumos.create')

<!--Incluimos la vista de modificar Material-->
@include('insumos.edit')

<!--Incluimos la vista de eliminar Material-->
@include('insumos.delete')

<!--Incluimos la vista de modificar precios-->
@include('insumos.precio')
