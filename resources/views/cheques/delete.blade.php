<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function eliminarCheque(chequeElegido) {

                //Relleno los campos con los datos del cheque elegido
                document.getElementById("eliminarID_Cheque").value = chequeElegido['ID_Cheque'];
                document.getElementById("elementoEliminar").innerHTML = chequeElegido['nombre'];

                $('#modalEliminarCheque').modal('show');
                $('#modalEliminarCheque').modal('setting', 'closable', false);
            }

        </script>

    </head>
    <body>
        <!--Creamos un modal-->
        <div id="modalEliminarCheque" class="ui tiny modal transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Eliminar Cheque</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <form id="form_cheque_eliminar" class="ui form" method="post" action="{{ route('cheques.destroy', $varVacia) }}">
                    <!--Lineas obligatorias para autenticar las consultas y habilitar los delete-->
                @csrf
                @method('DELETE')
                <!--Creamos un input oculto para guardar la id elegida-->
                    <input hidden id="eliminarID_Cheque" name="eliminarID_Cheque" type="text" required>
                </form>

                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <p style="display:inline">¿Esta seguro que desea eliminar el cheque: "</p><p style="display:inline" id="elementoEliminar"></p><p style="display:inline">"?</p>
                </div>
            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" form="form_cheque_eliminar">Eliminar</button>
            </div>
        </div>
    </body>
</html>