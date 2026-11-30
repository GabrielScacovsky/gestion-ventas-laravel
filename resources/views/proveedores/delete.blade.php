<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <script type="application/javascript">

        function eliminarProveedor(proveedorElegido) {
            
            //Relleno los campos con los datos del proveedor elegido
            document.getElementById("eliminarID_Proveedor").value = proveedorElegido['ID_Proveedor'];
            document.getElementById("elementoEliminar").innerHTML = proveedorElegido['nombre'];

            $('#modalEliminarProveedor').modal('show');
            $('#modalEliminarProveedor').modal('setting', 'closable', false);
        }

    </script>

</head>
<body>
    <!--Creamos un modal-->
    <div id="modalEliminarProveedor" class="ui tiny modal transition">
        <!--Creamos un encabezado para el modal-->
        <div class="blue ui dividing header">Eliminar Proveedor</div>
        <!--Creamos un contenedor para guardar el contenido del modal-->
        <div class="content">
            <form id="form_proveedor_eliminar" class="ui form" method="post" action="{{ route('proveedores.destroy', $varVacia) }}">
                <!--Lineas obligatorias para autenticar las consultas y habilitar los delete-->
            @csrf
            @method('DELETE')
            <!--Creamos un input oculto para guardar la id elegida-->
                <input hidden id="eliminarID_Proveedor" name="eliminarID_Proveedor" type="text" required>
            </form>

            <!--Creamos un segmento para separar el contenido en secciones-->
            <div class="ui basic segment">
                <p style="display:inline">¿Esta seguro que desea eliminar el proveedor: "</p><p style="display:inline" id="elementoEliminar"></p><p style="display:inline">"?</p>
            </div>
        </div>
        <!--Creamos los botones del modal-->
        <div class="actions">
            <button class="ui cancel button orange">Cancelar</button>
            <button class="ui approve button blue" form="form_proveedor_eliminar">Eliminar</button>
        </div>
    </div>
</body>
</html>