<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function modificarAporte(cuentaElegido) {

                //Relleno los campos con los datos de la cuenta elegida
                document.getElementById("modificarID_CuentaCorrienteCompra").value = cuentaElegido['ID_CuentaCorrienteCompra'];
                document.getElementById("modificarNumFactura").value = cuentaElegido['numFactura'];
                document.getElementById("modificarNumBoletaFisica").value = cuentaElegido['numBoletaCompraFisica'];
                document.getElementById("modificarFecha").value = cuentaElegido['fecha'];
                document.getElementById("modificarDebe").value = cuentaElegido['deuda'];
                document.getElementById("modificarHaber").value = cuentaElegido['aporte'];
                document.getElementById("modificarDescripcion").value = cuentaElegido['descripcion'];
                $('#modificarBuscarProveedor').dropdown('set selected', cuentaElegido['FK_ID_Proveedor']);

                //Oculto el mensaje de error
                $('#mensajeErrorModificar').addClass("hidden");

                if (cuentaElegido['numBoletaCompra'] != null){

                    $('#campoBoletaFisica').addClass("disabled");
                }

                else {
                    $('#campoBoletaFisica').removeClass("disabled");
                }

                //Al hacer click en el boton de guardar
                $('#modalModificarAporteProveedor').modal({
                    onApprove : function() {
                        var modificarBuscarProveedor = document.getElementById("modificarBuscarProveedor").value;
                        var modificarFecha = document.getElementById("modificarFecha").value;
                        var modificarDebe = document.getElementById("modificarDebe").value;
                        var modificarHaber = document.getElementById("modificarHaber").value;

                        //Si los campos requeridos están vacios
                        if (modificarBuscarProveedor == "" || modificarFecha == "" || modificarDebe == "" || modificarHaber == ""){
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
                    .modal('setting', 'closable', false);
            }

        </script>
    </head>
    <body>
        <!--Creamos un modal-->
        <div id="modalModificarAporteProveedor" class="ui modal small transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Modificar Aporte</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_aporte_compra_modificar" class="ui form" method="post" action="{{ route('cuentaCorrienteCompra.update', $varVacia) }}">
                    @method('PATCH')
                    @csrf
                    <!--Creamos un input oculto para guardar la id elegida-->
                        <input hidden id="modificarID_CuentaCorrienteCompra" name="modificarID_CuentaCorrienteCompra" type="text" required>
                        <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="three fields">
                            <div class="field">
                                <label>Proveedor*</label>
                                <select name="modificarBuscarProveedor" id="modificarBuscarProveedor" class="ui selection search dropdown disabled" required>
                                    <i class="dropdown icon"></i>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{$proveedor->ID_Proveedor}}"> {{$proveedor->nombre}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Num. Factura</label>
                                <div class="ui input">
                                    <input id="modificarNumFactura" name="modificarNumFactura" type="text" placeholder="Num. Factura">
                                </div>
                            </div>
                            <div class="field fluid">
                                <label>Fecha*</label>
                                <div class="ui input left icon">
                                    <i class="calendar icon"></i>
                                    <input id="modificarFecha" name="modificarFecha" type="date" required>
                                </div>
                            </div>
                        </div>
                        <div class="three fields">
                            <div class="field">
                                <label>Num.Boleta Fisica</label>
                                <div id="campoBoletaFisica" class="ui input">
                                    <input id="modificarNumBoletaFisica" name="modificarNumBoletaFisica" type="number" step="0" min="0" placeholder="Num.Boleta Fisica">
                                </div>
                            </div>
                            <div class="field">
                                <label>Debe</label>
                                <div class="ui input">
                                    <input id="modificarDebe" name="modificarDebe" type="number" step="0.01" min="0" placeholder="Debe" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Haber</label>
                                <div class="ui input">
                                    <input id="modificarHaber" name="modificarHaber" type="number" step="0.01" min="0" placeholder="Haber" required>
                                </div>
                            </div>
                        </div>
                        <div class="field">
                            <label>Descripción</label>
                            <textarea id="modificarDescripcion" name="modificarDescripcion" placeholder="Metodo de Pago, Información relevante, etc..."></textarea>
                        </div>
                    </form>
                </div>
                <!--Creamos un mensaje de error oculto-->
                <div id="mensajeErrorModificar" class="ui message negative hidden">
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
                <button class="ui approve button blue" form="form_aporte_compra_modificar">Guardar</button>
            </div>
        </div>
    </body>
</html>