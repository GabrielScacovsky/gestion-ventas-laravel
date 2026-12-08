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
        Cheques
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
            <th colspan="8">
                <!--Mostramos el Modal para crear cheques-->
                <button class="ui black button" onclick="crearCheque()">Nuevo Cheque</button>
            </th>
            <th colspan="2">
                @include('cheques.buscador')
            </th>
        </tr>
        <tr>
            <th class="one wide" style="color: blue">Fecha Entrada</th>
            <th class="three wide" style="color: blue">Cliente</th>
            <th class="two wide" style="color: blue">Banco</th>
            <th class="one wide" style="color: blue">N° Cheque</th>
            <th class="two wide" style="color: blue">Importe</th>
            <th class="one wide" style="color: blue">Fecha Cheque</th>
            <th class="one wide" style="color: blue">Fecha Salida</th>
            <th class="two wide" style="color: blue">Identificacion</th>
            <th class="two wide" style="color: blue">Observaciones</th>
            <th class="one wide" style="color: blue">Acciones</th>
        </tr>
        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>

        @foreach($cheques as $cheque)
            <tr>
                <td style="font-weight: bold">{{date('d-m-Y', strtotime($cheque->fechaEntrada))}}</td>
                <td>{{$cheque->nombre}}</td>
                <td>{{$cheque->banco}}</td>
                <td>{{$cheque->numCheque}}</td>
                <td>{{number_format($cheque->importe, 2, ',', '.')}}</td>
                <td>{{date('d-m-Y', strtotime($cheque->fechaCheque))}}</td>
                @if($cheque->fechaSalida != null)
                    <td>{{date('d-m-Y', strtotime($cheque->fechaSalida))}}</td>
                @else
                    <td></td>
                @endif
                <td>{{$cheque->identificacionPropia}}</td>
                <td>{{$cheque->observaciones}}</td>
                <td>
                    <!--Creamos los botones de acción-->
                    <div class="ui buttons">
                        <button class="ui icon button blue" onclick="modificarCheque({{$cheque}});"><i class="edit icon"></i></button>
                        <button form="pr" class="ui icon button basic" onclick="eliminarCheque({{$cheque}});"><i class="trash alternate icon"></i></button>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $cheques->appends(Request::except('page'))->links() }}

@endsection

<!--Incluimos la vista de crear cheques-->
@include('cheques.create')

<!--Incluimos la vista de editar cheques-->
@include('cheques.edit')

<!--Incluimos la vista de advertencia-->
@include('cheques.delete')