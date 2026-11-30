<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function eliminarBoletaCompra(boletaElegida) {

                //Relleno los campos con los datos del material elegido
                document.getElementById("eliminarNumBoleta").value = boletaElegida['numBoletaCompra'];
                document.getElementById("elementoEliminar").innerHTML = boletaElegida['numBoletaCompra'];

                $('#modalEliminarBoletaCompra').modal('show');
                $('#modalEliminarBoletaCompra').modal('setting', 'closable', false);
            }
        </script>
    </head>

    <body>
        <!--Creamos un modal-->
        <div id="modalEliminarBoletaCompra" class="ui tiny modal transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Eliminar Boleta</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <form id="form_boleta_compra_eliminar" class="ui form" method="post" action="{{ route('boletasCompra.destroy', $varVacia) }}">
                    <!--Lineas obligatorias para autenticar las consultas y habilitar los delete-->
                    @csrf
                    @method('DELETE')
                    <!--Creamos un input oculto para guardar la id elegida-->
                    <input hidden id="eliminarNumBoleta" name="eliminarNumBoleta" type="text" required>
                </form>

                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <p style="display:inline">¿Esta seguro que desea eliminar la boleta número: "</p><p style="display:inline" id="elementoEliminar"></p><p style="display:inline">"?</p>
                </div>
            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" form="form_boleta_compra_eliminar">Eliminar</button>
            </div>
        </div>
    </body>
</html>