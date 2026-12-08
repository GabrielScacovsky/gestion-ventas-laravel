<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function crearCheque() {

                //Dejamos los campos en blanco al abrir el modal y eliminamos los mensajes de error
                document.getElementById("crearFechaEntrada").value = "<?php echo date('Y-m-d'); ?>";
                document.getElementById("crearBanco").value = "";
                document.getElementById("crearNumCheque").value = "";
                document.getElementById("crearImporte").value = "0.01";
                document.getElementById("crearFechaCheque").value = "";
                document.getElementById("crearFechaSalida").value = "";
                document.getElementById("crearIdentificacion").value = "";
                document.getElementById("crearObservacion").value = "";

                $('#mensajeErrorCrear').addClass("hidden");

                //Al hacer click en el boton de guardar
                $('#modalCrearCheque').modal({
                    onApprove : function() {
                        var crearFechaEntrada = document.getElementById("crearFechaEntrada").value;
                        var crearBanco = document.getElementById("crearBanco").value;
                        var crearNumCheque = document.getElementById("crearNumCheque").value;
                        var crearImporte = document.getElementById("crearImporte").value;
                        var crearFechaCheque = document.getElementById("crearFechaCheque").value;

                        //Si los campos requeridos están vacios
                        if (crearFechaEntrada == "" || crearBanco == "" || crearNumCheque == "" || crearImporte == "" || crearFechaCheque == ""){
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
        <div id="modalCrearCheque" class="ui modal large transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Crear Cheque</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_cheques_crear" class="ui form" method="post" action="{{ route('cheques.store') }}">
                    @csrf
                    <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="four fields">
                            <div class="field">
                                <label>Fecha Entrada*</label>
                                <div class="ui input">
                                    <input id="crearFechaEntrada" name="crearFechaEntrada" type="date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Cliente*</label>
                                <select name="crearBuscarCliente" id="crearBuscarCliente" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    @foreach($clientes as $cliente)
                                        <option value="{{$cliente->ID_Cliente}}"> {{$cliente->nombre}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Banco*</label>
                                <div class="ui input">
                                    <input id="crearBanco" name="crearBanco" type="text" placeholder="Banco" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>N°.Cheque*</label>
                                <div class="ui input">
                                    <input id="crearNumCheque" name="crearNumCheque" type="text" placeholder="N°.Cheque" required>
                                </div>
                            </div>
                        </div>
                        <div class="four fields">
                            <div class="field">
                                <label>Identificación</label>
                                <div class="ui input">
                                    <input id="crearIdentificacion" name="crearIdentificacion" type="number" step="1" min="1" placeholder="Identificador Interno">
                                </div>
                            </div>
                            <div class="field">
                                <label>Importe*</label>
                                <div class="ui input">
                                    <input id="crearImporte" name="crearImporte" type="number" value="0.01" step="0.01" min="0.01" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Fecha Cheque*</label>
                                <div class="ui input">
                                    <input id="crearFechaCheque" name="crearFechaCheque" type="date" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Fecha Salida</label>
                                <div class="ui input">
                                    <input id="crearFechaSalida" name="crearFechaSalida" type="date">
                                </div>
                            </div>
                        </div>
                        <div class="field">
                            <label>Observaciones</label>
                            <textarea id="crearObservacion" name="crearObservacion" placeholder="Observaciones..."></textarea>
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
                <button class="ui approve button blue" form="form_cheques_crear">Guardar</button>
            </div>
        </div>
    </body>
</html>