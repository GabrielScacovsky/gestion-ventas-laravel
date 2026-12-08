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
    <h1 class="ui dividing center aligned header blue">
        Saldo Pendiente Proveedores: {{number_format($sumaSaldo*-1, 2, ',', '.')}}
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
            <th colspan="7">
                @include('proveedores.buscadorSaldo')
            </th>
        </tr>
        <tr>
            <th class="three wide" style="color: blue">Nombre</th>
            <th class="two wide" style="color: blue">Fecha Últ. Deuda</th>
            <th class="two wide" style="color: blue">Última Deuda</th>
            <th class="two wide" style="color: blue">Fecha Últ. Pago</th>
            <th class="two wide" style="color: blue">Último Pago</th>
            <th class="two wide" style="color: blue">Últ. Met. de Pago</th>
            <th class="three wide" style="color: blue">Saldo</th>
        </tr>
        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>
        <?php
        $contador = 0
        ?>
        @foreach($saldos as $saldo)
            <?php
            $contador ++;
            ?>

            <tr id="trSaldos{{$contador}}">
                <td style="font-weight: bold" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">{{$saldo->nombre}}</a></td>
                @foreach($ultimaDeuda as $deuda)
                    <?php
                    if ($saldo->ID_Proveedor == $deuda->FK_ID_Proveedor){
                    ?>
                    <td id="deudaFecha{{$contador}}" style="font-weight: bold" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">{{date('d-m-Y', strtotime($deuda->fecha))}}</a></td>
                    <td style="font-weight: bold" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">{{number_format($deuda->deuda, 2, ',', '.')}}</a></td>
                    <?php
                    }
                    ?>
                @endforeach

                @foreach($ultimoPago as $pago)
                    <?php
                    if ($saldo->ID_Proveedor == $pago->FK_ID_Proveedor){
                    ?>
                    <td id="pagoFecha{{$contador}}" style="font-weight: bold" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">{{date('d-m-Y', strtotime($pago->fecha))}}</a></td>
                    <td style="font-weight: bold" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">{{number_format($pago->aporte, 2, ',', '.')}}</a></td>
                    <td style="font-weight: bold" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">{{$pago->descripcion}}</a></td>
                    <?php
                    }
                    ?>
                @endforeach

                <script>
                    if($("#pagoFecha{{$contador}}").length){

                    }
                    else {

                        //Creamos una columna en la cual insertaremos todos los insumos
                        tdVacio = '<td class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">-</a></td>';
                        $("#trSaldos{{$contador}}").append(tdVacio);
                        $("#trSaldos{{$contador}}").append(tdVacio);
                        $("#trSaldos{{$contador}}").append(tdVacio);
                    }
                </script>

                <td style="font-weight: bold; color: red;" class="selectable"><a onclick="return false" ondblclick="location=this.href" href="{{ route('cuentaCorrienteCompra.edit',$saldo->ID_Proveedor)}}">{{number_format($saldo->total*-1, 2, ',', '.')}}</a></td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <th colspan="7"><a href="{{ route('proveedores.index')}}" class="ui black button right floated">Regresar</a></th>
        </tr>
        </tfoot>
    </table>

    {{ $saldos->appends(Request::except('page'))->links() }}

@endsection
