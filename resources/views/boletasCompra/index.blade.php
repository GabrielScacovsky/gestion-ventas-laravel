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
        Boleta Compra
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
    <table id="" class="ui striped selectable celled table sortable">
        <!--Creamos el encabezado-->
        <thead>
        <tr>
            <th colspan="3">
                <!--Mostramos el Modal para crear clientes-->
                <button class="ui blue button" onclick="crearBoletaCompra()">Nueva Boleta</button>
            </th>
            <th colspan="2">
                @include('boletasCompra.buscador')
            </th>
        </tr>
        <tr>
            <th class="four wide">Num.Boleta</th>
            <th class="four wide">Proveedor</th>
            <th class="four wide">Total</th>
            <th class="three wide">Fecha</th>
            <th class="one wide">Acciones</th>
        </tr>
        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>

            @foreach($boletasCompra as $boletaCompra)
                <tr>
                    <td>{{$boletaCompra->numBoletaCompra}}</td>
                    <td>{{$boletaCompra->nombre}}</td>
                    <td>{{$boletaCompra->total}}</td>
                    <td>{{date('d-m-Y', strtotime($boletaCompra->fecha))}}</td>
                    <td>
                        <!--Creamos los botones de acción-->
                        <div class="ui buttons">
                            <a class="ui icon button" target="_blank" href="{{ route('boletasCompra.show', $boletaCompra->numBoletaCompra)}}"><i class="eye icon"></i></a>
                            <button class="ui icon button" onclick="modificarBoletaCompra({{$boletaCompra}});"><i class="edit icon"></i></button>
                            <button form="pr" class="ui icon button" onclick="eliminarBoletaCompra({{$boletaCompra}});"><i class="trash alternate icon"></i></button>
                        </div>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>

    {{ $boletasCompra->appends(Request::except('page'))->links() }}

@endsection


<!--Incluimos la vista de crear boletas de compra-->
@include('boletasCompra.create')

<!--Incluimos la vista de modoficar boletas de compra-->
@include('boletasCompra.edit')

<!--Incluimos la vista de eliminar boletas de compra-->
@include('boletasCompra.delete')