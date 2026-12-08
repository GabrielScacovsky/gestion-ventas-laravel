<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<!--
    <script src="{{asset('js/tablesort.js')}}"></script>
-->

    <script src="{{asset('js/jquery.min.js')}}"></script>
    <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('js/semantic.min.js')}}"></script>
    <script src="{{asset('js/dataTables.semanticui.min.js')}}"></script>


    <link rel="stylesheet" href="{{asset('css/jquery.dataTables.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/semantic.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/dataTables.semanticui.min.css')}}">


    <style>
        .ui.fullscreen.modal {
            left : 2.5%  ! important ;
            right : 2.5%  ! important ;
        }

        .ui.segment {
            margin-top: 0; margin-bottom: 0
        }


        div [class*="left floated"] {
            float: left;
            margin-left: 0.25em;
        }

        div [class*="right floated"] {
            float: right;
            margin-right: 0.25em;
        }

    </style>

    <script type="application/javascript">

        $(document).ready(function() {

            //$('.ui.modal').modal('show');
            $('.ui.dropdown').dropdown({ fullTextSearch: true });

            //Habilito los botones para cerrar los mensajes
            $('.message .close')
                .on('click', function() {
                    $(this)
                        .closest('.message')
                        .transition('fade')
                    ;
                })
            ;

            //Agrego compaginacion, ordenamiento y busqueda en todas las tablas
            $('.table.paginado').DataTable( {
                //Ingreso un traductor al castellano
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
                },

                //Si se realiza una accion exitosa en la vista
                @if(session()->get('success'))

                //Se realizá la busqueda solicitada (Ej: el último producto cargado o modificado)
                "search": {
                    "search": '{{ session()->get('valor') }}'
                }
                @endif

            } );
        } );

        function formatoVista(num) {
            return (
                num
                    .toFixed(2) // always two decimal digits
                    .replace('.', ',') // replace decimal point character with ,
                    .replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
            ) // use . as a separator
        }

        function formatoVistaEntero(num) {
            return (
                num
                    .toFixed(0) // always two decimal digits
                    .replace('.', ',') // replace decimal point character with ,
                    .replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
            ) // use . as a separator
        }


    </script>

    @yield('scripts')

</head>
<body>
<div id="menuSuperior" class="ui basic segment secondary attached">
    @include('layout.menu')
</div>
<div class="ui basic segment ">
    @yield('container')
</div>

</body>
</html>
