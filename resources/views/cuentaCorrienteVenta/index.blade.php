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
        Cuenta Corriente Clientes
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
    <table class="ui striped selectable celled table sortable compact">
        <!--Creamos el encabezado-->
        <thead>
        <tr>
            <!--<th colspan="0">
                <!--Mostramos el Modal para crear clientes-->
                <!--<button class="ui blue button" onclick="crearAporte()">Ingresar Pago</button>-->
        <!--</th>-->
            <th colspan="5">
                @include('cuentaCorrienteVenta.buscador')
            </th>
        </tr>
        <tr>
            <th class="six wide">Cliente</th>
            <th class="three wide">Haber</th>
            <th class="three wide">Debe</th>
            <th class="three wide">Saldo</th>
            <th class="one wide">Acciones</th>
        </tr>

        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>
        @foreach($cuentaCorrienteVenta as $cuentaCorriente)
                <tr>
                    <td>{{$cuentaCorriente->nombre}}</td>
                    <td>{{$cuentaCorriente->aporte}}</td>
                    <td>{{$cuentaCorriente->deuda}}</td>
                    <td>{{$cuentaCorriente->total}}</td>
                    <td>
                        <!--Creamos los botones de acción-->
                        <div class="ui buttons fluid">
                            <!--<button class="ui icon button" href="{{ route('cuentaCorrienteVenta.edit',$cuentaCorriente->FK_ID_Cliente)}}"><i class="book icon"></i></button>-->
                        <a class="ui icon button" href="{{ route('cuentaCorrienteVenta.edit',$cuentaCorriente->FK_ID_Cliente)}}"><i class="book icon"></i></a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $cuentaCorrienteVenta->appends(Request::except('page'))->links() }}

@endsection

<!--Incluimos la vista de crear aporte-->
@include('cuentaCorrienteVenta.create')