<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function crearAporte(ProveedorID) {

                //Dejamos los campos en blanco al abrir el modal y eliminamos los mensajes de error
                document.getElementById("crearNumFactura").value = "";
                document.getElementById("crearDebe").value = "0";
                document.getElementById("crearHaber").value = "0";
                document.getElementById("crearDescripcion").value = "";
                $('#crearBuscarProveedor').dropdown('set selected', ProveedorID);

                $('#mensajeErrorCrear').addClass("hidden");

                //Al hacer click en el boton de guardar
                $('#modalCrearAporteProveedor').modal({
                    onApprove : function() {
                        var crearBuscarProveedor = document.getElementById("crearBuscarProveedor").value;
                        var crearFecha = document.getElementById("crearFecha").value;
                        var crearDebe = document.getElementById("crearDebe").value;
                        var crearHaber = document.getElementById("crearHaber").value;

                        //Si los campos requeridos están vacios
                        if (crearBuscarProveedor == "" || crearFecha == ""){

                            cerrarModal = false;
                            //Muestra el mensaje de error
                            $('#mensajeErrorCrear').removeClass("hidden");
                        }
                        //En caso contrario dejamos que se cierre el modal
                        else {

                            if (crearDebe == "" || crearHaber == ""){

                                cerrarModal = false;
                                //Muestra el mensaje de error
                                $('#mensajeErrorCrear').removeClass("hidden");
                            }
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
        <div id="modalCrearAporteProveedor" class="ui modal small transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Crear Aporte</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_aporte_compra_crear" class="ui form" method="post" action="{{ route('cuentaCorrienteCompra.store') }}">
                    @csrf
                    <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="three fields">
                            <div class="field">
                                <label>Proveedor*</label>
                                <select name="crearBuscarProveedor" id="crearBuscarProveedor" class="ui selection search dropdown disabled" required>
                                    <i class="dropdown icon"></i>
                                    <!-- <option value="">Proveedor</option>-->
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{$proveedor->ID_Proveedor}}"> {{$proveedor->nombre}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Num. Factura</label>
                                <div class="ui input">
                                    <input id="crearNumFactura" name="crearNumFactura" type="text" placeholder="Num. Factura">
                                </div>
                            </div>
                            <div class="field fluid">
                                <label>Fecha*</label>
                                <div class="ui input left icon">
                                    <i class="calendar icon"></i>
                                    <input id="crearFecha" name="crearFecha" type="date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="three fields">
                            <div class="field">
                                <label>Num.Boleta Fisica</label>
                                <div class="ui input">
                                    <input id="crearNumBoletaFisica" name="crearNumBoletaFisica" type="number" step="0" min="0" placeholder="Num.Boleta Fisica">
                                </div>
                            </div>
                            <div class="field">
                                <label>Debe</label>
                                <div class="ui input">
                                    <input id="crearDebe" name="crearDebe" type="number" step="0.01" min="0" placeholder="Debe" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Haber</label>
                                <div class="ui input">
                                    <input id="crearHaber" name="crearHaber" type="number" step="0.01" min="0" placeholder="Haber" required>
                                </div>
                            </div>
                        </div>
                        <div class="field">
                            <label>Descripción</label>
                            <textarea id="crearDescripcion" name="crearDescripcion" placeholder="Metodo de Pago, Información relevante, etc..."></textarea>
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
                <button class="ui approve button blue" name="guardarAporte" form="form_aporte_compra_crear" value="aporteSimple">Guardar</button>
            </div>
        </div>
    </body>
</html>