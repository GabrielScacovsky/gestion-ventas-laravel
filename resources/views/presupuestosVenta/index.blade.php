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


            @if(session()->get('mostrarPresupuestoVenta'))

                var url = '<?php echo route('presupuestosVenta.show', session()->get('mostrarPresupuestoVenta')); ?>';

                window.open(url, '_blank');

            @endif
        } );

    </script>
@endsection

@section('container')
    <!--Creamos el encabezado-->
    <h1 class="ui dividing header blue ">
        Presupuesto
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
    <table id="" class="ui striped selectable celled table sortable compact small">
        <!--Creamos el encabezado-->
        <thead>
        <tr>
            <th colspan="3">
                <!--Mostramos el Modal para crear clientes-->
                <button class="ui black button" onclick="crearPresupuestoVenta()">Nuevo Presupuesto</button>
            </th>
            <th colspan="2">
                @include('presupuestosVenta.buscador')
            </th>
        </tr>
        <tr>
            <th class="four wide" style="color: blue">Num.Presupuesto</th>
            <th class="four wide" style="color: blue">Cliente</th>
            <th class="four wide" style="color: blue">Total</th>
            <th class="three wide" style="color: blue">Fecha</th>
            <th class="one wide" style="color: blue">Acciones</th>
        </tr>
        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>

        @foreach($presupuestosVenta as $presupuestoVenta)
            <tr>
                <td style="font-weight: bold">{{$presupuestoVenta->numPresupuestoVenta}}</td>
                <td>{{$presupuestoVenta->nombre}}</td>
                <td>{{number_format($presupuestoVenta->total, 2, ',', '.')}}</td>
                <td>{{date('d-m-Y', strtotime($presupuestoVenta->fecha))}}</td>
                <td>
                    <!--Creamos los botones de acción-->
                    <div class="ui buttons">
                        <a class="ui icon button blue" target="_blank" href="{{ route('presupuestosVenta.show', $presupuestoVenta->numPresupuestoVenta)}}"><i class="eye icon"></i></a>
                        <button class="ui icon button basic" onclick="modificarPresupuestoVenta({{$presupuestoVenta->numPresupuestoVenta}});"><i class="edit icon"></i></button>
                        <button form="pr" class="ui icon button blue" onclick="eliminarPresupuestoVenta({{$presupuestoVenta->numPresupuestoVenta}});"><i class="trash alternate icon"></i></button>
                    </div>
                </td>
            </tr>
        @endforeach

        </tbody>
    </table>

    {{ $presupuestosVenta->appends(Request::except('page'))->links() }}

@endsection


<!--Incluimos la vista de crear presupuestos de venta-->
@include('presupuestosVenta.create')

<!--Incluimos la vista de modificar presupuestos de venta-->
@include('presupuestosVenta.edit')

<!--Incluimos la vista de eliminar presupuestos de venta-->
@include('presupuestosVenta.delete')