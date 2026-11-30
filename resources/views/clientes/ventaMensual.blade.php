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

            /*
            let objectDate = new Date();

            let year = objectDate.getFullYear();

            $('#fechaYear').dropdown('set selected', year);
            console.log(year); // 2022
            */

        } );

    </script>
@endsection

@section('container')
    <!--Creamos el encabezado-->
    <h1 class="ui dividing center aligned header blue">
        Ventas del año: {{number_format($sumaVenta, 2, ',', '.')}}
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

    <table class="ui striped selectable celled table sortable compact small">
        <!--Creamos la tabla con los parametros deseados-->
        <form id="form_ventaMensual" class="ui form" method="get" action="{{ route('clientes.create') }}">
        @csrf
            <!--Creamos el encabezado-->
            <thead>
                <tr>
                    <th>
                        <div class="field fluid">
                            <label style="margin-right: 1ex;">Desde:</label>
                            <div class="ui input left icon">
                                <i class="calendar icon"></i>
                                <input id="fechaDesde" name="fechaDesde" type="date" value="{{$fechaDesde}}">
                            </div>

                            <label style="margin-right: 1ex; margin-left: 1ex;">Hasta:</label>
                            <div class="ui input left icon">
                                <i class="calendar icon"></i>
                                <input id="fechaHasta" name="fechaHasta" type="date" value="{{$fechaHasta}}">
                            </div>
                            <!--
                                <label style="margin-right: 1ex; margin-left: 1ex;">Resumen de ventas del año:</label>
                                <select name="fechaYear" id="fechaYear" class="ui selection search dropdown">
                                    <i class="dropdown icon"></i>
                                    <option value="2022">2022</option>
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                    <option value="2027">2027</option>
                                    <option value="2028">2028</option>
                                    <option value="2029">2029</option>
                                    <option value="2030">2030</option>
                                    <option value="2031">2031</option>
                                    <option value="2032">2032</option>
                                    <option value="2033">2033</option>
                                    <option value="2034">2034</option>
                                    <option value="2035">2035</option>
                                </select>
                            -->
                            <button style="margin-left: 3ex;" class="ui button black" form="form_ventaMensual">Filtrar</button>
                        </div>
                    </th>

                <th colspan="2" style="vertical-align: bottom;">
                    <label style="font-size: 1.3em;">Ventas del periodo elegido: {{number_format($sumaVentaElegida, 2, ',', '.')}}</label>
                    @include('clientes.buscadorVentas')
                </th>
                </tr>
                <tr>
                    <th class="nine wide" style="color: blue">Cliente</th>
                    <th class="nine wide" style="color: blue">Compra Mensual</th>
                </tr>
            </thead>
            <!--Creamos el cuerpo de la tabla-->
            <tbody>
                @foreach($ventasMes as $venta)
                    <tr>
                        <td style="font-weight: bold">{{$venta->nombre}}</td>
                        <td style="font-weight: bold">{{number_format($venta->total, 2, ',', '.')}}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="7"><a href="{{ route('clientes.index')}}" class="ui black button right floated">Regresar</a></th>
                </tr>
            </tfoot>
        </form>
    </table>


    {{ $ventasMes->appends(Request::except('page'))->links() }}

@endsection
