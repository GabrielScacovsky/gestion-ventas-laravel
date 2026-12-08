<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">
            //Creamos el array para agregar los campos a la tabla
            var arrayCampos = [];

            function crearBoletaVenta(){

                $('#mensajeErrorCrear').addClass("hidden");
                $('#advertenciaTotalCrear').hide();
                $('#advertenciaDescuentoCrear').hide();
                $('#advertenciaCampoCrear').hide();

                //Al hacer click en el boton de guardar
                $('#modalCrearBoletaVenta').modal({

                    onApprove : function() {
                        var crearBuscarCliente = document.getElementById("crearBuscarCliente").value;
                        var crearFecha = document.getElementById("crearFecha").value;
                        var crearNombre = document.getElementById('crearNombre').value;
                        var crearTelefono = document.getElementById('crearTelefono').value;
                        var crearClienteNombre = document.getElementById("crearClienteNombre").value;
                        var crearClienteTelefono = document.getElementById("crearClienteTelefono").value;
                        var checkboxClienteOculto = document.getElementById("checkboxClienteOculto").value;

                        var crearBCAdelanto = document.getElementById("crearBCAdelanto").value;
                        var crearBCDescuento = document.getElementById("crearBCDescuento");
                        var crearBCResto = document.getElementById("crearBCResto").innerHTML;
                        var crearBCTotal = document.getElementById("crearBCTotal").innerHTML;

                        document.getElementById("crearCerrarModal").value = 1;
                        var cerrarModal = true;
                        var resto = crearBCResto.replace(',', '.');


                        //Si el campo no cumple los requisitos
                        //if (parseFloat(crearBCAdelanto) < 0 || parseFloat(resto) <= 0 || parseFloat(crearBCDescuento.value) > parseFloat(crearBCDescuento.max)){
                        if (parseFloat(crearBCAdelanto) < 0 || parseFloat(resto) <= 0){

                            cerrarModal = false;
                            document.getElementById("crearCerrarModal").value = 0;
                            //Muestra el mensaje de error
                            $('#mensajeErrorCrear').removeClass("hidden");
                            $('#advertenciaTotalCrear').show();
                            $('#advertenciaDescuentoCrear').show();
                        }


                        //Si elegimos un cliente ya creado
                        //if ($('#checkboxcheckboxCliente').prop('checked', false)){
                        if (checkboxClienteOculto == 0){

                            //Si los campos requeridos están vacios
                            if (crearBuscarCliente == "" || crearFecha == "" || crearNombre == "" || crearTelefono == ""){
                                cerrarModal = false;
                                //Muestra el mensaje de error
                                $('#mensajeErrorCrear').removeClass("hidden");
                                $('#advertenciaCampoCrear').show();
                            }
                        }

                        //if ($('#checkboxcheckboxCliente').prop('checked', true)){
                        if (checkboxClienteOculto == 1){

                            //Si los campos requeridos están vacios
                            if (crearFecha == "" || crearClienteNombre == "" || crearClienteTelefono == ""){
                                cerrarModal = false;
                                //Muestra el mensaje de error
                                $('#mensajeErrorCrear').removeClass("hidden");
                                $('#advertenciaCampoCrear').show();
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
                if (arrayCampos == ""){
                    //Creamos por defecto unos campos en la tabla
                    agregarCamposCrear();
                    //calcularPrecioCrear();
                }
            }

            //Agregamos los campos a la tabla
            function agregarCamposCrear() {

                //Creamos una variable para establecer los valores en el array donde se guardan los datos de los materiales
                var primeraPosicionArray = arrayCampos.length;

                //Llenamos el array
                arrayCampos.push([primeraPosicionArray]);

                //Agrego una fila a la tabla ubicada en "#contenidoCrearTablaInsumo"
                trCrearInsumo = '<tr class="trCrearInsumo" id="trCrearInsumo' + primeraPosicionArray + '"></tr>';
                $("#contenidoCrearTablaInsumo").append(trCrearInsumo);

                //Creamos una columna en la cual insertaremos todos los insumos
                tdCrearInsumo = '<td class="tdCrear" id="tdCrearInsumo' + primeraPosicionArray + '"></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(tdCrearInsumo);

                //Insertamos los materiales a la columna
                campoMaterial = '<div id="campoCrearInsumo' + primeraPosicionArray + '" > ' +
                    '<select id="selectCrearInsumo' + primeraPosicionArray + '" name="selectCrearInsumo[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioCrear(1' + primeraPosicionArray + ')" required>' +

                    '@foreach($insumos as $insumo)' +

                    '<option value="' + {{$insumo->ID_Producto}} + '" >' + "{{$insumo->nombre}} - " + "{{$insumo->modelo}}" +  '</option>' +

                    '@endforeach' +

                    '</select></div>';

                $("#tdCrearInsumo" + primeraPosicionArray).append(campoMaterial);

                //Creamos una columna en la cual insertaremos todas las medidas
                tdCrearMedida = '<td class="tdCrear" id="tdCrearMedida' + primeraPosicionArray + '"><div style="margin: 0" id="divCrearMedida_' + primeraPosicionArray + '_0" class="ui two fields"></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(tdCrearMedida);

                //Insertamos las medidas a la columna
                medida = '<input class="ui field" id="crearMedida_' + primeraPosicionArray + '_0" name="crearMedidaLargo[]" oninput="calcularPrecioCrear(1' + primeraPosicionArray + ')" value="0.01" type="number" min="0.01" step="0.01" required /><label>X</label>';
                $("#divCrearMedida_" + primeraPosicionArray + "_0").append(medida);

                medida2 = '<input class="ui field" id="crearMedida_' + primeraPosicionArray + '_1" name="crearMedidaAlto[]" oninput="calcularPrecioCrear(1' + primeraPosicionArray + ')" value="0.01" type="number" min="0.01" step="0.01" required />';
                $("#divCrearMedida_" + primeraPosicionArray + "_0").append(medida2);

                medida3 = '<td><input class="ui field" id="crearMedida_' + primeraPosicionArray + '_2" name="crearMedidaAncho[]" oninput="" value="0" type="number" min="0" step="0.01" /></input></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(medida3);

                //Insertamos las superficies a la columna
                superficie = '<td hidden><input class="ui field" id="crearSuperficie' + primeraPosicionArray + '" name="crearSuperficie[]" oninput="calcularPrecioCrear()" value="0" type="number" min="0" step="0.01" /></input></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(superficie);

                //Insertamos las cantidades a la columna
                cantidad = '<td><input class="ui field" id="crearCantidad' + primeraPosicionArray + '" name="crearCantidad[]" oninput="calcularPrecioCrear(1' + primeraPosicionArray + ')" value="1" type="number" min="1" step="1" /></input></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(cantidad);

                //Insertamos la lista de precios
                /*
                 campoLista = '<td><div id="campoCrearLista' + primeraPosicionArray + '" > ' +
                 '<select id="selectCrearLista' + primeraPosicionArray + '" name="selectCrearLista[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioCrear(1' + primeraPosicionArray + ')" required>' +
                 '<option value="1">Lista 1</option>' +
                 '<option value="2">Lista 2</option>' +
                 '<option value="3">Lista 3</option>' +
                 '</select></div></td>';
                 $("#trCrearInsumo" + primeraPosicionArray).append(campoLista);
                 */

                //Insertamos los M2 a la columna
                M2 = '<td><input class="ui field" id="crearM2' + primeraPosicionArray + '" name="crearM2[]" oninput="calcularPrecioCrear(3' + primeraPosicionArray + ')" value="0" type="number" min="0.01" step="0.01" /></input></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(M2);

                precioUnitarioOriginal = '<td hidden><div class="ui labeled input fluid"><div id="labelCrearMonedaOriginal' + primeraPosicionArray + '" class="ui label green basic">U$</div><input class="ui field" id="crearPrecioUnitarioOriginal' + primeraPosicionArray + '" name="crearPrecioUnitarioOriginal[]" oninput="calcularPrecioCrear(2' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(precioUnitarioOriginal);

                precioM2 = '<td><div class="ui labeled input fluid"><div class="ui label green basic">$</div><input class="ui field" id="crearPrecioM2_' + primeraPosicionArray + '" name="crearPrecioM2[]" oninput="calcularPrecioCrear(5' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(precioM2);

                precioUnitario = '<td hidden><div class="ui labeled input fluid"><div class="ui label green basic">$</div><input class="ui field" id="crearPrecioUnitario' + primeraPosicionArray + '" name="crearPrecioUnitario[]" oninput="calcularPrecioCrear(4' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(precioUnitario);

                precioCantidad = '<td><div class="ui label fluid"><div class="ui field" id="labelCrearPrecioCantidad' + primeraPosicionArray + '"></div></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(precioCantidad);

                precioCantidadOculto = '<td hidden><div class="ui labeled input disabled fluid"><div class="ui label green basic">$</div><input class="ui field" id="crearPrecioCantidad' + primeraPosicionArray + '" name="crearPrecioCantidad[]" oninput="calcularPrecioCrear(6' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(precioCantidadOculto);

                //descuentoUnitario = '<td><div class="ui labeled right input fluid"><input class="ui field" id="crearDescuentoUnitario' + primeraPosicionArray + '" name="crearDescuentoUnitario[]" oninput="calcularPrecioCrear()" value="0" type="number" min="0" step="0.01"/><div class="ui basic label">%</div></div></td>';
                //$("#trCrearInsumo" + primeraPosicionArray).append(descuentoUnitario);

                //Insertamos los posibles IVAs
                descuentoUnitario = '<td><div id="campoCrearDescuentoUnitario' + primeraPosicionArray + '" > ' +
                    '<select id="selectCrearCampoDescuentoUnitario' + primeraPosicionArray + '" name="selectCrearCampoDescuentoUnitario[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioCrear()" required>' +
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
                $("#trCrearInsumo" + primeraPosicionArray).append(descuentoUnitario);

                //Insertamos los posibles IVAs
                campoIVA = '<td><div id="campoCrearIVA' + primeraPosicionArray + '" > ' +
                    '<select id="selectCrearCampoIVA' + primeraPosicionArray + '" name="selectCrearCampoIVA[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioCrear()" required>' +
                    '<option value="0">0%</option>' +
                    '<option value="10.5">10,5%</option>' +
                    '<option value="21">21%</option>' +
                    '</select></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(campoIVA);

                //Creamos una columna en la cual insertaremos la lista de precios
                tdCrearPrecioTotal = '<td class="tdCrear" id="tdCrearPrecioTotal' + primeraPosicionArray + '"></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(tdCrearPrecioTotal);

                //Insertamos los totales a la columna
                total = '<div class="ui label fluid"><div class="ui field" id="labelCrearTotal' + primeraPosicionArray + '"></div></div>';
                $("#tdCrearPrecioTotal" + primeraPosicionArray).append(total);

                totalOculto = '<div class="ui labeled input disabled fluid"><div hidden class="ui hidden label green basic">$</div><input hidden class="ui field" id="inputCrearTotal' + primeraPosicionArray + '" name="inputCrearTotal[]" oninput="calcularPrecioCrear(7' + primeraPosicionArray + ')" value="1" type="number" min="0.01" step="0.01" /></div>';
                $("#tdCrearPrecioTotal" + primeraPosicionArray).append(totalOculto);

                //Agregamos el boton para eliminar materiales
                botonEliminarMaterial = '<td id="tdCrearBotonEliminarMaterial' + primeraPosicionArray + '"><div id="divCrearBotonEliminarMaterial' + primeraPosicionArray + '" class="ui icon buttons fluid"><button id="botonCrearEliminarMaterial' + primeraPosicionArray + '" form="" class="ui icon button" onclick="quitarCamposCrear(' + primeraPosicionArray + '), calcularPrecioCrear(0)";><i class="close alternate icon"></i></div></td>';
                $("#trCrearInsumo" + primeraPosicionArray).append(botonEliminarMaterial);


                //Les damos el estilo de dropdown a los nuevos campos ingresados
                $(' .ui.dropdown.tablaSelect ').dropdown({fullTextSearch: true});

                calcularPrecioCrear("1" + primeraPosicionArray);

            }


            function quitarCamposCrear(insumoElegido) {

                if (insumoElegido == null || insumoElegido == arrayCampos.length - 1) {

                    //Siempre que haya al menos una fila en la tabla
                    if (arrayCampos.length > 1) {
                        // Quitamos la fila
                        $("#trCrearInsumo" + (arrayCampos.length - 1)).remove();
                        //Quitamos el campo oculto
                        $("#crearConsultasArray_" + (arrayCampos.length - 1)).remove();
                    }
                }

                else {

                    if (arrayCampos.length > 1) {
                        // Quitamos la fila elegida
                        $("#trCrearInsumo" + insumoElegido).remove();
                        $("#crearConsultasArray_" + insumoElegido).remove();

                        const lastIndex = arrayCampos.length - 1;

                        // Fila
                        $("#trCrearInsumo" + lastIndex).attr("id", "trCrearInsumo" + insumoElegido);
                        // Insumos
                        $("#tdCrearInsumo" + lastIndex).attr("id", "tdCrearInsumo" + insumoElegido);
                        $("#campoCrearInsumo" + lastIndex).attr("id", "campoCrearInsumo" + insumoElegido);
                        $("#selectCrearInsumo" + lastIndex)
                            .attr("id", "selectCrearInsumo" + insumoElegido)
                            .attr("onchange", "calcularPrecioCrear(1" + insumoElegido + ")");
                        // Medidas
                        $("#tdCrearMedida" + lastIndex).attr("id", "tdCrearMedida" + insumoElegido);
                        $("#divCrearMedida_" + lastIndex + "_0").attr("id", "divCrearMedida_" + insumoElegido + "_0");
                        $("#crearMedida_" + lastIndex + "_0")
                            .attr("id", "crearMedida_" + insumoElegido + "_0")
                            .attr("oninput", "calcularPrecioCrear(1" + insumoElegido + ")");
                        $("#crearMedida_" + lastIndex + "_1")
                            .attr("id", "crearMedida_" + insumoElegido + "_1")
                            .attr("oninput", "calcularPrecioCrear(1" + insumoElegido + ")");
                        $("#crearMedida_" + lastIndex + "_2")
                            .attr("id", "crearMedida_" + insumoElegido + "_2");
                        $("#crearSuperficie" + lastIndex).attr("id", "crearSuperficie" + insumoElegido);
                        // Cantidad
                        $("#crearCantidad" + lastIndex)
                            .attr("id", "crearCantidad" + insumoElegido)
                            .attr("oninput", "calcularPrecioCrear(1" + insumoElegido + ")");
                        // M2
                        $("#crearM2" + lastIndex)
                            .attr("id", "crearM2" + insumoElegido)
                            .attr("oninput", "calcularPrecioCrear(3" + insumoElegido + ")");
                        // Precio Original
                        $("#labelCrearMonedaOriginal" + lastIndex).attr("id", "labelCrearMonedaOriginal" + insumoElegido);
                        $("#crearPrecioUnitarioOriginal" + lastIndex)
                            .attr("id", "crearPrecioUnitarioOriginal" + insumoElegido)
                            .attr("oninput", "calcularPrecioCrear(2" + insumoElegido + ")");
                        // Precio M2
                        $("#crearPrecioM2_" + lastIndex)
                            .attr("id", "crearPrecioM2_" + insumoElegido)
                            .attr("oninput", "calcularPrecioCrear(5" + insumoElegido + ")");
                        // Precio Cantidad
                        $("#crearPrecioUnitario" + lastIndex)
                            .attr("id", "crearPrecioUnitario" + insumoElegido)
                            .attr("oninput", "calcularPrecioCrear(4" + insumoElegido + ")");
                        $("#labelCrearPrecioCantidad" + lastIndex).attr("id", "labelCrearPrecioCantidad" + insumoElegido);
                        $("#crearPrecioCantidad" + lastIndex)
                            .attr("id", "crearPrecioCantidad" + insumoElegido)
                            .attr("oninput", "calcularPrecioCrear(6" + insumoElegido + ")");
                        // Descuento
                        $("#campoCrearDescuentoUnitario" + lastIndex).attr("id", "campoCrearDescuentoUnitario" + insumoElegido);
                        $("#selectCrearCampoDescuentoUnitario" + lastIndex)
                            .attr("id", "selectCrearCampoDescuentoUnitario" + insumoElegido)
                            .attr("onchange", "calcularPrecioCrear()");
                        // IVA
                        $("#campoCrearIVA" + lastIndex).attr("id", "campoCrearIVA" + insumoElegido);
                        $("#selectCrearCampoIVA" + lastIndex)
                            .attr("id", "selectCrearCampoIVA" + insumoElegido)
                            .attr("onchange", "calcularPrecioCrear()");
                        // SubTotal
                        $("#tdCrearPrecioTotal" + lastIndex).attr("id", "tdCrearPrecioTotal" + insumoElegido);
                        $("#labelCrearTotal" + lastIndex).attr("id", "labelCrearTotal" + insumoElegido);
                        $("#inputCrearTotal" + lastIndex)
                            .attr("id", "inputCrearTotal" + insumoElegido)
                            .attr("oninput", "calcularPrecioCrear(7" + insumoElegido + ")");
                        // Botón
                        $("#tdCrearBotonEliminarMaterial" + lastIndex).attr("id", "tdCrearBotonEliminarMaterial" + insumoElegido);
                        $("#divCrearBotonEliminarMaterial" + lastIndex).attr("id", "divCrearBotonEliminarMaterial" + insumoElegido);
                        $("#botonCrearEliminarMaterial" + lastIndex)
                            .attr("id", "botonCrearEliminarMaterial" + insumoElegido)
                            .attr("onclick", "quitarCamposCrear(" + insumoElegido + ")");
                    }
                }

                //Siempre que haya al menos una fila en la tabla
                if (arrayCampos.length > 1) {
                    //Quitamos el ultimo item del array que contiene los campos
                    arrayCampos.pop();
                }

                calcularPrecioCrear("1" + arrayCampos.length);
            }


            //Mostrar/Ocultar ventana de crear cliente
            function mostrarCrearCliente() {

                $('#seccionCrearCliente').transition('fade');


                if ($('#checkboxCliente').prop('checked')){

                    $('.listaClientes').addClass("disabled");

                    $('.obligatorio').attr("required", true);

                    $('#crearBuscarCliente').attr("required", false);

                    $('#crearNombre').attr("required", false);

                    $('#crearTelefono').attr("required", false);

                    document.getElementById("checkboxClienteOculto").value = 1;

                }

                else {

                    $('.listaClientes').removeClass("disabled");

                    $('.obligatorio').attr("required", false);

                    $('#crearBuscarCliente').attr("required", true);

                    $('#crearNombre').attr("required", true);

                    $('#crearTelefono').attr("required", true);

                    document.getElementById("checkboxClienteOculto").value = 0;
                }
            }

            //Calculamos los precios
            function calcularPrecioCrear(tipoCalculo) {

                //var adelantoODT = document.getElementById("crearBCAdelanto").value;
                var porcentajeIVA = document.getElementById("crearIVA").value;
                var descuentoODT = document.getElementById("crearBCDescuento").value;
                var valorDolarHoy = '<?php echo json_decode($valorDolar); ?>';
                var totalODT = 0;

                //Recorremos cada fila de la tabla
                for (var i = 0; i < arrayCampos.length; i++) {

                    //Traemos el insumo elegido
                    var insumoID = document.getElementById("selectCrearInsumo" + i).value;
                    var cantidad = document.getElementById("crearCantidad" + i).value;
                    var largo = document.getElementById("crearMedida_" + i + "_0").value;
                    var ancho = document.getElementById("crearMedida_" + i + "_1").value;
                    var superficie = largo * ancho;
                    var precio = 0;
                    var precioOriginal = 0;
                    var tipoMoneda = 0;

                    //Recorremos todos los insumos
                    @foreach($insumos as $insumo)

                    //Guardamos los campos de la BDD
                    var insumoID_BDD = '<?php echo json_decode($insumo->ID_Producto); ?>';

                    /*
                     var tipoLista = document.getElementById("selectCrearLista" + i).value;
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
                            var porcentajeDescuentoUnitario = document.getElementById("selectCrearCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);

                            document.getElementById("crearSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("crearM2" + i).value = parseFloat(M2).toFixed(2);
                            document.getElementById("crearPrecioM2_" + i).value = parseFloat(precio).toFixed(2);
                            document.getElementById("crearPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("crearPrecioUnitarioOriginal" + i).value = precioOriginal;
                            document.getElementById("crearPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelCrearPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputCrearTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);


                            //var totalIVA = (total * porcentajeIVAItem/100) + total;
                            //totalIVA = totalIVA - (totalIVA * porcentajeDescuentoUnitario/100);
                        }

                        if (tipoCalculo == "2" + i){

                            precio = document.getElementById("crearPrecioUnitarioOriginal" + i).value;

                            if (tipoMoneda == 1){
                                precio = precio*valorDolarHoy;
                            }

                            var M2 = (superficie * cantidad).toFixed(2);
                            var precioUnitario = superficie * precio;
                            //var precioCantidad = precioUnitario * cantidad;
                            var precioCantidad = M2 * precio;
                            var porcentajeDescuentoUnitario = document.getElementById("selectCrearCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);


                            document.getElementById("crearSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("crearM2" + i).value = parseFloat(M2).toFixed(2);
                            document.getElementById("crearPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("crearPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelCrearPrecioCantidad" + i).innerHTML = formatoVista(precioCantidad);
                            document.getElementById("inputCrearTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);


                            //document.getElementById("crearPrecioUnitarioOriginal" + i).value = precioOriginal;
                            //var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                            //var totalIVA = (total * porcentajeIVAItem/100) + total;
                            //totalIVA = totalIVA - (totalIVA * porcentajeDescuentoUnitario/100);
                        }

                        if (tipoCalculo == "3" + i){

                            if (tipoMoneda == 1){
                                precio = precio*valorDolarHoy;
                            }

                            var M2 = document.getElementById("crearM2" + i).value;
                            //var precioCantidad = precioUnitario * cantidad;
                            var precioCantidad = M2 * precio;
                            var precioUnitario = precioCantidad/cantidad;
                            var porcentajeDescuentoUnitario = document.getElementById("selectCrearCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);

                            document.getElementById("crearSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("crearPrecioM2_" + i).value = parseFloat(precio).toFixed(2);
                            document.getElementById("crearPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("crearPrecioUnitarioOriginal" + i).value = precioOriginal;
                            document.getElementById("crearPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelCrearPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputCrearTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);
                        }


                        if (tipoCalculo == "4" + i){

                            precio = document.getElementById("crearPrecioUnitario" + i).value;
                            var M2 = (superficie * cantidad).toFixed(2);
                            var precioCantidad = precio * cantidad;
                            var porcentajeDescuentoUnitario = document.getElementById("selectCrearCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);

                            document.getElementById("crearSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                            document.getElementById("crearM2" + i).value = parseFloat(M2).toFixed(2);
                            document.getElementById("crearPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelCrearPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputCrearTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);
                        }


                        if (tipoCalculo == "5" + i){

                            var M2 = document.getElementById("crearM2" + i).value;
                            var precioM2 = document.getElementById("crearPrecioM2_" + i).value;
                            var precioUnitario = precioM2 * M2 / cantidad;
                            var precioCantidad = precioUnitario * cantidad;
                            var porcentajeDescuentoUnitario = document.getElementById("selectCrearCampoDescuentoUnitario" + i).value;
                            var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                            var total = precioCantidad - precioCantidad * (porcentajeDescuentoUnitario /100);
                            total = total + (total * porcentajeIVAItem / 100);



                            document.getElementById("crearPrecioUnitario" + i).value = parseFloat(precioUnitario).toFixed(2);
                            document.getElementById("crearPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                            document.getElementById("labelCrearPrecioCantidad" + i).innerHTML = formatoVista(parseFloat(precioCantidad));
                            document.getElementById("inputCrearTotal" + i).value = total.toFixed(2);
                            document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);
                        }
                    }

                    else {

                        /*
                         if (tipoMoneda == 1){
                         precio = precio*valorDolarHoy;
                         }
                         */

                        //precio = document.getElementById("crearPrecioUnitario" + i).value;
                        //var M2 = superficie * cantidad;
                        //var precioUnitario = superficie * precio;
                        //var precioCantidad = precio * cantidad;
                        var precioCantidad = document.getElementById("crearPrecioCantidad" + i).value;
                        var porcentajeDescuentoUnitario = document.getElementById("selectCrearCampoDescuentoUnitario" + i).value;
                        var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                        var total = parseFloat(precioCantidad) - parseFloat(precioCantidad) * (parseFloat(porcentajeDescuentoUnitario) /100);
                        total = total + (total * porcentajeIVAItem / 100);


                        //document.getElementById("crearM2" + i).value = parseFloat(M2).toFixed(2);
                        //document.getElementById("crearPrecioCantidad" + i).value = parseFloat(precioCantidad).toFixed(2);
                        document.getElementById("crearSuperficie" + i).value = parseFloat(superficie).toFixed(2);
                        document.getElementById("inputCrearTotal" + i).value = total.toFixed(2);
                        document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);


                        //var porcentajeIVAItem = document.getElementById("selectCrearCampoIVA" + i).value;
                        //var totalIVA = (total * porcentajeIVAItem/100) + total;
                        //totalIVA = totalIVA - (totalIVA * porcentajeDescuentoUnitario/100);
                    }

                    //console.log(document.getElementById("selectCrearCampoIVA" + i).value);

                    //totalODT = parseFloat(totalODT) + parseFloat(totalIVA);



                    if (tipoMoneda == 1){
                        document.getElementById("labelCrearMonedaOriginal" + i).innerHTML = "U$";
                    }
                    else {
                        document.getElementById("labelCrearMonedaOriginal" + i).innerHTML = "$";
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

                //document.getElementById("crearBCAdelanto").max = parseFloat(totalODT - 0.01).toFixed(2);
                //document.getElementById("crearBCDescuento").max = (parseFloat(totalODTOriginal) - parseFloat(adelantoODT)).toFixed(2);
                //document.getElementById("crearBCResto").innerHTML = formatoVista(restoODT);
                //document.getElementById("inputCrearBCResto").value = restoODT.toFixed(2);
                document.getElementById("crearBCTotal").innerHTML = formatoVistaEntero(totalODT);
                document.getElementById("inputCrearBCTotal").value = totalODT.toFixed(0);
            }

            //Cargamos los datos de los clientes
            function cargarDatosClienteCrear(){

                var clienteIDElegido = document.getElementById('crearBuscarCliente').value;

                        @foreach($clientes as $cliente)

                var clienteID = '<?php echo $cliente->ID_Cliente; ?>';

                if (clienteID == clienteIDElegido){

                    var telefono = '<?php echo $cliente->telefono; ?>';
                    var nombre = '<?php echo $cliente->nombre ?>';
                    var domicilio = '<?php echo $cliente->domicilio; ?>';

                    document.getElementById('crearNombre').value = nombre;
                    document.getElementById('crearDomicilio').value = domicilio;
                    document.getElementById('crearTelefono').value = telefono;
                }

                @endforeach
            }

        </script>
    </head>
    <body>
        <!--Creamos un modal-->
        <div id="modalCrearBoletaVenta" class="ui modal fullscreen transition scrolling">
            <!--Creamos un encabezado para el modal-->
            <div class="ui dividing header"><h1>Crear Boleta de Venta</h1></div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="scrolling content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un encabezado-->
                    <div class="ui blue dividing header">Datos Generales</div>
                    <!--Creamos un formulario-->
                    <form id="form_boleta_venta_crear" class="ui form" method="post" action="">
                    @csrf
                    <!--Creamos un input oculto para evitar que se cierre el modal-->
                        <input hidden id="crearCerrarModal" name="crearCerrarModal" type="number" min="1" required>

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
                                            <input type="checkbox" id="checkboxCliente" onchange="mostrarCrearCliente()">
                                            <label style="color: #0052ff;">¿Nuevo Cliente?</label>
                                        </div>
                                    </div>
                                </div>
                                <select name="crearBuscarCliente" id="crearBuscarCliente" class="ui selection search dropdown listaClientes" onchange="cargarDatosClienteCrear()" required>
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
                                    <input id="crearNombre" name="crearNombre" placeholder="Nombre" type="text" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Teléfono*</label>
                                <div class="ui input listaClientes">
                                    <input id="crearTelefono" name="crearTelefono" placeholder="Teléfono" type="text" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Domicilio</label>
                                <div class="ui input listaClientes">
                                    <input id="crearDomicilio" name="crearDomicilio" placeholder="Domicilio" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="three fields">
                            <div class="field" hidden>
                                <label>Num. Factura</label>
                                <div class="ui input">
                                    <input id="crearNumFactura" name="crearNumFactura" placeholder="Num. Factura" type="text">
                                </div>
                            </div>
                            <div class="field">
                                <label>Operario</label>
                                <div class="ui input">
                                    <input id="crearOperario" name="crearOperario" placeholder="Operario" value="{{session()->get('usuario')}}" type="text">
                                </div>
                            </div>

                            <div class="field fluid">
                                <label>Fecha*</label>
                                <div class="ui input left icon">
                                    <i class="calendar icon"></i>
                                    <input id="crearFecha" name="crearFecha" type="date" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>

                            <div class="field">
                                <label>Agregar IVA</label>
                                <select name="crearIVA" id="crearIVA" onchange="calcularPrecioCrear()" class="ui selection search dropdown">
                                    <i class="dropdown icon"></i>
                                    <option value="0">0%</option>
                                    <option value="10.5">10,5%</option>
                                    <option value="21">21%</option>
                                </select>
                            </div>
                        </div>


                        <div hidden id="seccionCrearCliente">

                            <div class="ui blue dividing header">Crear Cliente</div>

                            <div class="three fields">
                                <div class="field">
                                    <label>Nombre*</label>
                                    <div class="ui input">
                                        <input id="crearClienteNombre" class="obligatorio" name="crearClienteNombre" type="text" placeholder="Nombre">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Teléfono*</label>
                                    <div class="ui input">
                                        <input id="crearClienteTelefono" class="obligatorio" name="crearClienteTelefono" type="text" placeholder="Teléfono">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Cuit</label>
                                    <div class="ui input">
                                        <input id="crearClienteCuit" name="crearClienteCuit" type="number" placeholder="Cuit">
                                    </div>
                                </div>
                            </div>

                            <div class="two fields">
                                <div class="field">
                                    <label>Domicilio</label>
                                    <div class="ui input">
                                        <input id="crearClienteDomicilio" name="crearClienteDomicilio" type="text" placeholder="Domicilio">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Correo</label>
                                    <div class="ui input">
                                        <input id="crearClienteCorreo" name="crearClienteCorreo" type="text" placeholder="Correo">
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
                            <tbody id="contenidoCrearTablaInsumo">

                            </tbody>
                            <!--Creamos el pie de la tabla-->
                            <tfoot>
                            <tr>
                                <th colspan="11">
                                    <!--Mostramos el Modal para crear boleta-->
                                    <button form="" class="ui blue button" onclick="agregarCamposCrear()">Agregar Material</button>
                                    <button form="" class="ui orange button" onclick="quitarCamposCrear()">Quitar Material</button>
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
                                    <input id="crearBCAdelanto" name="crearBCAdelanto" value="0" oninput="calcularPrecioCrear()" type="number" min="0" step="0.01" required>
                                </div>
                            </div>
                            <div hidden class="field fluid">
                                <label>Descuento</label>
                                <div class="ui labeled input">
                                    <label for="amount" class="ui label green basic">%</label>
                                    <input hidden id="crearBCDescuento" name="crearBCDescuento" oninput="calcularPrecioCrear()" type="number" min="0" step="0.01" value="0" required>
                                </div>
                            </div>
                            <div hidden class="field fluid">
                                <label>Resto</label>
                                <div class="ui big fluid label">
                                    <label id="crearBCResto" required></label><i>$</i>
                                    <input hidden id="inputCrearBCResto" name="inputCrearBCResto" type="number" min="0" step="0.01">
                                </div>
                            </div>
                            <div class="ui right labeled field  fluid">
                                <label>Total</label>
                                <div class="ui big fluid label">
                                    <label id="crearBCTotal" name="crearBCTotal" required></label><i>$</i>
                                    <input hidden id="inputCrearBCTotal" name="inputCrearBCTotal" type="number" min="0.01" step="0.01" required>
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
                    <p hidden id="advertenciaCampoCrear">Es obligatorio completar los campos que posean un asterisco.</p>
                    <p hidden id="advertenciaDescuentoCrear">El descuento no puede ser mayor o igual al total.</p>
                    <p hidden id="advertenciaTotalCrear">La seña no puede ser menor a 0,01 ni igual o mayor al total.</p>
                </div>

            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" name="guardarBoletaVenta" form="form_boleta_venta_crear" value="guardar" onclick="">Guardar</button>
                <button class="ui approve button blue" name="guardarBoletaVenta" form="form_boleta_venta_crear" value="mostrar" onclick="">Guardar y Abrir</button>
            </div>
        </div>
    </body>
</html>