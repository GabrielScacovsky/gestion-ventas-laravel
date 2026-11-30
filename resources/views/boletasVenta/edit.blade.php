<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">
            //Creamos el array para agregar los campos a la tabla
            var arrayCamposModificar = [];
            var arrayBoletasVentaModificar = [];

            function modificarBoletaVenta(boletaElegida){

                $('#mensajeErrorModificar').addClass("hidden");
                $('#advertenciaTotalModificar').hide();
                $('#advertenciaDescuentoModificar').hide();
                $('#advertenciaCampoModificar').hide();

                //Al hacer click en el boton de guardar
                $('#modalModificarBoletaVenta').modal({

                    onApprove : function() {
                        var modificarBuscarCliente = document.getElementById("modificarBuscarCliente").value;
                        var modificarFecha = document.getElementById("modificarFecha").value;
                        var modificarNombre = document.getElementById('modificarNombre').value;
                        var modificarTelefono = document.getElementById('modificarTelefono').value;
                        var modificarClienteNombre = document.getElementById("modificarClienteNombre").value;
                        var modificarClienteTelefono = document.getElementById("modificarClienteTelefono").value;
                        var checkboxClienteOculto = document.getElementById("checkboxClienteOculto").value;

                        var modificarBCAdelanto = document.getElementById("modificarBCAdelanto").value;
                        var modificarBCDescuento = document.getElementById("modificarBCDescuento");
                        var modificarBCResto = document.getElementById("modificarBCResto").innerHTML;
                        var modificarBCTotal = document.getElementById("modificarBCTotal").innerHTML;

                        document.getElementById("modificarCerrarModal").value = 1;
                        var cerrarModal = true;
                        //var resto = modificarBCResto.replace(',', '.');


                        //Si el campo no cumple los requisitos
                        //if (parseFloat(modificarBCAdelanto) < 0 || parseFloat(resto) <= 0 || parseFloat(modificarBCDescuento.value) > parseFloat(modificarBCDescuento.max)){
                        /*
                         if (parseFloat(modificarBCAdelanto) < 0 || parseFloat(resto) <= 0){

                         cerrarModal = false;
                         document.getElementById("modificarCerrarModal").value = 0;
                         //Muestra el mensaje de error
                         $('#mensajeErrorModificar').removeClass("hidden");
                         $('#advertenciaTotalModificar').show();
                         $('#advertenciaDescuentoModificar').show();
                         }
                         */


                        //Si elegimos un cliente ya creado
                        //if ($('#checkboxcheckboxCliente').prop('checked', false)){

                        if (checkboxClienteOculto == 0){

                            //Si los campos requeridos están vacios
                            if (modificarBuscarCliente == "" || modificarFecha == "" || modificarNombre == "" || modificarTelefono == ""){
                                cerrarModal = false;
                                //Muestra el mensaje de error
                                $('#mensajeErrorModificar').removeClass("hidden");
                                $('#advertenciaCampoModificar').show();
                            }
                        }

                        //if ($('#checkboxcheckboxCliente').prop('checked', true)){
                        if (checkboxClienteOculto == 1){

                            //Si los campos requeridos están vacios
                            if (modificarFecha == "" || modificarClienteNombre == "" || modificarClienteTelefono == ""){
                                cerrarModal = false;
                                //Muestra el mensaje de error
                                $('#mensajeErrorModificar').removeClass("hidden");
                                $('#advertenciaCampoModificar').show();
                            }
                        }

                        return cerrarModal;
                    }
                })
                //Mostramos el modal y evitamos que se cierre al hacer click fuera
                    .modal('show')
                    .modal('setting', 'closable', false)
                    .modal('setting', 'autofocus', false)

                //Si el array esta vacio
                if (arrayCamposModificar == ""){
                    //Creamos por defecto unos campos en la tabla
                    agregarCamposModificar();
                }

                $(".trModificarInsumo").remove();

                arrayCamposModificar = [];
                arrayBoletasVentaModificar = [];

                cargarBoletaElegida(boletaElegida);

                document.getElementById("modificarNumElegido").value = boletaElegida;
            }

            //Agregamos los campos a la tabla
            function agregarCamposModificar(materialElegido) {

                //Creamos una variable para establecer los valores en el array donde se guardan los datos de los materiales
                var primeraPosicionArray = arrayCamposModificar.length;

                //Llenamos el array
                arrayCamposModificar.push([primeraPosicionArray]);

                //Agrego una fila a la tabla ubicada en "#contenidoModificarTablaInsumo"
                trModificarInsumo = '<tr class="trModificarInsumo" id="trModificarInsumo' + primeraPosicionArray + '"></tr>';
                $("#contenidoModificarTablaInsumo").append(trModificarInsumo);

                //Creamos una columna en la cual insertaremos todos los insumos
                tdModificarInsumo = '<td class="tdModificar" id="tdModificarInsumo' + primeraPosicionArray + '"></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(tdModificarInsumo);

                //Insertamos los materiales a la columna
                campoMaterial = '<div id="campoModificarInsumo' + primeraPosicionArray + '" > ' +
                    '<select id="selectModificarInsumo' + primeraPosicionArray + '" name="selectModificarInsumo[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioModificar(1' + primeraPosicionArray + ')" required>' +

                    '@foreach($insumos as $insumo)' +

                    '<option value="' + {{$insumo->ID_Producto}} + '" >' + "{{$insumo->nombre}} - " + "{{$insumo->modelo}}" +  '</option>' +

                    '@endforeach' +

                    '</select></div>';

                $("#tdModificarInsumo" + primeraPosicionArray).append(campoMaterial);

                //Modificamos una columna en la cual insertaremos todas las medidas
                tdModificarMedida = '<td class="tdModificar" id="tdModificarMedida' + primeraPosicionArray + '"><div style="margin: 0" id="divModificarMedida_' + primeraPosicionArray + '_0" class="ui two fields"></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(tdModificarMedida);

                //Insertamos las medidas a la columna
                medida = '<input class="ui field" id="modificarMedida_' + primeraPosicionArray + '_0" name="modificarMedidaLargo[]" oninput="calcularPrecioModificar(1' + primeraPosicionArray + ')" value="0.01" type="number" min="0.01" step="0.01" required /><label>X</label>';
                $("#divModificarMedida_" + primeraPosicionArray + "_0").append(medida);

                medida2 = '<input class="ui field" id="modificarMedida_' + primeraPosicionArray + '_1" name="modificarMedidaAlto[]" oninput="calcularPrecioModificar(1' + primeraPosicionArray + ')" value="0.01" type="number" min="0.01" step="0.01" required />';
                $("#divModificarMedida_" + primeraPosicionArray + "_0").append(medida2);

                medida3 = '<td><input class="ui field" id="modificarMedida_' + primeraPosicionArray + '_2" name="modificarMedidaAncho[]" oninput="" value="0" type="number" min="0" step="0.01" /></input></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(medida3);

                //Insertamos las superficies a la columna
                superficie = '<td hidden><input class="ui field" id="modificarSuperficie' + primeraPosicionArray + '" name="modificarSuperficie[]" oninput="calcularPrecioModificar()" value="0" type="number" min="0" step="0.01" /></input></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(superficie);

                //Insertamos las cantidades a la columna
                cantidad = '<td><input class="ui field" id="modificarCantidad' + primeraPosicionArray + '" name="modificarCantidad[]" oninput="calcularPrecioModificar(1' + primeraPosicionArray + ')" value="1" type="number" min="1" step="1" /></input></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(cantidad);

                //Insertamos la lista de precios
                /*
                 campoLista = '<td><div id="campoModificarLista' + primeraPosicionArray + '" > ' +
                 '<select id="selectModificarLista' + primeraPosicionArray + '" name="selectModificarLista[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioModificar(1' + primeraPosicionArray + ')" required>' +
                 '<option value="1">Lista 1</option>' +
                 '<option value="2">Lista 2</option>' +
                 '<option value="3">Lista 3</option>' +
                 '</select></div></td>';
                 $("#trModificarInsumo" + primeraPosicionArray).append(campoLista);
                 */

                //Insertamos los M2 a la columna
                M2 = '<td><input class="ui field" id="modificarM2' + primeraPosicionArray + '" name="modificarM2[]" oninput="calcularPrecioModificar(3' + primeraPosicionArray + ')" value="0" type="number" min="0.01" step="0.01" /></input></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(M2);

                precioUnitarioOriginal = '<td hidden><div class="ui labeled input fluid"><div id="labelModificarMonedaOriginal' + primeraPosicionArray + '" class="ui label green basic">U$</div><input class="ui field" id="modificarPrecioUnitarioOriginal' + primeraPosicionArray + '" name="modificarPrecioUnitarioOriginal[]" oninput="calcularPrecioModificar(2' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(precioUnitarioOriginal);

                precioM2 = '<td><div class="ui labeled input fluid"><div class="ui label green basic">$</div><input class="ui field" id="modificarPrecioM2_' + primeraPosicionArray + '" name="modificarPrecioM2[]" oninput="calcularPrecioModificar(5' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(precioM2);

                precioUnitario = '<td hidden><div class="ui labeled input fluid"><div class="ui label green basic">$</div><input class="ui field" id="modificarPrecioUnitario' + primeraPosicionArray + '" name="modificarPrecioUnitario[]" oninput="calcularPrecioModificar(4' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(precioUnitario);

                precioCantidad = '<td><div class="ui label fluid"><div class="ui field" id="labelModificarPrecioCantidad' + primeraPosicionArray + '"></div></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(precioCantidad);

                precioCantidadOculto = '<td hidden><div class="ui labeled input disabled fluid"><div class="ui label green basic">$</div><input class="ui field" id="modificarPrecioCantidad' + primeraPosicionArray + '" name="modificarPrecioCantidad[]" oninput="calcularPrecioModificar(6' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(precioCantidadOculto);

                //descuentoUnitario = '<td><div class="ui labeled right input fluid"><input class="ui field" id="modificarDescuentoUnitario' + primeraPosicionArray + '" name="modificarDescuentoUnitario[]" oninput="calcularPrecioModificar()" value="0" type="number" min="0" step="0.01"/><div class="ui basic label">%</div></div></td>';
                //$("#trModificarInsumo" + primeraPosicionArray).append(descuentoUnitario);

                descuentoUnitario = '<td><div id="campoModificarDescuentoUnitario' + primeraPosicionArray + '" > ' +
                    '<select id="selectModificarCampoDescuentoUnitario' + primeraPosicionArray + '" name="selectModificarCampoDescuentoUnitario[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioModificar()" required>' +
                    '<option value="0">0%</option>' +
                    '<option value="1">1%</option>' +
                    '<option value="2">2%</option>' +
                    '<option value="3">3%</option>' +
                    '<option value="4">4%</option>' +
                    '<option value="5">5%</option>' +
                    '<option value="6">6%</option>' +
                    '<option value="7">7%</option>' +
                    '<option value="8">8%</option>' +
                    '<option value="9">9%</option>' +
                    '<option value="10">10%</option>' +
                    '<option value="11">11%</option>' +
                    '<option value="12">12%</option>' +
                    '<option value="13">13%</option>' +
                    '<option value="14">14%</option>' +
                    '<option value="15">15%</option>' +
                    '<option value="16">16%</option>' +
                    '<option value="17">17%</option>' +
                    '<option value="18">18%</option>' +
                    '<option value="19">19%</option>' +
                    '<option value="20">20%</option>' +
                    '</select></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(descuentoUnitario);

                //Insertamos los posibles IVAs
                campoIVA = '<td><div id="campoModificarIVA' + primeraPosicionArray + '" > ' +
                    '<select id="selectModificarCampoIVA' + primeraPosicionArray + '" name="selectModificarCampoIVA[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioModificar()" required>' +
                    '<option value="0">0%</option>' +
                    '<option value="10.5">10,5%</option>' +
                    '<option value="21">21%</option>' +
                    '</select></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(campoIVA);

                //Creamos una columna en la cual insertaremos la lista de precios
                tdModificarPrecioTotal = '<td class="tdModificar" id="tdModificarPrecioTotal' + primeraPosicionArray + '"></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(tdModificarPrecioTotal);

                //Insertamos los totales a la columna
                total = '<div class="ui label fluid"><div class="ui field" id="labelModificarTotal' + primeraPosicionArray + '"></div></div>';
                $("#tdModificarPrecioTotal" + primeraPosicionArray).append(total);

                totalOculto = '<div class="ui labeled input fluid"><div hidden class="ui hidden label green basic">$</div><input hidden class="ui field" id="inputModificarTotal' + primeraPosicionArray + '" name="inputModificarTotal[]" oninput="calcularPrecioModificar(7' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div>';
                $("#tdModificarPrecioTotal" + primeraPosicionArray).append(totalOculto);

                //Agregamos el boton para eliminar materiales
                botonEliminarMaterial = '<td id="tdModificarBotonEliminarMaterial' + primeraPosicionArray + '"><div id="divModificarBotonEliminarMaterial' + primeraPosicionArray + '" class="ui icon buttons fluid"><button id="botonModificarEliminarMaterial' + primeraPosicionArray + '" form="" class="ui icon button" onclick="quitarCamposModificar(' + primeraPosicionArray + '), calcularPrecioModificar(0)";><i class="close alternate icon"></i></div></td>';
                $("#trModificarInsumo" + primeraPosicionArray).append(botonEliminarMaterial);


                //Les damos el estilo de dropdown a los nuevos campos ingresados
                $(' .ui.dropdown.tablaSelect ').dropdown({fullTextSearch: true});

                calcularPrecioModificar("1" + primeraPosicionArray);


                if (materialElegido != null){
                    $('#selectModificarInsumo' + primeraPosicionArray).dropdown('set selected', materialElegido[0]);
                    document.getElementById("modificarMedida_" + primeraPosicionArray + "_0").value = materialElegido[1];
                    document.getElementById("modificarMedida_" + primeraPosicionArray + "_1").value = materialElegido[2];
                    document.getElementById("modificarMedida_" + primeraPosicionArray + "_2").value = materialElegido[3];
                    document.getElementById("modificarM2" + primeraPosicionArray).value = materialElegido[4];
                    document.getElementById("modificarPrecioM2_" + primeraPosicionArray).value = materialElegido[6];
                    document.getElementById("modificarCantidad" + primeraPosicionArray).value = materialElegido[7];
                    //document.getElementById("modificarDescuentoUnitario" + primeraPosicionArray).value = materialElegido[8];
                    $('#selectModificarCampoDescuentoUnitario' + primeraPosicionArray).dropdown('set selected', materialElegido[8]);
                    $('#selectModificarCampoIVA' + primeraPosicionArray).dropdown('set selected', materialElegido[9]);

                    //document.getElementById("modificarPrecioUnitario" + primeraPosicionArray).value = parseFloat(materialElegido[1]).toFixed(2);
                    //$('#selectModificarLista' + primeraPosicionArray).dropdown('set selected', materialElegido[3]);
                    calcularPrecioModificar(5 + primeraPosicionArray.toString());
                }

            }

            //Quitamos la ultima fila de la tabla
            function quitarCamposModificar(insumoElegido) {

                if (insumoElegido == null || insumoElegido == arrayCamposModificar.length - 1) {

                    if (arrayCamposModificar.length > 1) {
                        // Quitamos la última fila
                        $("#trModificarInsumo" + (arrayCamposModificar.length - 1)).remove();
                        //Quitamos el campo oculto
                        $("#modificarConsultasArray_" + (arrayCamposModificar.length - 1)).remove();
                    }
                }

                else {

                    //Siempre que haya al menos una fila en la tabla
                    if (arrayCamposModificar.length > 1) {
                        // Quitamos la fila elegida
                        $("#trModificarInsumo" + insumoElegido).remove();
                        //Quitamos el campo oculto elegido
                        $("#modificarConsultasArray_" + insumoElegido).remove();

                        const lastIndex = arrayCamposModificar.length - 1;

                        // Fila
                        $("#trModificarInsumo" + lastIndex).attr("id", "trModificarInsumo" + insumoElegido);
                        // Insumos
                        $("#tdModificarInsumo" + lastIndex).attr("id", "tdModificarInsumo" + insumoElegido);
                        $("#campoModificarInsumo" + lastIndex).attr("id", "campoModificarInsumo" + insumoElegido);
                        $("#selectModificarInsumo" + lastIndex)
                            .attr("id", "selectModificarInsumo" + insumoElegido)
                            .attr("onchange", "calcularPrecioModificar(1" + insumoElegido + ")");
                        // Medidas
                        $("#tdModificarMedida" + lastIndex).attr("id", "tdModificarMedida" + insumoElegido);
                        $("#divModificarMedida_" + lastIndex + "_0").attr("id", "divModificarMedida_" + insumoElegido + "_0");
                        $("#modificarMedida_" + lastIndex + "_0")
                            .attr("id", "modificarMedida_" + insumoElegido + "_0")
                            .attr("oninput", "calcularPrecioModificar(1" + insumoElegido + ")");
                        $("#modificarMedida_" + lastIndex + "_1")
                            .attr("id", "modificarMedida_" + insumoElegido + "_1")
                            .attr("oninput", "calcularPrecioModificar(1" + insumoElegido + ")");
                        $("#modificarMedida_" + lastIndex + "_2")
                            .attr("id", "modificarMedida_" + insumoElegido + "_2");
                        $("#modificarSuperficie" + lastIndex).attr("id", "modificarSuperficie" + insumoElegido);
                        // Cantidad
                        $("#modificarCantidad" + lastIndex)
                            .attr("id", "modificarCantidad" + insumoElegido)
                            .attr("oninput", "calcularPrecioModificar(1" + insumoElegido + ")");
                        // M2
                        $("#modificarM2" + lastIndex)
                            .attr("id", "modificarM2" + insumoElegido)
                            .attr("oninput", "calcularPrecioModificar(3" + insumoElegido + ")");
                        // Precio Original
                        $("#labelModificarMonedaOriginal" + lastIndex).attr("id", "labelModificarMonedaOriginal" + insumoElegido);
                        $("#modificarPrecioUnitarioOriginal" + lastIndex)
                            .attr("id", "modificarPrecioUnitarioOriginal" + insumoElegido)
                            .attr("oninput", "calcularPrecioModificar(2" + insumoElegido + ")");
                        // Precio M2
                        $("#modificarPrecioM2_" + lastIndex)
                            .attr("id", "modificarPrecioM2_" + insumoElegido)
                            .attr("oninput", "calcularPrecioModificar(5" + insumoElegido + ")");
                        // Precio Cantidad
                        $("#modificarPrecioUnitario" + lastIndex)
                            .attr("id", "modificarPrecioUnitario" + insumoElegido)
                            .attr("oninput", "calcularPrecioModificar(4" + insumoElegido + ")");
                        $("#labelModificarPrecioCantidad" + lastIndex).attr("id", "labelModificarPrecioCantidad" + insumoElegido);
                        $("#modificarPrecioCantidad" + lastIndex)
                            .attr("id", "modificarPrecioCantidad" + insumoElegido)
                            .attr("oninput", "calcularPrecioModificar(6" + insumoElegido + ")");
                        // Descuento
                        $("#campoModificarDescuentoUnitario" + lastIndex).attr("id", "campoModificarDescuentoUnitario" + insumoElegido);
                        $("#selectModificarCampoDescuentoUnitario" + lastIndex)
                            .attr("id", "selectModificarCampoDescuentoUnitario" + insumoElegido)
                            .attr("onchange", "calcularPrecioModificar()");
                        // IVA
                        $("#campoModificarIVA" + lastIndex).attr("id", "campoModificarIVA" + insumoElegido);
                        $("#selectModificarCampoIVA" + lastIndex)
                            .attr("id", "selectModificarCampoIVA" + insumoElegido)
                            .attr("onchange", "calcularPrecioModificar()");
                        // SubTotal
                        $("#tdModificarPrecioTotal" + lastIndex).attr("id", "tdModificarPrecioTotal" + insumoElegido);
                        $("#labelModificarTotal" + lastIndex).attr("id", "labelModificarTotal" + insumoElegido);
                        $("#inputModificarTotal" + lastIndex)
                            .attr("id", "inputModificarTotal" + insumoElegido)
                            .attr("oninput", "calcularPrecioModificar(7" + insumoElegido + ")");
                        // Botón
                        $("#tdModificarBotonEliminarMaterial" + lastIndex).attr("id", "tdModificarBotonEliminarMaterial" + insumoElegido);
                        $("#divModificarBotonEliminarMaterial" + lastIndex).attr("id", "divModificarBotonEliminarMaterial" + insumoElegido);
                        $("#botonModificarEliminarMaterial" + lastIndex)
                            .attr("id", "botonModificarEliminarMaterial" + insumoElegido)
                            .attr("onclick", "quitarCamposModificar(" + insumoElegido + ")");
                    }
                }

                if (arrayCamposModificar.length > 1) {
                    arrayCamposModificar.pop();
                }

                calcularPrecioModificar("1" + arrayCamposModificar.length);
            }

            //Mostrar/Ocultar ventana de modificar cliente
            function mostrarModificarCliente() {

                $('#seccionModificarCliente').transition('fade');


                if ($('#checkboxCliente').prop('checked')){

                    $('.listaClientes').addClass("disabled");

                    $('.obligatorio').attr("required", true);

                    $('#modificarBuscarCliente').attr("required", false);

                    $('#modificarNombre').attr("required", false);

                    $('#modificarTelefono').attr("required", false);

                    document.getElementById("checkboxClienteOculto").value = 1;

                }

                else {

                    $('.listaClientes').removeClass("disabled");

                    $('.obligatorio').attr("required", false);

                    $('#modificarBuscarCliente').attr("required", true);

                    $('#modificarNombre').attr("required", true);

                    $('#modificarTelefono').attr("required", true);

                    document.getElementById("checkboxClienteOculto").value = 0;
                }
            }

            //Calculamos los precios
            function calcularPrecioModificar(tipoCalculo) {

                //var adelantoODT = document.getElementById("modificarBCAdelanto").value;
                var porcentajeIVA = document.getElementById("modificarIVA").value;
                var descuentoODT = document.getElementById("modificarBCDescuento").value;
                var valorDolarHoy = '<?php echo json_decode($valorDolar); ?>';
                var totalODT = 0;

                //Recorremos cada fila de la tabla
                for (var i = 0; i < arrayCamposModificar.length; i++) {

                    //Traemos el insumo elegido
                    var insumoID = document.getElementById("selectModificarInsumo" + i).value;
                    var cantidad = document.getElementById("modificarCantidad" + i).value;
                    var largo = document.getElementById("modificarMedida_" + i + "_0").value;
                    var ancho = document.getElementById("modificarMedida_" + i + "_1").value;
                    var superficie = largo * ancho;
                    var precio = 0;
                    var precioOriginal = 0;
                    var tipoMoneda = 0;

                    //Recorremos todos los insumos
                    @foreach($insumos as $insumo)

                    //Guardamos los campos de la BDD
                    var insumoID_BDD = '<?php echo json_decode($insumo->ID_Producto); ?>';

                    /*
                     var tipoLista = document.getElementById("selectModificarLista" + i).value;
                     var insumoPrecio_BDD = 0;

                     switch(tipoLista) {
                     case "1":
                     insumoPrecio_BDD = '<?php echo json_decode($insumo->precio1); ?>';

                     break;

                     case "2":
                     insumoPrecio_BDD = '<?php echo json_decode($insumo->precio2); ?>';

                     break;

                     case "3":
                     insumoPrecio_BDD = '<?php echo json_decode($insumo->precio3); ?>';

                     break;
                     }
                     */

                    var insumoPrecio_BDD = '<?php echo json_decode($insumo->precio1); ?>';

                    //Si coincide el insumo ingresado con el de la BDD
                    if (insumoID == insumoID_BDD){

                        tipoMoneda = '<?php echo json_decode($insumo->tipoMoneda); ?>';

                        precio = insumoPrecio_BDD;
                        precioOriginal = insumoPrecio_BDD;
                    }

                    @endforeach

                    if (tipoCalculo == "1" + i || tipoCalculo == "2" + i || tipoCalculo == "3" + i || tipoCalculo == "4" + i || tipoCalculo == "5" + i){

                        if (tipoCalculo == "1" + i){

                            if (tipoMoneda == 1){
                                precio = precio*valorDolarHoy;
                            }

                            var M2 = (superficie * cantidad).toFixed(2);
                            var precioUnitario = superficie * precio;
                            //var precioCantidad = precioUnitario * cantidad;
                            var precioCantidad = M2 * precio;
                            var porcentajeDescuentoUnitario = document.getElementById("selectModificarCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);

                            document.getElementById("modificarSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("modificarM2" + i).value = parseFloat(M2).toFixed(2);
                            document.getElementById("modificarPrecioM2_" + i).value = parseFloat(precio).toFixed(2);
                            document.getElementById("modificarPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("modificarPrecioUnitarioOriginal" + i).value = precioOriginal;
                            document.getElementById("modificarPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelModificarPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputModificarTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);


                            //var totalIVA = (total * porcentajeIVAItem/100) + total;
                            //totalIVA = totalIVA - (totalIVA * porcentajeDescuentoUnitario/100);
                        }

                        if (tipoCalculo == "2" + i){

                            precio = document.getElementById("modificarPrecioUnitarioOriginal" + i).value;

                            if (tipoMoneda == 1){
                                precio = precio*valorDolarHoy;
                            }

                            var M2 = (superficie * cantidad).toFixed(2);
                            var precioUnitario = superficie * precio;
                            //var precioCantidad = precioUnitario * cantidad;
                            var precioCantidad = M2 * precio;
                            var porcentajeDescuentoUnitario = document.getElementById("selectModificarCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);


                            document.getElementById("modificarSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("modificarM2" + i).value = parseFloat(M2).toFixed(2);
                            document.getElementById("modificarPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("modificarPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelModificarPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputModificarTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);


                            //document.getElementById("modificarPrecioUnitarioOriginal" + i).value = precioOriginal;
                            //var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                            //var totalIVA = (total * porcentajeIVAItem/100) + total;
                            //totalIVA = totalIVA - (totalIVA * porcentajeDescuentoUnitario/100);
                        }

                        if (tipoCalculo == "3" + i){

                            if (tipoMoneda == 1){
                                precio = precio*valorDolarHoy;
                            }

                            var M2 = document.getElementById("modificarM2" + i).value;
                            //var precioCantidad = precioUnitario * cantidad;
                            var precioCantidad = M2 * precio;
                            var precioUnitario = precioCantidad/cantidad;
                            var porcentajeDescuentoUnitario = document.getElementById("selectModificarCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);

                            document.getElementById("modificarSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("modificarPrecioM2_" + i).value = parseFloat(precio).toFixed(2);
                            document.getElementById("modificarPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("modificarPrecioUnitarioOriginal" + i).value = precioOriginal;
                            document.getElementById("modificarPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelModificarPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputModificarTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);
                        }


                        if (tipoCalculo == "4" + i){

                            precio = document.getElementById("modificarPrecioUnitario" + i).value;
                            var M2 = (superficie * cantidad).toFixed(2);
                            var precioCantidad = precio * cantidad;
                            var porcentajeDescuentoUnitario = document.getElementById("selectModificarCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);

                            document.getElementById("modificarSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("modificarM2" + i).value = parseFloat(M2).toFixed(2);
                            document.getElementById("modificarPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelModificarPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputModificarTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);
                        }


                        if (tipoCalculo == "5" + i){

                            var M2 = document.getElementById("modificarM2" + i).value;
                            var precioM2 = document.getElementById("modificarPrecioM2_" + i).value;
                            var precioUnitario = precioM2 * M2 / cantidad;
                            var precioCantidad = precioUnitario * cantidad;
                            var porcentajeDescuentoUnitario = document.getElementById("selectModificarCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);



                            document.getElementById("modificarPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("modificarPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelModificarPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputModificarTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);
                        }
                    }

                    else {

                        /*
                         if (tipoMoneda == 1){
                         precio = precio*valorDolarHoy;
                         }
                         */

                        //precio = document.getElementById("modificarPrecioUnitario" + i).value;
                        //var M2 = superficie * cantidad;
                        //var precioUnitario = superficie * precio;
                        //var precioCantidad = precio * cantidad;
                        var precioCantidad = document.getElementById("modificarPrecioCantidad" + i).value;
                        var porcentajeDescuentoUnitario = document.getElementById("selectModificarCampoDescuentoUnitario" + i).value;
                        var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                        var total = parseFloat(precioCantidad) - parseFloat(precioCantidad) * (parseFloat(porcentajeDescuentoUnitario) /100);
                        total = total + (total * porcentajeIVAItem / 100);


                        //document.getElementById("modificarM2" + i).value = parseFloat(M2).toFixed(2);
                        //document.getElementById("modificarPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                        document.getElementById("modificarSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                        document.getElementById("inputModificarTotal" + i).value = total.toFixed(2);
                        document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);


                        //var porcentajeIVAItem = document.getElementById("selectModificarCampoIVA" + i).value;
                        //var totalIVA = (total * porcentajeIVAItem/100) + total;
                        //totalIVA = totalIVA - (totalIVA * porcentajeDescuentoUnitario/100);
                    }

                    //console.log(document.getElementById("selectModificarCampoIVA" + i).value);

                    //totalODT = parseFloat(totalODT) + parseFloat(totalIVA);



                    if (tipoMoneda == 1){
                        document.getElementById("labelModificarMonedaOriginal" + i).innerHTML = "U$";
                    }
                    else {
                        document.getElementById("labelModificarMonedaOriginal" + i).innerHTML = "$";
                    }


                    totalODT = totalODT + total;
                }

                //totalODT = (totalODT * porcentajeIVA/100) + totalODT;

                //var restoODT = parseFloat(totalODT) - parseFloat(descuentoODT) - parseFloat(adelantoODT);
                //var restoODT = parseFloat(totalODT) - parseFloat(adelantoODT);
                //var descuentoNominal = parseFloat(restoODT)* parseFloat(descuentoODT)/100;
                //restoODT = parseFloat(restoODT) - parseFloat(descuentoNominal);
                //var totalODTOriginal = totalODT;
                totalODT = parseFloat(totalODT) - (parseFloat(totalODT)*(parseFloat(descuentoODT)/100));
                totalODT = parseFloat(totalODT) + (parseFloat(totalODT)*(parseFloat(porcentajeIVA)/100));

                //document.getElementById("modificarBCAdelanto").max = parseFloat(totalODT - 0.01).toFixed(2);
                //document.getElementById("modificarBCDescuento").max = (parseFloat(totalODTOriginal) - parseFloat(adelantoODT)).toFixed(2);
                //document.getElementById("modificarBCResto").innerHTML = formatoVista(restoODT);
                //document.getElementById("inputModificarBCResto").value = restoODT.toFixed(2);
                document.getElementById("modificarBCTotal").innerHTML = formatoVistaEntero(totalODT);
                document.getElementById("inputModificarBCTotal").value = totalODT.toFixed(0);
            }

            //Cargamos los datos de los clientes
            function cargarDatosClienteModificar(){

                var clienteIDElegido = document.getElementById('modificarBuscarCliente').value;

                        @foreach($clientes as $cliente)

                var clienteID = '<?php echo $cliente->ID_Cliente; ?>';

                if (clienteID == clienteIDElegido){

                    var telefono = '<?php echo $cliente->telefono; ?>';
                    var nombre = '<?php echo $cliente->nombre ?>';
                    var domicilio = '<?php echo $cliente->domicilio; ?>';

                    document.getElementById('modificarNombre').value = nombre;
                    document.getElementById('modificarDomicilio').value = domicilio;
                    document.getElementById('modificarTelefono').value = telefono;
                }

                @endforeach
            }

            //Traemos la boleta elegido
            function cargarBoletaElegida(boletaElegida) {

                        @foreach($datosBoletas as $datosBoleta)

                var numBoletaVenta = "<?php echo $datosBoleta->numBoletaVenta ?>";

                if (numBoletaVenta == boletaElegida){

                    var FK_ID_Producto = "<?php echo $datosBoleta->FK_ID_Producto ?>";
                    var medidas = "<?php echo $datosBoleta->medidas ?>";
                    var ancho = "<?php echo $datosBoleta->ancho ?>";
                    var m2 = "<?php echo $datosBoleta->m2 ?>";
                    var precio = "<?php echo $datosBoleta->precio ?>";
                    var precioOriginal = "<?php echo $datosBoleta->precioOriginal ?>";
                    var materialesCant = "<?php echo $datosBoleta->materialesCant ?>";
                    var cliente = "<?php echo $datosBoleta->FK_ID_Cliente ?>";
                    var fecha = "<?php echo $datosBoleta->fecha ?>";
                    var operario = "<?php echo $datosBoleta->operario ?>";
                    var descuento = "<?php echo $datosBoleta->descuento ?>";
                    var total = "<?php echo $datosBoleta->total ?>";
                    var porcentajeIVA = "<?php echo $datosBoleta->porcentajeIVA ?>";
                    var tipoIVA = "<?php echo $datosBoleta->tipoIVA ?>";
                    var descuentoUnitario = "<?php echo $datosBoleta->descuentoUnitario?>";
                    //var tipoLista = "<?php echo $datosBoleta->tipoLista ?>";
                    //var numFactura = "<?php echo $datosBoleta->numFactura ?>";
                    //var adelanto = "<?php echo $datosBoleta->adelanto ?>";
                    //var resto = "<?php echo $datosBoleta->resto ?>";

                    medidas = medidas.split("x");
                    var largo = medidas[0];
                    var alto = medidas[1];


                    arrayBoletasVentaModificar.push([FK_ID_Producto, largo, alto, ancho, m2, precio, precioOriginal, materialesCant, descuentoUnitario, tipoIVA, numBoletaVenta, cliente, fecha, operario, descuento, porcentajeIVA, total]);
                }

                        @endforeach


                var clienteFinal = arrayBoletasVentaModificar[0][11];
                var fechaFinal = arrayBoletasVentaModificar[0][12];



                $('#modificarBuscarCliente').dropdown('set selected', clienteFinal);
                document.getElementById("modificarFecha").value = fechaFinal;
                document.getElementById("modificarOperario").value = arrayBoletasVentaModificar[0][13];
                document.getElementById("modificarBCDescuento").value = (arrayBoletasVentaModificar[0][14]);
                $('#modificarIVA').dropdown('set selected', arrayBoletasVentaModificar[0][15]);
                //document.getElementById("modificarNumFactura").value = arrayBoletasVentaModificar[0][6];
                //document.getElementById("modificarBCAdelanto").value = arrayBoletasVentaModificar[0][9];

                for (var i = 0; i < arrayBoletasVentaModificar.length; i++){

                    agregarCamposModificar(arrayBoletasVentaModificar[i]);
                }
            }

        </script>
    </head>
    <body>
        <!--Creamos un modal-->
        <div id="modalModificarBoletaVenta" class="ui modal fullscreen transition scrolling">
            <!--Creamos un encabezado para el modal-->
            <div class="ui dividing header"><h1>Modificar Boleta</h1></div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="scrolling content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un encabezado-->
                    <div class="ui blue dividing header">Datos Generales</div>
                    <!--Creamos un formulario-->
                    <form id="form_boleta_modificar" class="ui form" method="post" action="{{ route('boletasVenta.update', $varVacia) }}">
                    @method('PATCH')
                    @csrf
                    <!--Creamos un input oculto para evitar que se cierre el modal-->
                        <input hidden id="modificarCerrarModal" name="modificarCerrarModal" type="number" min="1" >

                        <!--Creamos un input oculto para guardar el numero de boleta elegida-->
                        <input hidden id="modificarNumElegido" name="modificarNumElegido" type="number" required>

                        <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="four fields">
                            <div class="field">
                                <div class="ui grid">
                                    <div class="four wide column">
                                        <label style="font-weight: bold;">Cliente* </label>
                                    </div>
                                    <div class="twelve wide column">
                                        <div class="ui checkbox">
                                            <input hidden type="text" name="clienteNuevo" id="checkboxClienteOculto" value="0">
                                            <input type="checkbox" id="checkboxCliente" onchange="mostrarModificarCliente()">
                                            <label style="color: #0052ff;">¿Nuevo Cliente?</label>
                                        </div>
                                    </div>
                                </div>
                                <select name="modificarBuscarCliente" id="modificarBuscarCliente" class="ui selection search dropdown listaClientes" onchange="cargarDatosClienteModificar()" required>
                                    <i class="dropdown icon"></i>
                                    <option value="">Cliente</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{$cliente->ID_Cliente}}"> {{$cliente->nombre}} - {{$cliente->correo}} - {{$cliente->domicilio}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Nombre*</label>
                                <div class="ui input listaClientes">
                                    <input id="modificarNombre" name="modificarNombre" placeholder="Nombre" type="text" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Teléfono*</label>
                                <div class="ui input listaClientes">
                                    <input id="modificarTelefono" name="modificarTelefono" placeholder="Teléfono" type="text" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Domicilio</label>
                                <div class="ui input listaClientes">
                                    <input id="modificarDomicilio" name="modificarDomicilio" placeholder="Domicilio" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="three fields">
                            <div class="field" hidden>
                                <label>Num. Factura</label>
                                <div class="ui input">
                                    <input id="modificarNumFactura" name="modificarNumFactura" placeholder="Num. Factura" type="text">
                                </div>
                            </div>
                            <div class="field">
                                <label>Operario</label>
                                <div class="ui input">
                                    <input id="modificarOperario" name="modificarOperario" placeholder="Operario" value="{{session()->get('usuario')}}" type="text">
                                </div>
                            </div>

                            <div class="field fluid">
                                <label>Fecha*</label>
                                <div class="ui input left icon">
                                    <i class="calendar icon"></i>
                                    <input id="modificarFecha" name="modificarFecha" type="date" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>

                            <div class="field">
                                <label>Agregar IVA</label>
                                <select name="modificarIVA" id="modificarIVA" onchange="calcularPrecioModificar()" class="ui selection search dropdown">
                                    <i class="dropdown icon"></i>
                                    <option value="0">0%</option>
                                    <option value="10.5">10,5%</option>
                                    <option value="21">21%</option>
                                </select>
                            </div>
                        </div>


                        <div hidden id="seccionModificarCliente">

                            <div class="ui blue dividing header">Modificar Cliente</div>

                            <div class="three fields">
                                <div class="field">
                                    <label>Nombre*</label>
                                    <div class="ui input">
                                        <input id="modificarClienteNombre" class="obligatorio" name="modificarClienteNombre" type="text" placeholder="Nombre">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Teléfono*</label>
                                    <div class="ui input">
                                        <input id="modificarClienteTelefono" class="obligatorio" name="modificarClienteTelefono" type="text" placeholder="Teléfono">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Cuit</label>
                                    <div class="ui input">
                                        <input id="modificarClienteCuit" name="modificarClienteCuit" type="number" placeholder="Cuit">
                                    </div>
                                </div>
                            </div>

                            <div class="two fields">
                                <div class="field">
                                    <label>Domicilio</label>
                                    <div class="ui input">
                                        <input id="modificarClienteDomicilio" name="modificarClienteDomicilio" type="text" placeholder="Domicilio">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Correo</label>
                                    <div class="ui input">
                                        <input id="modificarClienteCorreo" name="modificarClienteCorreo" type="text" placeholder="Correo">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!--Creamos un subtitulo-->
                        <div class="ui blue dividing header">Boleta de Venta Material</div>

                        <!--Creamos la tabla con los parametros deseados-->
                        <table class="ui striped selectable celled table compact">
                            <!--Creamos el encabezado-->
                            <thead>
                            <tr>
                                <th class="two wide">Material</th>
                                <th class="two wide">Largo/Alto</th>
                                <th class="one wide">Ancho</th>
                                <!--<th class="one wide">Superficie</th>-->
                                <th class="one wide">Cantidad</th>
                                <th class="one wide">M2</th>
                                <!--<th class="two wide">Lista Precio</th>-->
                                <!--<th class="two wide">Precio Orginal</th>-->
                                <th class="two wide">Precio M2</th>
                                <!--<th class="two wide">Precio Superficie</th>-->
                                <th class="two wide">Precio Cant.</th>
                                <!--<th class="one wide">Agregar IVA</th>-->
                                <th class="one wide">Descuento</th>
                                <th class="one wide">IVA</th>
                                <th class="two wide">Subtotal</th>
                                <th class="one wide"></th>
                            </tr>
                            </thead>
                            <!--Creamos el cuerpo de la tabla-->
                            <tbody id="contenidoModificarTablaInsumo">

                            </tbody>
                            <!--Creamos el pie de la tabla-->
                            <tfoot>
                            <tr>
                                <th colspan="11">
                                    <!--Mostramos el Modal para modificar boletas-->
                                    <button form="" class="ui blue button" onclick="agregarCamposModificar()">Agregar Material</button>
                                    <button form="" class="ui orange button" onclick="quitarCamposModificar()">Quitar Material</button>
                                </th>
                            </tr>
                            </tfoot>
                        </table>

                        <!--Creamos un subtitulo-->
                        <div class="ui blue dividing header">Total</div>

                        <div class="field">
                            <div hidden class="field fluid">
                                <label>Seña*</label>
                                <div class="ui input">
                                    <input id="modificarBCAdelanto" name="modificarBCAdelanto" value="0" oninput="calcularPrecioModificar()" type="number" min="0" step="0.01">
                                </div>
                            </div>
                            <div hidden class="field fluid">
                                <label>Descuento</label>
                                <div class="ui labeled input">
                                    <label for="amount" class="ui label green basic">%</label>
                                    <input hidden id="modificarBCDescuento" name="modificarBCDescuento" oninput="calcularPrecioModificar()" type="number" min="0" step="0.01" value="0" required>
                                </div>
                            </div>
                            <div hidden class="field fluid">
                                <label>Resto</label>
                                <div class="ui big fluid label">
                                    <label id="modificarBCResto"></label><i>$</i>
                                    <input hidden id="inputModificarBCResto" name="inputModificarBCResto" type="number" min="0" step="0.01">
                                </div>
                            </div>
                            <div class="ui right labeled field  fluid">
                                <label>Total</label>
                                <div class="ui big fluid label">
                                    <label id="modificarBCTotal" name="modificarBCTotal"></label><i>$</i>
                                    <input hidden id="inputModificarBCTotal" name="inputModificarBCTotal" type="number" min="0.01" step="0.01" required>
                                </div>
                            </div>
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
                    <p hidden id="advertenciaCampoModificar">Es obligatorio completar los campos que posean un asterisco.</p>
                    <p hidden id="advertenciaDescuentoModificar">El descuento no puede ser mayor o igual al total.</p>
                    <p hidden id="advertenciaTotalModificar">La seña no puede ser menor a 0,01 ni igual o mayor al total.</p>
                </div>

            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" name="guardarBoletaVenta" form="form_boleta_modificar" value="guardar" onclick="">Guardar</button>
                <button class="ui approve button blue" name="guardarBoletaVenta" form="form_boleta_modificar" value="mostrar" onclick="">Guardar y Abrir</button>
            </div>
        </div>
    </body>
</html>