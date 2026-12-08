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
        Cuenta Corriente del Cliente: {{$totalCuentaVenta->nombre}}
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

    <div class="top attached ui three item menu">
        <a style="font-weight: bold" class="item">Nombre: {{$totalCuentaVenta->nombre}}</a>
        <a style="font-weight: bold" class="item">Teléfono: {{$totalCuentaVenta->telefono}}</a>
        <a style="font-weight: bold" class="item">Cuit/Cuil: {{$totalCuentaVenta->cuit_cuil}}</a>
    </div>
    <div class="attached ui three item menu">
        <a style="font-weight: bold" class="item">Condición de IVA: {{$totalCuentaVenta->condicionIVA}}</a>
        <a style="font-weight: bold" class="item">Domicilio: {{$totalCuentaVenta->domicilio}}</a>
        <a style="font-weight: bold" class="item">Correo: {{$totalCuentaVenta->correo}}</a>
    </div>
    -->

    <!--
    <div class="ui four column centered grid">
        <div class="column">
            <div class="ui label huge blue">
                Nombre:
                <div class="detail">{{$totalCuentaVenta->nombre}}</div>
            </div>
        </div>
        <div class="column">
            <div class="ui label huge basic">
                Teléfono:
                <div class="detail">{{$totalCuentaVenta->telefono}}</div>
            </div>
        </div>
        <div class="column">
            <div class="ui label huge blue">
                Cuit/Cuil:
                <div class="detail">{{$totalCuentaVenta->cuit_cuil}}</div>
            </div>
        </div>
        <div class="four column centered row">
            <div class="column">
                <div class="ui label huge blue">
                    Condición de IVA:
                    <div class="detail">{{$totalCuentaVenta->condicionIVA}}</div>
                </div>
            </div>
            <div class="column">
                <div class="ui label huge basic">
                    Domicilio:
                    <div class="detail">{{$totalCuentaVenta->domicilio}}</div>
                </div>
            </div>
            <div class="column">
                <div class="ui label huge blue">
                    Correo:
                    <div class="detail">{{$totalCuentaVenta->correo}}</div>
                </div>
            </div>
        </div>
    </div>
    -->

    <!--
    <div class="ui three statistics inverted segment small">
        <div class="ui blue inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaVenta->nombre}}
            </div>
            <div class="label">
                Nombre
            </div>
        </div>
        <div class="statistic inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaVenta->telefono}}
            </div>
            <div class="label">
                Teléfono
            </div>
        </div>
        <div class="ui blue inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaVenta->cuit_cuil}}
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
                {{$totalCuentaVenta->condicionIVA}}
            </div>
            <div class="label">
                Condición de IVA
            </div>
        </div>
        <div class="ui inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaVenta->domicilio}}
            </div>
            <div class="label">
                Domicilio
            </div>
        </div>
        <div class="ui blue inverted statistic">
            <div class="text value">
                <br>
                {{$totalCuentaVenta->correo}}
            </div>
            <div class="label">
                Correo
            </div>
        </div>
    </div>
    -->

    <form method="POST" class="ui form" action="{{ route('cuentaCorrienteVenta.guardarExtra', $totalCuentaVenta->ID_Cliente) }}">
        @csrf

        <div class="ui three stackable cards">
            <!-- Card 1: Datos del cliente -->
            <div class="card">
                <div class="content">
                    <div class="description">
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="user icon"></i> NOMBRE:</span> {{$totalCuentaVenta->nombre}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="home icon"></i> DOMICILIO:</span> {{$totalCuentaVenta->domicilio}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="map icon"></i> LOCALIDAD:</span> {{$totalCuentaVenta->localidad}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="phone icon"></i> TELÉFONO:</span> {{$totalCuentaVenta->telefono}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="id badge icon"></i> CUIT/CUIL:</span> {{$totalCuentaVenta->cuit_cuil}}</p>
                        <p><span style="color: #2185d0; font-weight: bold;"><i class="file alternate icon"></i> CONDICIÓN DE IVA:</span> {{$totalCuentaVenta->condicionIVA}}</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Descuento informativo -->
            <div class="card">
                <div class="content">
                    <div class="ui form center aligned">
                        <div class="field">
                            <p><span style="color: #2185d0; font-weight: bold;">DESCUENTO</span></p>
                            <textarea name="descuentoInformativo" rows="6" placeholder="Escriba sus descuentos" style="width:100%;">{{ $totalCuentaVenta->descuento}}</textarea>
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
                            <textarea name="observaciones" rows="6" placeholder="Escriba sus observaciones" style="width:100%;">{{ $totalCuentaVenta->observaciones}}</textarea>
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
            <th colspan="8">
                <!--Mostramos el Modal para crear clientes-->
                <button style="float: left" class="ui black button" onclick="crearAporte({{$totalCuentaVenta->ID_Cliente}})">Ingresar Pago</button>
                <button style="float: left" class="ui black button" onclick="crearMultiplesAportes({{$totalCuentaVenta->ID_Cliente}})">Ingresar Multiples Pagos</button>
                <!--<a class="ui button black" target="_blank" href="{{ route('ctaVenta.pdf', $totalCuentaVenta->ID_Cliente)}}">Descargar Cuenta Corriente</a>-->
                <form style="float: left" id="form_pdf_cta_venta" method="get" action="{{ route('ctaVenta.pdf') }}">
                    <input hidden name="elegirCtaPdf" value="{{ $totalCuentaVenta->ID_Cliente}}">
                    <button form="form_pdf_cta_venta" class="ui icon button black" target="_blank"><i class="download icon"></i></button>
                </form>
            </th>
            <th colspan="2">
                @include('cuentaCorrienteVenta.buscadorDesglosado')
            </th>
        </tr>

        <tr>
            <th class="one wide">Fecha</th>
            <th class="one wide">Proforma</th>
            <th class="one wide">Boleta Dig.</th>
            <th class="one wide">Boleta Fis.</th>
            <th class="two wide">Num.Factura</th>
            <th class="two wide">Debe</th>
            <th class="two wide">Haber</th>
            <th class="two wide">Saldo</th>
            <th class="three wide">Descripcion</th>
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
            @foreach($cuentaCorrienteVentaDesglosado as $index => $cuentaCorriente)
                <tr>
                    <td style="font-weight: bold">{{date('d-m-Y', strtotime($cuentaCorriente->fecha))}}</td>
                    <td>{{$cuentaCorriente->numProforma}}</td>
                    <td>{{$cuentaCorriente->numBoletaVenta}}</td>
                    <td>{{$cuentaCorriente->numBoletaVentaFisica}}</td>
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
                <th colspan="5" style="font-weight: bold;">Resumen:</th>
                <th style="font-weight: bold;">Debe</th>
                <th style="font-weight: bold;">Haber</th>

                @if($totalCuentaVenta->total >= 0)

                    <th colspan="3" style="font-weight: bold; color: DarkSeaGreen;">Saldo</th>

                @endif

                @if($totalCuentaVenta->total < 0)

                    <th colspan="3" style="font-weight: bold; color: red;">Saldo</th>

                @endif

            </tr>
            <tr>
                <th colspan="5" style="font-weight: bold;"></th>
                <th style="font-weight: bold;">{{number_format($totalCuentaVenta->deuda, 2, ',', '.')}}</th>
                <th style="font-weight: bold;">{{number_format($totalCuentaVenta->aporte, 2, ',', '.')}}</th>



                @if($totalCuentaVenta->total >= 0)

                    <th colspan="2" style="font-weight: bold; color: DarkSeaGreen;">{{number_format($totalCuentaVenta->total, 2, ',', '.')}}</th>

                @endif

                @if($totalCuentaVenta->total < 0)

                    <th colspan="2" style="font-weight: bold; color: red;">{{number_format($totalCuentaVenta->total, 2, ',', '.')}}</th>

                @endif


                <th><a href="{{ route('clientes.index')}}" class="ui black button fluid">Regresar</a></th>
            </tr>
        </tfoot>
    </table>

    {{ $cuentaCorrienteVentaDesglosado->appends(Request::except('page'))->links() }}

@endsection

<!--Incluimos la vista de crear aporte-->
@include('cuentaCorrienteVenta.create')

<!--Incluimos la vista de crear aporte-->
@include('cuentaCorrienteVenta.mCreate')

<!--Incluimos la vista de modificar aporte-->
@include('cuentaCorrienteVenta.edit')

<!--Incluimos la vista de advertencia-->
@include('cuentaCorrienteVenta.delete')
