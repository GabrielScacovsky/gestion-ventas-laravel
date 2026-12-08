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

            @if(session()->get('seguridad') == 1)
                document.getElementById("sesionVIPOculto").style.display = "initial";
            @endif
        } );

    </script>
@endsection

@section('container')
    <!--Creamos el encabezado-->
    <h1 class="ui dividing header blue">
        Clientes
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
                <th colspan="4">
                    <!--Mostramos el Modal para crear clientes-->
                    <button class="ui black button" onclick="crearCliente()">Nuevo Cliente</button>
                    <a class="ui black button" href="{{ route('clientes.edit', "0")}}">Saldo Pendiente</a>
                    <div hidden id="sesionVIPOculto">
                        <a class="ui black button" href="{{ route('clientes.create')}}">Ventas Mensuales</a>
                    </div>
                </th>
                <th colspan="3">
                    @include('clientes.buscador')
                </th>
            </tr>
            <tr>
                <th class="three wide" style="color: blue">Nombre</th>
                <th class="three wide" style="color: blue">Cuit/Cuil</th>
                <th class="four wide" style="color: blue">Domicilio</th>
                <th class="three wide" style="color: blue">Condición de IVA</th>
                <th class="two wide" style="color: blue">Saldo</th>
                <th class="one wide" style="color: blue">Acciones</th>
            </tr>
        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>

        @foreach($clientes as $cliente)
            <tr>
                <td style="font-weight: bold" class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}">{{$cliente->nombre}}</a></td>
                <td class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}">{{$cliente->cuit_cuil}}</a></td>
                <td class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}">{{$cliente->domicilio}}</a></td>
                <td class="selectable"> <a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}">{{$cliente->condicionIVA}}</a></td>
                <!--<td>{{$cliente->total}}</td>-->

                @if($cliente->total > 0)

                    <td colspan="" style="font-weight: bold; color: DarkSeaGreen;" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}">{{number_format($cliente->total, 2, ',', '.')}}</a></td>

                @endif

                @if($cliente->total < 0)

                    <td colspan="" style="font-weight: bold; color: red;" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}">{{number_format($cliente->total, 2, ',', '.')}}</a></td>

                @endif

                @if($cliente->total == null)

                    <td style="font-weight: bold; color: DarkSeaGreen;" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}">{{$cliente->total}}</a></td>

                @endif

                <td>
                    <!--Creamos los botones de acción-->
                    <div class="ui buttons">
                    <!--<a class="ui blue button" href="{{ route('clientes.edit',$cliente->ID_Cliente)}}">Modificar</a>-->
                        <!--
                        <button class="ui blue button" onclick="modificarCliente({{$cliente}});">Modificar</button>
                        <div class="or" data-text="O"></div>
                        <button form="pr" class="ui orange button" onclick="eliminarCliente({{$cliente}});">Eliminar</button>
                        -->

                    <!--
                        @if($cliente->total == null)

                            <a class="ui icon button blue disabled" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}"><i class="book icon"></i></a>

                        @else

                            <a class="ui icon button blue" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}"><i class="book icon"></i></a>

                        @endif
                            -->

                        <!--<a class="ui icon button blue" href="{{ route('cuentaCorrienteVenta.edit',$cliente->ID_Cliente)}}"><i class="book icon"></i></a>-->
                        <button class="ui icon button blue" onclick="modificarCliente({{$cliente}});"><i class="edit icon"></i></button>
                        <button form="pr" class="ui icon button basic" onclick="eliminarCliente({{$cliente}});"><i class="trash alternate icon"></i></button>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $clientes->appends(Request::except('page'))->links() }}

@endsection

<!--Incluimos la vista de crear clientes-->
@include('clientes.create')

<!--Incluimos la vista de modificar clientes-->
@include('clientes.edit')

<!--Incluimos la vista de advertencia-->
@include('clientes.delete')
