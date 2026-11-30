<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <script type="application/javascript">

        function modificarCliente(clienteElegido) {

            //Relleno los campos con los datos del cliente elegido
            document.getElementById("modificarID_Cliente").value = clienteElegido['ID_Cliente'];
            document.getElementById("modificarNombre").value = clienteElegido['nombre'];
            document.getElementById("modificarCuit").value = clienteElegido['cuit_cuil'];
            document.getElementById("modificarTelefono").value = clienteElegido['telefono'];
            document.getElementById("modificarDomicilio").value = clienteElegido['domicilio'];
            document.getElementById("modificarLocalidad").value = clienteElegido['localidad'];
            document.getElementById("modificarCorreo").value = clienteElegido['correo'];
            $('#modificarCondicionIVA').dropdown('set selected', clienteElegido['condicionIVA']);

            //Oculto el mensaje de error
            $('#mensajeErrorModificar').addClass("hidden");

            //Al hacer click en el boton de guardar
            $('#modalModificarCliente').modal({
                onApprove : function() {
                    var modificarNombre = document.getElementById("modificarNombre").value;
                    var modificarTelefono = document.getElementById("modificarTelefono").value;

                    //Si los campos requeridos están vacios
                    if (modificarNombre == "" || modificarTelefono == ""){
                        cerrarModal = false;
                        //Muestra el mensaje de error
                        $('#mensajeErrorModificar').removeClass("hidden");
                    }
                    //En caso contrario dejamos que se cierre el modal
                    else {
                        cerrarModal = true;
                    }

                    return cerrarModal;
                }
            })
            //Mostramos el modal y evitamos que se cierre al hacer click fuera
                .modal('show')
                .modal('setting', 'closable', false)
        }
    </script>
</head>
<body>
    <!--Creamos un modal-->
    <div id="modalModificarCliente" class="ui small modal transition">
        <!--Creamos un encabezado para el modal-->
        <div class="blue ui dividing header">Modificar Cliente</div>
        <!--Creamos un contenedor para guardar el contenido del modal-->
        <div class="content">

            <!--Creamos un segmento para separar el contenido en secciones-->
            <div class="ui basic segment">
                <!--Creamos un formulario-->
                <form id="form_cliente_modificar" class="ui form" method="post" action="{{ route('clientes.update', $varVacia) }}">
                @method('PATCH')
                @csrf

                    <input hidden type="text" name="buscarClienteEdit" value="{{$buscador}}">
                <!--Creamos un input oculto para guardar la id elegida-->
                    <input hidden id="modificarID_Cliente" name="modificarID_Cliente" type="text" required>
                    <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                    <div class="three fields">
                        <div class="field">
                            <label>Nombre*</label>
                            <div class="ui input">
                                <input id="modificarNombre" name="modificarNombre" type="text" placeholder="Nombre" required>
                            </div>
                        </div>
                        <div class="field">
                            <label>Teléfono*</label>
                            <div class="ui input">
                                <input id="modificarTelefono" name="modificarTelefono" type="text" placeholder="Teléfono" required>
                            </div>
                        </div>
                        <div class="field">
                            <label>Cuit/Cuil</label>
                            <div class="ui input">
                                <input id="modificarCuit" name="modificarCuit" type="number" placeholder="Cuit/Cuil">
                            </div>
                        </div>
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Correo</label>
                            <div class="ui input">
                                <input id="modificarCorreo" name="modificarCorreo" type="text" placeholder="Correo">
                            </div>
                        </div>
                        <div class="field">
                            <label>Condición de IVA</label>
                            <select name="modificarCondicionIVA" id="modificarCondicionIVA" class="ui selection search dropdown">
                                <i class="dropdown icon"></i>
                                <option value="">Elegir Opción</option>
                                <option value="Responsable Inscripto">Responsable Inscripto</option>
                                <option value="Monotributista">Monotributista</option>
                            </select>
                        </div>
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Domicilio</label>
                            <div class="ui input">
                                <input id="modificarDomicilio" name="modificarDomicilio" type="text" placeholder="Domicilio">
                            </div>
                        </div>
                        <div class="field">
                            <label>Localidad</label>
                            <div class="ui input">
                                <input id="modificarLocalidad" name="modificarLocalidad" type="text" placeholder="Localidad">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--Creamos un mensaje de error oculto-->
            <div id="mensajeErrorModificar" class="ui message negative  hidden">
                <i class="close icon"></i>
                <!--Encabezado-->
                <div class="header">
                    Advertencia:
                </div>
                <p>Es obligatorio completar los campos que posean un asterisco.</p>
            </div>
        </div>
        <!--Creamos los botones del modal-->
        <div class="actions">
            <button class="ui cancel button orange">Cancelar</button>
            <button class="ui approve button blue" form="form_cliente_modificar">Modificar</button>
        </div>
    </div>
</body>
</html>