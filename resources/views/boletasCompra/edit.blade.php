<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <script type="application/javascript">

        //modificamos el array para agregar los campos a la tabla
        var arrayCamposModificar = [];
        var arrayBoletasCompraModificar = [];

        function modificarBoletaCompra(boletaElegida){

            $('#mensajeErrorModificar').addClass("hidden");
            $('#advertenciaTotal').hide();
            $('#advertenciaDescuento').hide();
            $('#advertenciaCampo').hide();

            //Al hacer click en el boton de guardar
            $('#modalModificarBoletaCompra').modal({

                onApprove : function() {
                    var modificarBuscarProveedor = document.getElementById("modificarBuscarProveedor").value;
                    var modificarFecha = document.getElementById("modificarFecha").value;
                    var modificarNombre = document.getElementById('modificarNombre').value;
                    var modificarTelefono = document.getElementById('modificarTelefono').value;

                    var modificarBCAdelanto = document.getElementById("modificarBCAdelanto").value;
                    var modificarBCDescuento = document.getElementById("modificarBCDescuento");
                    var modificarBCResto = document.getElementById("modificarBCResto").innerHTML;
                    var modificarBCTotal = document.getElementById("modificarBCTotal").innerHTML;

                    document.getElementById("modificarCerrarModal").value = 1;
                    var cerrarModal = true;
                    var resto = modificarBCResto.replace(',', '.');


                    //Si el campo no cumple los requisitos
                    if (parseFloat(modificarBCAdelanto) < 0.01 || parseFloat(resto) <= 0 || parseFloat(modificarBCDescuento.value) > parseFloat(modificarBCDescuento.max)){

                        cerrarModal = false;
                        document.getElementById("modificarCerrarModal").value = 0;
                        //Muestra el mensaje de error
                        $('#advertenciaTotal').show();
                        $('#advertenciaDescuento').show();
                        $('#mensajeErrorModificar').removeClass("hidden");
                    }


                    var arrayInsumos = [];
                    var contador = 0;

                    for (var i = 0; i <= arrayCamposModificar.length-1; i++) {

                        var insumoActual = document.getElementById("selectModificarInsumo" + i).value;


                        if (arrayInsumos.includes(insumoActual)){

                            contador = contador+1;
                        }

                        arrayInsumos.push(insumoActual);

                    }

                    if (contador > 0){
                        document.getElementById("modificarCerrarModal").value = 0;
                        cerrarModal = false;
                        //Muestra el mensaje de error
                        $('#mensajeErrorModificar').removeClass("hidden");
                    }


                    //Si los campos requeridos están vacios
                    if (modificarBuscarProveedor == "" || modificarFecha == "" || modificarNombre == "" || modificarTelefono == ""){
                        cerrarModal = false;
                        //Muestra el mensaje de error
                        $('#mensajeErrorModificar').removeClass("hidden");
                        $('#advertenciaCampo').show();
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
            arrayBoletasCompraModificar = [];

            cargarBoletaElegida(boletaElegida);

            document.getElementById("modificarNumElegido").value = boletaElegida['numBoletaCompra'];
        }

        //Agregamos los campos a la tabla
        function agregarCamposModificar(insumoElegido) {

            //Creamos una variable para establecer los valores en el array donde se guardan los datos de los insumos
            var primeraPosicionArray = arrayCamposModificar.length;

            //Llenamos el array
            arrayCamposModificar.push([primeraPosicionArray]);

            //Agrego una fila a la tabla ubicada en "#contenidoModificarTablaInsumo"
            trModificarInsumo = '<tr class="trModificarInsumo" id="trModificarInsumo' + primeraPosicionArray + '"></tr>';
            $("#contenidoModificarTablaInsumo").append(trModificarInsumo);

            //Creamos una columna en la cual insertaremos todos los insumos
            tdModificarInsumo = '<td class="tdModificar" id="tdModificarInsumo' + primeraPosicionArray + '"></td>';
            $("#trModificarInsumo" + primeraPosicionArray).append(tdModificarInsumo);

            //Insertamos los insumos a la columna
            campoInsumo = '<div id="campoModificarInsumo' + primeraPosicionArray + '" > ' +
                '<select id="selectModificarInsumo' + primeraPosicionArray + '" name="selectModificarInsumo[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioModificar(1' + primeraPosicionArray + ')" required>' +

                '@foreach($insumos as $insumo)' +

                '<option value="' + {{$insumo->ID_Producto}} + '" >' + "{{$insumo->nombre}}" + '</option>' +

                '@endforeach' +

                '</select></div>';

            $("#tdModificarInsumo" + primeraPosicionArray).append(campoInsumo);

            //Insertamos las cantidades a la columna
            cantidad = '<td><input class="ui field" id="modificarCantidad' + primeraPosicionArray + '" name="modificarCantidad[]" oninput="calcularPrecioModificar(1' + primeraPosicionArray + ')" value="1" type="number" min="1" step="1" /></input></td>';
            $("#trModificarInsumo" + primeraPosicionArray).append(cantidad);

            precioUnitario = '<td><input class="ui field" id="modificarPrecioUnitario' + primeraPosicionArray + '" name="modificarPrecioUnitario[]" oninput="calcularPrecioModificar()" value="1" type="number" min="0.01" step="0.01" /></input></td>';
            $("#trModificarInsumo" + primeraPosicionArray).append(precioUnitario);

            //Creamos una columna en la cual insertaremos los precios
            tdModificarPrecioTotal = '<td class="tdModificar" id="tdModificarPrecioTotal' + primeraPosicionArray + '"></td>';
            $("#trModificarInsumo" + primeraPosicionArray).append(tdModificarPrecioTotal);

            //Insertamos los totales a la columna
            total = '<div class="ui label fluid" id="campoModificarTotal' + primeraPosicionArray + '"><label id="labelModificarTotal' + primeraPosicionArray + '">$</label></div>';
            $("#tdModificarPrecioTotal" + primeraPosicionArray).append(total);


            //Les damos el estilo de dropdown a los nuevos campos ingresados
            $(' .ui.dropdown.tablaSelect ').dropdown({fullTextSearch: true});

            calcularPrecioModificar("1" + primeraPosicionArray);


            if (insumoElegido != null){
                $('#selectModificarInsumo' + primeraPosicionArray).dropdown('set selected', insumoElegido[0]);
                document.getElementById("modificarPrecioUnitario" + primeraPosicionArray).value = insumoElegido[1];
                document.getElementById("modificarCantidad" + primeraPosicionArray).value = insumoElegido[2];
                calcularPrecioModificar();
            }
        }

        //Quitamos la ultima fila de la tabla
        function quitarCamposModificar() {

            //Siempre que haya al menos una fila en la tabla
            if(arrayCamposModificar.length > 1) {
                //Quitamos la fila
                $("#trModificarInsumo" + (arrayCamposModificar.length-1)).remove();
                //Quitamos el campo oculto
                $("#modificarConsultasArray_" + (arrayCamposModificar.length-1)).remove();
            }

            //Siempre que haya al menos una fila en la tabla
            if (arrayCamposModificar.length > 1){
                //Quitamos el ultimo item del array que contiene los campos
                arrayCamposModificar.pop();
            }

            calcularPrecioModificar("1" + arrayCamposModificar.length);
        }

        //Calculamos los precios
        function calcularPrecioModificar(tipoCalculo) {

            var adelantoODT = document.getElementById("modificarBCAdelanto").value;
            var descuentoODT = document.getElementById("modificarBCDescuento").value;
            var totalODT = 0;

            //Recorremos cada fila de la tabla
            for (var i = 0; i < arrayCamposModificar.length; i++) {

                //Traemos el insumo elegido
                var insumoID = document.getElementById("selectModificarInsumo" + i).value;
                var cantidad = document.getElementById("modificarCantidad" + i).value;
                var precio = 0;

                //Recorremos todos los insumos
                @foreach($insumos as $insumo)

                //Guardamos los campos de la BDD
                var insumoID_BDD = '<?php echo json_decode($insumo->ID_Producto); ?>';
                var insumoPrecio_BDD = '<?php echo json_decode($insumo->precio1); ?>';

                //Si coincide el insumo ingresado con el de la BDD
                if (insumoID == insumoID_BDD){
                    //Guardamos el precio del insumo
                    precio = insumoPrecio_BDD;
                }

                @endforeach

                if (tipoCalculo == "1" + i){
                    var total = cantidad * precio;
                    document.getElementById("modificarPrecioUnitario" + i).value = precio;
                    document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);
                }

                else {
                    precio = document.getElementById("modificarPrecioUnitario" + i).value;

                    var total = cantidad * precio;
                    document.getElementById("labelModificarTotal" + i).innerHTML = formatoVista(total);
                }

                totalODT = parseFloat(totalODT) + parseFloat(total);
            }

            var restoODT = parseFloat(totalODT) - parseFloat(descuentoODT) - parseFloat(adelantoODT);
            var totalODTOriginal = totalODT;
            totalODT = parseFloat(totalODT) - parseFloat(descuentoODT);

            document.getElementById("modificarBCAdelanto").max = parseFloat(totalODT - 0.01).toFixed(2);
            document.getElementById("modificarBCDescuento").max = (parseFloat(totalODTOriginal) - parseFloat(adelantoODT)).toFixed(2);
            document.getElementById("modificarBCResto").innerHTML = formatoVista(restoODT);
            document.getElementById("inputModificarBCResto").value = restoODT.toFixed(2);
            document.getElementById("modificarBCTotal").innerHTML = formatoVista(totalODT);
            document.getElementById("inputModificarBCTotal").value = totalODT.toFixed(2);
        }

        //Cargamos los datos de los proveedores
        function cargarDatosProveedorModificar(){

            var proveedorIDElegido = document.getElementById('modificarBuscarProveedor').value;

            @foreach($proveedores as $proveedor)

                var proveedorID = '<?php echo $proveedor->ID_Proveedor; ?>';

                if (proveedorID == proveedorIDElegido){

                    var telefono = '<?php echo $proveedor->telefono; ?>';
                    var nombre = '<?php echo $proveedor->nombre ?>';
                    var domicilio = '<?php echo $proveedor->domicilio; ?>';

                    document.getElementById('modificarNombre').value = nombre;
                    document.getElementById('modificarDomicilio').value = domicilio;
                    document.getElementById('modificarTelefono').value = telefono;
                }

            @endforeach
        }

        function cargarBoletaElegida(boletaElegida) {

            @foreach($datosBoletas as $datosBoleta)

                var numBoletaCompra = "<?php echo $datosBoleta->numBoletaCompra ?>";

                if (numBoletaCompra == boletaElegida['numBoletaCompra']){

                    var FK_ID_Producto = "<?php echo $datosBoleta->FK_ID_Producto ?>";
                    var precio = "<?php echo $datosBoleta->precio ?>";
                    var insumoCant = "<?php echo $datosBoleta->insumoCant ?>";
                    var proveedor = "<?php echo $datosBoleta->FK_ID_Proveedor ?>";
                    var numFactura = "<?php echo $datosBoleta->numFactura ?>";
                    var fecha = "<?php echo $datosBoleta->fecha ?>";
                    var operario = "<?php echo $datosBoleta->operario ?>";
                    var adelanto = "<?php echo $datosBoleta->adelanto ?>";
                    var descuento = "<?php echo $datosBoleta->descuento ?>";
                    var resto = "<?php echo $datosBoleta->resto ?>";
                    var total = "<?php echo $datosBoleta->total ?>";

                    arrayBoletasCompraModificar.push([FK_ID_Producto, precio, insumoCant, numBoletaCompra, proveedor, numFactura, fecha, operario, adelanto, descuento, resto, total]);
                }

            @endforeach


            //console.log(arrayBoletasCompraModificar);

            var proveedorFinal = arrayBoletasCompraModificar[0][4];
            var fechaFinal = arrayBoletasCompraModificar[0][6];

            $('#modificarBuscarProveedor').dropdown('set selected', proveedorFinal);
            document.getElementById("modificarFecha").value = fechaFinal;
            document.getElementById("modificarNumFactura").value = arrayBoletasCompraModificar[0][5];
            document.getElementById("modificarOperario").value = arrayBoletasCompraModificar[0][7];
            document.getElementById("modificarBCAdelanto").value = arrayBoletasCompraModificar[0][8];
            document.getElementById("modificarBCDescuento").value = (arrayBoletasCompraModificar[0][9]);

            for (var i = 0; i < arrayBoletasCompraModificar.length; i++){

                agregarCamposModificar(arrayBoletasCompraModificar[i]);
            }

        }

    </script>
</head>
    <body>
        <!--Creamos un modal-->
        <div id="modalModificarBoletaCompra" class="ui modal large transition scrolling">
            <!--Creamos un encabezado para el modal-->
            <div class="ui dividing header"><h1>Modificar Boleta de Compra</h1></div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="scrolling content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un encabezado-->
                    <div class="ui blue dividing header">Datos Generales</div>
                    <!--Creamos un formulario-->
                    <form id="form_boleta_compra_modificar" class="ui form" method="post" action="{{ route('boletasCompra.update', $varVacia) }}">
                    @method('PATCH')
                    @csrf
                    <!--Creamos un input oculto para evitar que se cierre el modal-->
                        <input hidden id="modificarCerrarModal" name="modificarCerrarModal" type="number" min="1" required>

                        <!--Creamos un input oculto para guardar el numero de boleta elegida-->
                        <input hidden id="modificarNumElegido" name="modificarNumElegido" type="text" required>

                        <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="four fields">
                            <div class="field">
                                <div class="ui grid">
                                    <div class="four wide column">
                                        <label style="font-weight: bold;">Proveedor*</label>
                                    </div>
                                </div>
                                <select name="modificarBuscarProveedor" id="modificarBuscarProveedor" class="ui selection search dropdown listaProveedores" onchange="cargarDatosProveedorModificar()" required>
                                    <i class="dropdown icon"></i>
                                    <option value="">Proveedor</option>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{$proveedor->ID_Proveedor}}"> {{$proveedor->nombre}} - {{$proveedor->correo}} - {{$proveedor->domicilio}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Nombre*</label>
                                <div class="ui input listaProveedores">
                                    <input id="modificarNombre" name="modificarNombre" placeholder="Nombre" type="text" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Teléfono*</label>
                                <div class="ui input listaProveedores">
                                    <input id="modificarTelefono" name="modificarTelefono" placeholder="Teléfono" type="text" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Domicilio</label>
                                <div class="ui input listaProveedores">
                                    <input id="modificarDomicilio" name="modificarDomicilio" placeholder="Domicilio" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="three fields">
                            <div class="field">
                                <label>Num. Factura</label>
                                <div class="ui input">
                                    <input id="modificarNumFactura" name="modificarNumFactura" placeholder="Num. Factura" type="text">
                                </div>
                            </div>
                            <div class="field">
                                <label>Operario</label>
                                <div class="ui input">
                                    <input id="modificarOperario" name="modificarOperario" placeholder="Operario" type="text">
                                </div>
                            </div>
                            <div class="field fluid">
                                <label>Fecha*</label>
                                <div class="ui input left icon">
                                    <i class="calendar icon"></i>
                                    <input id="modificarFecha" name="modificarFecha" type="date" value="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                        </div>


                        <!--Creamos un subtitulo-->
                        <div class="ui blue dividing header">Datos Insumos</div>

                        <!--Creamos la tabla con los parametros deseados-->
                        <table class="ui striped selectable celled table compact">
                            <!--Creamos el encabezado-->
                            <thead>
                            <tr>
                                <th class="four wide">Insumo</th>
                                <th class="four wide">Cantidad</th>
                                <th class="four wide">Precio Unitario</th>
                                <th class="four wide">Subtotal</th>
                            </tr>
                            </thead>
                            <!--Creamos el cuerpo de la tabla-->
                            <tbody id="contenidoModificarTablaInsumo">

                            </tbody>
                            <!--Creamos el pie de la tabla-->
                            <tfoot>
                            <tr>
                                <th colspan="7">
                                    <!--Mostramos el Modal para modificar boletas-->
                                    <button form="" class="ui blue button" onclick="agregarCamposModificar()">Agregar Insumos</button>
                                    <button form="" class="ui orange button" onclick="quitarCamposModificar()">Quitar Insumos</button>
                                </th>
                            </tr>
                            </tfoot>
                        </table>

                        <!--Creamos un subtitulo-->
                        <div class="ui blue dividing header">Total</div>

                        <div class="four fields">
                            <div class="field fluid">
                                <label>Seña*</label>
                                <div class="ui input">
                                    <input id="modificarBCAdelanto" name="modificarBCAdelanto" value="0.01" oninput="calcularPrecioModificar()" type="number" min="0.01" step="0.01" required>
                                </div>
                            </div>
                            <div class="field fluid">
                                <label>Descuento</label>
                                <div class="ui input">
                                    <input id="modificarBCDescuento" name="modificarBCDescuento" oninput="calcularPrecioModificar()" type="number" min="0" step="0.01" value="0" required>
                                </div>
                            </div>
                            <div class="field fluid">
                                <label>Resto</label>
                                <div class="ui big fluid label">
                                    <label id="modificarBCResto" required></label><i>$</i>
                                    <input hidden id="inputModificarBCResto" name="inputModificarBCResto" type="number" min="0.01" step="0.01" required>
                                </div>
                            </div>
                            <div class="ui right labeled field  fluid">
                                <label>Total</label>
                                <div class="ui big fluid label">
                                    <label id="modificarBCTotal" name="modificarBCTotal" required></label><i>$</i>
                                    <input hidden id="inputModificarBCTotal" name="inputModificarBCTotal" type="number" min="0.01" step="0.01" required>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>

                <!--Creamos un mensaje de error oculto-->
                <div id="mensajeErrormodificar" class="ui message negative hidden">
                    <i class="close icon"></i>
                    <!--Encabezado-->
                    <div class="header">
                        Advertencia:
                    </div>
                    <p hidden id="advertenciaCampo">Es obligatorio completar los campos que posean un asterisco.</p>
                    <p hidden id="advertenciaDescuento">El descuento no puede ser mayor o igual al total.</p>
                    <p hidden id="advertenciaTotal">La seña no puede ser menor a 0,01 ni igual o mayor al total.</p>
                </div>

            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" form="form_boleta_compra_modificar" onclick="">Guardar</button>
            </div>
        </div>
    </body>
</html>