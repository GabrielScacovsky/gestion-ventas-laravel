<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function eliminarPresupuestoVenta(presupuestoElegido) {

                //Relleno los campos con los datos del material elegido
                document.getElementById("eliminarNumPresupuesto").value = presupuestoElegido;
                document.getElementById("elementoEliminar").innerHTML = presupuestoElegido;

                $('#modalEliminarPresupuestoVenta').modal('show');
                $('#modalEliminarPresupuestoVenta').modal('setting', 'closable', false);
            }
        </script>
    </head>

    <body>
        <!--Creamos un modal-->
        <div id="modalEliminarPresupuestoVenta" class="ui tiny modal transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Eliminar Presupuesto</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <form id="form_presupuesto_venta_eliminar" class="ui form" method="post" action="{{ route('presupuestosVenta.destroy', $varVacia) }}">
                    <!--Lineas obligatorias para autenticar las consultas y habilitar los delete-->
                @csrf
                @method('DELETE')
                <!--Creamos un input oculto para guardar la id elegida-->
                    <input hidden id="eliminarNumPresupuesto" name="eliminarNumPresupuesto" type="text" required>
                </form>

                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <p style="display:inline">¿Esta seguro que desea eliminar el presupuesto número: "</p><p style="display:inline" id="elementoEliminar"></p><p style="display:inline">"?</p>
                </div>
            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" form="form_presupuesto_venta_eliminar">Eliminar</button>
            </div>
        </div>
    </body>
</html>