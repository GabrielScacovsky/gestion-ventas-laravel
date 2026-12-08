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
        Cuenta Corriente del Proveedor: {{$totalCuentaCompra->nombre}}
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

    <!--
    <div class="ui three statistics inverted segment small">
        <div class="ui blue inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaCompra->nombre}}
            </div>
            <div class="label">
                Nombre
            </div>
        </div>
        <div class="statistic inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaCompra->telefono}}
            </div>
            <div class="label">
                Teléfono
            </div>
        </div>
        <div class="ui blue inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaCompra->cuit_cuil}}
            </div>
            <div class="label">
                Cuit/Cuil
            </div>
        </div>
    </div>

    <div class="ui three statistics inverted segment small">
        <div class="ui blue inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaCompra->condicionIVA}}
            </div>
            <div class="label">
                Condición de IVA
            </div>
        </div>
        <div class="ui inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaCompra->domicilio}}
            </div>
            <div class="label">
                Domicilio
            </div>
        </div>
        <div class="ui blue inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaCompra->correo}}
            </div>
            <div class="label">
                Correo
            </div>
        </div>
    </div>
    -->

    <form method="POST" class="ui form" action="{{ route('cuentaCorrienteCompra.guardarExtra', $totalCuentaCompra->ID_Proveedor) }}">
        @csrf

        <div class="ui three stackable cards">
            <!-- Card 1: Datos del cliente -->
            <div class="card">
                <div class="content">
                    <div class="description">
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="user icon"></i> NOMBRE:</span> {{$totalCuentaCompra->nombre}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="home icon"></i> DOMICILIO:</span> {{$totalCuentaCompra->domicilio}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="map icon"></i> LOCALIDAD:</span> {{$totalCuentaCompra->localidad}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="phone icon"></i> TELÉFONO:</span> {{$totalCuentaCompra->telefono}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="id badge icon"></i> CUIT/CUIL:</span> {{$totalCuentaCompra->cuit_cuil}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="file alternate icon"></i> CONDICIÓN DE IVA:</span> {{$totalCuentaCompra->condicionIVA}}</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Descuento informativo -->
            <div class="card">
                <div class="content">
                    <div class="ui form center aligned">
                        <div class="field">
                            <p><span style="color: #2185d0; font-weight: bold;">DESCUENTO</span></p>
                            <textarea name="descuentoInformativo" rows="6" placeholder="Escriba sus descuentos" style="width:100%;">{{ $totalCuentaCompra->descuento}}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Observaciones -->
            <div class="card">
                <div class="content">
                    <div class="ui form center aligned">
                        <div class="field">
                            <p><span style="color: #2185d0; font-weight: bold;">OBSERVACIONES</span></p>
                            <textarea name="observaciones" rows="6" placeholder="Escriba sus observaciones" style="width:100%;">{{ $totalCuentaCompra->observaciones}}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón de guardar -->
        <div style="margin-top: 20px; text-align: center;">
            <button type="submit" class="ui primary button">
                <i class="save icon"></i> Guardar
            </button>
        </div>
    </form>
    

    <!--Creamos el encabezado-->
    <h1 class="ui dividing header blue ">
        Saldo
    </h1>

    <!--Creamos la tabla con los parametros deseados-->
    <table class="ui striped selectable celled table sortable compact small">
        <!--Creamos el encabezado-->
        <thead>
        <tr>
            <th colspan="7">
                <!--Mostramos el Modal para crear aportes-->
                <button style="float: left" class="ui black button" onclick="crearAporte({{$totalCuentaCompra->ID_Proveedor}})">Ingresar Pago</button>
                <button style="float: left" class="ui black button" onclick="crearMultiplesAportes({{$totalCuentaCompra->ID_Proveedor}})">Ingresar Multiples Pagos</button>
                <form style="float: left" id="form_pdf_cta_compra" method="get" action="{{ route('ctaCompra.pdf') }}">
                    <input hidden name="elegirCtaPdf" value="{{ $totalCuentaCompra->ID_Proveedor}}">
                    <button form="form_pdf_cta_compra" class="ui icon button black" target="_blank"><i class="download icon"></i></button>
                </form>
            </th>
            <th colspan="2">
                @include('cuentaCorrienteCompra.buscadorDesglosado')
            </th>
        </tr>

        <tr>
            <th class="one wide">Fecha</th>
            <th class="one wide">Num. Boleta Dig.</th>
            <th class="one wide">Num. Boleta Fis.</th>
            <th class="two wide">Num.Factura</th>
            <th class="two wide">Debe</th>
            <th class="two wide">Haber</th>
            <th class="two wide">Saldo</th>
            <th class="four wide">Descripcion</th>
            <th class="one wide">Acciones</th>
        </tr>

        </thead>
        <!--Creamos el cuerpo de la tabla-->
        <tbody>
        <?php
            $currenturl = url()->full();
            $numPagina = explode("=", $currenturl);

            //echo $numPagina[1];
            if (isset($numPagina[1])){
                $numPagina = floatval($numPagina[1]);
            }
            else {
                $numPagina = 1;
            }
            $numPagina = $numPagina - 1;
        ?>
        @foreach($cuentaCorrienteCompraDesglosado as $index => $cuentaCorriente)
            <tr>
                <td style="font-weight: bold">{{date('d-m-Y', strtotime($cuentaCorriente->fecha))}}</td>
                <td>{{$cuentaCorriente->numBoletaCompra}}</td>
                <td>{{$cuentaCorriente->numBoletaCompraFisica}}</td>
                <td>{{$cuentaCorriente->numFactura}}</td>
                <td>{{number_format($cuentaCorriente->deuda, 2, ',', '.')}}</td>
                <td>{{number_format($cuentaCorriente->aporte, 2, ',', '.')}}</td>
                <?php
                    $numSaldo = $index;
                    if ($numPagina > 0){
                        $numSaldo = $numPagina.$index;
                        //echo $numSaldo;
                    }
                ?>
                <td>{{number_format($acumulacionSaldos[$numSaldo]->saldo, 2, ',', '.')}}</td>
                <td>{{$cuentaCorriente->descripcion}}</td>
                <td>
                    <!--Creamos los botones de acción-->
                    <div class="ui buttons">
                        <button class="ui icon button blue" onclick="modificarAporte({{$cuentaCorriente}});"><i class="edit icon"></i></button>
                        <button form="pr" class="ui icon button basic" onclick="eliminarAporte({{$cuentaCorriente}});"><i class="trash alternate icon"></i></button>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <th colspan="4" style="font-weight: bold;">Resumen:</th>
            <th style="font-weight: bold;">Debe</th>
            <th style="font-weight: bold;">Haber</th>

            @if($totalCuentaCompra->total >= 0)

                <th colspan="3" style="font-weight: bold; color: DarkSeaGreen;">Saldo</th>

            @endif

            @if($totalCuentaCompra->total < 0)

                <th colspan="3" style="font-weight: bold; color: red;">Saldo</th>

            @endif

        </tr>
        <tr>
            <th colspan="4" style="font-weight: bold;"></th>
            <th style="font-weight: bold;">{{number_format($totalCuentaCompra->deuda, 2, ',', '.')}}</th>
            <th style="font-weight: bold;">{{number_format($totalCuentaCompra->aporte, 2, ',', '.')}}</th>



            @if($totalCuentaCompra->total >= 0)

                <th colspan="2" style="font-weight: bold; color: DarkSeaGreen;">{{number_format($totalCuentaCompra->total, 2, ',', '.')}}</th>

            @endif

            @if($totalCuentaCompra->total < 0)

                <th colspan="2" style="font-weight: bold; color: red;">{{number_format($totalCuentaCompra->total, 2, ',', '.')}}</th>

            @endif


            <th><a href="{{ route('proveedores.index')}}" class="ui black button fluid">Regresar</a></th>
        </tr>
        </tfoot>
    </table>

    {{ $cuentaCorrienteCompraDesglosado->appends(Request::except('page'))->links() }}

@endsection

<!--Incluimos la vista de crear aporte-->
@include('cuentaCorrienteCompra.create')

<!--Incluimos la vista de crear aporte-->
@include('cuentaCorrienteCompra.mCreate')

<!--Incluimos la vista de modificar aporte-->
@include('cuentaCorrienteCompra.edit')

<!--Incluimos la vista de advertencia-->
@include('cuentaCorrienteCompra.delete')
