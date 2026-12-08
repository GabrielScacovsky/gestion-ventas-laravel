<html>
    <head>
        <meta charset="UTF-8">
        <title></title>

        <style>
            .header {
                position: fixed;
                top: -65px;
                left: 0px;
                right: 0px;
                height: 50px;
                margin-bottom: 10px;
            }

            #customers {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 100%;
            }

            #customers td, #customers th {
                border: 1px solid #ddd;
                padding: 8px;
            }

            #customers tr:nth-child(even){background-color: #f2f2f2;}

            #customers tr:hover {background-color: #ddd;}

            #customers th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: DeepSkyBlue;
                color: white;
            }
        </style>
    </head>

    <body>

        <h1 class="header" style="text-align: center;">{{$totalCuentaVenta->nombre}}</h1>

        <!--Creamos la tabla con los parametros deseados-->
        <table id="customers">
            <!--Creamos el encabezado-->

            <thead>
                <tr>
                    <th class="" style="color: white">Fecha</th>
                    <th class="" style="color: white">Descripción</th>
                    <th class="" style="color: white">Debe</th>
                    <th class="" style="color: white">Haber</th>
                    <th class="" style="color: white">Saldo</th>
                </tr>
            </thead>
            <!--Creamos el cuerpo de la tabla-->
            <tbody>

            <?php
                $saldo = 0;
            ?>
            @foreach($cuentaCorrienteVentaDesglosado as $cta)

                <?php

                $saldo = $saldo + ($cta->aporte - $cta->deuda);
                $descripcion = "";

                switch ($cta) {
                    case $cta->numBoletaVenta != null:
                        $descripcion = "Boleta Digital: ".$cta->numBoletaVenta;
                        break;
                    case $cta->numBoletaVentaFisica != null:
                        $descripcion = "Boleta Fisica: ".$cta->numBoletaVentaFisica;
                        break;
                    case $cta->numFactura != null:
                        $descripcion = "Factura: ".$cta->numFactura;
                        break;
                    default:
                        $descripcion = $cta->descripcion;
                }

                ?>

                <tr>
                    <td>{{date('d-m-Y', strtotime($cta->fecha))}}</td>
                    <td>{{$descripcion}}</td>
                    <td>{{number_format($cta->deuda, 2, ',', '.')}}</td>
                    <td>{{number_format($cta->aporte, 2, ',', '.')}}</td>
                    <td>{{number_format($saldo, 2, ',', '.')}}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" style="font-weight: bold;">Resumen Final:</th>
                    <th style="font-weight: bold;">Debe</th>
                    <th style="font-weight: bold;">Haber</th>

                    @if($totalCuentaVenta->total >= 0)

                        <!--<th style="font-weight: bold; color: green;">Saldo</th>-->

                    @endif

                    @if($totalCuentaVenta->total < 0)

                        <!--<th style="font-weight: bold; color: red;">Saldo</th>-->

                    @endif

                    <th style="font-weight: bold;">Saldo</th>

                </tr>
                <tr>
                    <th colspan="2" style="font-weight: bold;"></th>
                    <th style="font-weight: bold;">{{number_format($totalCuentaVenta->deuda, 2, ',', '.')}}</th>
                    <th style="font-weight: bold;">{{number_format($totalCuentaVenta->aporte, 2, ',', '.')}}</th>



                    @if($totalCuentaVenta->total >= 0)

                        <th style="font-weight: bold;">{{number_format($totalCuentaVenta->total, 2, ',', '.')}}</th>

                    @endif

                    @if($totalCuentaVenta->total < 0)

                        <th style="font-weight: bold;">-{{number_format(substr(($totalCuentaVenta->total), 1), 2, ',', '.')}}</th>

                    @endif
                </tr>
            </tfoot>
        </table>
    </body>
</html>



