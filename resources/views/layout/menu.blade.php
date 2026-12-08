<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>

        <script type="application/javascript">

            $(document).ready(function(){
                /*
                 $('.ui .five .item').on('click', function() {
                 $('.ui .item').removeClass('active');
                 $(this).addClass('active');
                 });
                 */
            });

            {{$varVacia = 0}}

            @if(!isset($valorDolar))

                {{$valorDolar = 0}}
                
            @endif

        </script>
    </head>
    <body>
        <div class="ui dividing header black secondary nine item menu stackable">

            <img class="ui image" style="width:25ex;height:9ex; margin-right: 10ex;" src="{{ asset('/img/logo.svg') }}" alt="Gestión Demo">

            <a href="{{ route('clientes.index')}}" class="item">
                <i class="user black icon"></i>Clientes</a>

            <a href="{{ route('proveedores.index')}}" class="item">
                <i class="truck black icon"></i>Proveedores</a>

            <a href="{{ route('insumos.index')}}" class="item">
                <i class="cubes black icon"></i>Materiales</a>

            <a href="{{ route('cheques.index')}}" class="item">
                <i class="credit card black icon"></i>Cheques</a>

            <a href="{{ route('presupuestosVenta.index')}}" class="item">
                <i class="clipboard outline black icon"></i>Presupuestos</a>

            <a href="{{ route('boletasVenta.index')}}" class="item">
                <i class="clipboard black icon"></i>Boleta Venta</a>

            <a href="{{ route('proformas.index')}}" class="item">
                <i class="file alternate outline black icon"></i>Proforma</a>
            <!--

            <a href="{{ route('cuentaCorrienteVenta.index')}}" class="item">
                <i class="chart bar blue icon"></i>Cuenta Corriente Cliente</a>

                -->

            <img class="ui image" style="width:8ex;height:9ex; margin-left: 0ex" src="{{ asset('/img/logo.svg') }}" alt="Gestión Demo">

        </div>
        <div style="padding-bottom: 0px" class="ui basic black clearing segment">

            <form id="formActualizarPrecioDolar" action="{{ route('configuracion.update', $varVacia) }}" method="post" role="search">
                @method('PATCH')
                @csrf

                <div style="float: left" class="ui right pointing black label">
                    Cotización del Dólar
                </div>
                <div class="ui input icon left floated mini">
                    <input id="valorPrecioDolar" name="valorPrecioDolar" value="{{$valorDolar}}" type="number" min="0.01" step="0.01" placeholder="Precio Dólar">
                    <i onclick="formActualizarPrecioDolar.submit();" form="formActualizarPrecioDolar" class="inverted circular check link icon"></i>
                </div>

            </form>

                <p style="margin-left: 25%; margin-right: 20%; margin-bottom: 0; padding: 0; display: inline-block; font-weight: bold; font-size: 20px">Sistema de gestión de ventas</p>

            <form id="formSalir" action="{{ route('salir') }}" method="post" style="display: none">@csrf</form>
            <a class="right floated item" href="#" onclick="event.preventDefault(); document.getElementById('formSalir').submit();"> <i class="sign-out black icon"></i>Salir</a>
        </div>

    </body>
</html>
