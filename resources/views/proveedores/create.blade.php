<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function crearProveedor() {

                //Dejamos los campos en blanco al abrir el modal y eliminamos los mensajes de error
                document.getElementById("crearNombre").value = "";
                document.getElementById("crearCuit").value = "";
                document.getElementById("crearTelefono").value = "";
                document.getElementById("crearDomicilio").value = "";
                document.getElementById("crearLocalidad").value = "";
                document.getElementById("crearCorreo").value = "";

                $('#mensajeErrorCrear').addClass("hidden");

                //Al hacer click en el boton de guardar
                $('#modalCrearProveedor').modal({
                    onApprove : function() {
                        var crearNombre = document.getElementById("crearNombre").value;
                        var crearTelefono = document.getElementById("crearTelefono").value;

                        //Si los campos requeridos están vacios
                        if (crearNombre == "" || crearTelefono == ""){
                            cerrarModal = false;
                            //Muestra el mensaje de error
                            $('#mensajeErrorCrear').removeClass("hidden");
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
        <div id="modalCrearProveedor" class="ui modal small transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Crear Proveedor</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_proveedor_crear" class="ui form" method="post" action="{{ route('proveedores.store') }}">
                    @csrf
                    <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="four fields">
                            <div class="field">
                                <label>Nombre*</label>
                                <div class="ui input">
                                    <input id="crearNombre" name="crearNombre" type="text" placeholder="Nombre" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Teléfono*</label>
                                <div class="ui input">
                                    <input id="crearTelefono" name="crearTelefono" type="text" placeholder="Teléfono" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Cuit/Cuil</label>
                                <div class="ui input">
                                    <input id="crearCuit" name="crearCuit" type="number" placeholder="Cuit/Cuil">
                                </div>
                            </div>
                            <div class="field">
                                <label>Descuento</label>
                                <div class="ui right labeled input">
                                    <input id="crearDescuentoReal" name="crearDescuentoReal" type="number" step="0.1" min="0" value="0" placeholder="Descuento">
                                    <div class="ui basic label">
                                        %
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="two fields">
                            <div class="field">
                                <label>Correo</label>
                                <div class="ui input">
                                    <input id="crearCorreo" name="crearCorreo" type="text" placeholder="Correo">
                                </div>
                            </div>
                            <div class="field">
                                <label>Condición de IVA</label>
                                <select name="crearCondicionIVA" id="crearCondicionIVA" class="ui selection search dropdown">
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
                                    <input id="crearDomicilio" name="crearDomicilio" type="text" placeholder="Domicilio">
                                </div>
                            </div>
                            <div class="field">
                                <label>Localidad</label>
                                <div class="ui input">
                                    <input id="crearLocalidad" name="crearLocalidad" type="text" placeholder="Localidad">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!--Creamos un mensaje de error oculto-->
                <div id="mensajeErrorCrear" class="ui message negative hidden">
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
                <button class="ui approve button blue" form="form_proveedor_crear">Guardar</button>
            </div>
        </div>
    </body>
</html>