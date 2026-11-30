<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function eliminarAporte(aporteElegido) {

                //Relleno los campos con los datos del aporte elegido
                document.getElementById("eliminarID_Aporte").value = aporteElegido['ID_CuentaCorrienteCompra'];
                document.getElementById("elementoEliminar").innerHTML = aporteElegido['ID_CuentaCorrienteCompra'];

                $('#modalEliminarAporte').modal('show');
                $('#modalEliminarAporte').modal('setting', 'closable', false);
            }

        </script>
    </head>
    <body>
        <!--Creamos un modal-->
        <div id="modalEliminarAporte" class="ui tiny modal transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Eliminar Aporte</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <form id="form_aporte_eliminar" class="ui form" method="post" action="{{ route('cuentaCorrienteCompra.destroy', $varVacia) }}">
                    <!--Lineas obligatorias para autenticar las consultas y habilitar los delete-->
                @csrf
                @method('DELETE')
                <!--Creamos un input oculto para guardar la id elegida-->
                    <input hidden id="eliminarID_Aporte" name="eliminarID_Aporte" type="text" required>
                </form>

                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <p style="display:inline">¿Esta seguro que desea eliminar el aporte: "</p><p style="display:inline" id="elementoEliminar"></p><p style="display:inline">"?</p>
                </div>
            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" form="form_aporte_eliminar">Eliminar</button>
            </div>
        </div>
    </body>
</html>