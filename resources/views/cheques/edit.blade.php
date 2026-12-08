<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function modificarCheque(chequeElegido) {

                //Relleno los campos con los datos del cheque elegido
                document.getElementById("modificarID_Cheque").value = chequeElegido['ID_Cheque'];
                document.getElementById("modificarFechaEntrada").value = chequeElegido['fechaEntrada'];
                document.getElementById("modificarBanco").value = chequeElegido['banco'];
                document.getElementById("modificarNumCheque").value = chequeElegido['numCheque'];
                document.getElementById("modificarImporte").value = chequeElegido['importe'];
                document.getElementById("modificarFechaCheque").value = chequeElegido['fechaCheque'];
                document.getElementById("modificarFechaSalida").value = chequeElegido['fechaSalida'];
                document.getElementById("modificarIdentificacion").value = chequeElegido['identificacionPropia'];
                document.getElementById("modificarObservacion").value = chequeElegido['observaciones'];
                $('#modificarBuscarCliente').dropdown('set selected', chequeElegido['nombre']);

                $('#mensajeErrorModificar').addClass("hidden");

                //Al hacer click en el boton de guardar
                $('#modalModificarCheque').modal({
                    onApprove : function() {
                        var modificarFechaEntrada = document.getElementById("modificarFechaEntrada").value;
                        var modificarBanco = document.getElementById("modificarBanco").value;
                        var modificarNumCheque = document.getElementById("modificarNumCheque").value;
                        var modificarImporte = document.getElementById("modificarImporte").value;
                        var modificarFechaCheque = document.getElementById("modificarFechaCheque").value;

                        //Si los campos requeridos están vacios
                        if (modificarFechaEntrada == "" || modificarBanco == "" || modificarNumCheque == "" || modificarImporte == "" || modificarFechaCheque == ""){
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
        <div id="modalModificarCheque" class="ui modal large transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Modificar Cheque</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_cheques_modificar" class="ui form" method="post" action="{{ route('cheques.update', $varVacia) }}">
                    @method('PATCH')
                    @csrf

                    <input hidden type="text" name="buscarChequeEdit" value="{{$buscador}}">
                    <!--Creamos un input oculto para guardar la id elegida-->
                    <input hidden id="modificarID_Cheque" name="modificarID_Cheque" type="text" required>
                    <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="four fields">
                            <div class="field">
                                <label>Fecha Entrada*</label>
                                <div class="ui input">
                                    <input id="modificarFechaEntrada" name="modificarFechaEntrada" type="date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Cliente*</label>
                                <select name="modificarBuscarCliente" id="modificarBuscarCliente" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    @foreach($clientes as $cliente)
                                        <option value="{{$cliente->ID_Cliente}}"> {{$cliente->nombre}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Banco*</label>
                                <div class="ui input">
                                    <input id="modificarBanco" name="modificarBanco" type="text" placeholder="Banco" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>N°.Cheque*</label>
                                <div class="ui input">
                                    <input id="modificarNumCheque" name="modificarNumCheque" type="text" placeholder="N°.Cheque" required>
                                </div>
                            </div>
                        </div>
                        <div class="four fields">
                            <div class="field">
                                <label>Identificación</label>
                                <div class="ui input">
                                    <input id="modificarIdentificacion" name="modificarIdentificacion" type="number" step="1" min="1" placeholder="Identificador Interno">
                                </div>
                            </div>
                            <div class="field">
                                <label>Importe*</label>
                                <div class="ui input">
                                    <input id="modificarImporte" name="modificarImporte" type="number" value="0.01" step="0.01" min="0.01" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Fecha Cheque*</label>
                                <div class="ui input">
                                    <input id="modificarFechaCheque" name="modificarFechaCheque" type="date" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Fecha Salida</label>
                                <div class="ui input">
                                    <input id="modificarFechaSalida" name="modificarFechaSalida" type="date">
                                </div>
                            </div>
                        </div>
                        <div class="field">
                            <label>Observaciones</label>
                            <textarea id="modificarObservacion" name="modificarObservacion" placeholder="Observaciones..."></textarea>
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
                <button class="ui approve button blue" form="form_cheques_modificar">Guardar</button>
            </div>
        </div>
    </body>
</html>