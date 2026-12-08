<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <script type="application/javascript">

        //Creamos el array para agregar los campos a la tabla
        var arrayCampos = [];

        function crearBoletaCompra(){

            $('#mensajeErrorCrear').addClass("hidden");
            $('#advertenciaTotal').hide();
            $('#advertenciaDescuento').hide();
            $('#advertenciaCampo').hide();

            //Al hacer click en el boton de guardar
            $('#modalCrearBoletaCompra').modal({

                onApprove : function() {
                    var crearBuscarProveedor = document.getElementById("crearBuscarProveedor").value;
                    var crearFecha = document.getElementById("crearFecha").value;
                    var crearNombre = document.getElementById('crearNombre').value;
                    var crearTelefono = document.getElementById('crearTelefono').value;
                    var crearProveedorNombre = document.getElementById("crearProveedorNombre").value;
                    var crearProveedorTelefono = document.getElementById("crearProveedorTelefono").value;
                    var checkboxProveedorOculto = document.getElementById("checkboxProveedorOculto").value;

                    var crearBCAdelanto = document.getElementById("crearBCAdelanto").value;
                    var crearBCDescuento = document.getElementById("crearBCDescuento");
                    var crearBCResto = document.getElementById("crearBCResto").innerHTML;
                    var crearBCTotal = document.getElementById("crearBCTotal").innerHTML;

                    document.getElementById("crearCerrarModal").value = 1;
                    var cerrarModal = true;
                    var resto = crearBCResto.replace(',', '.');


                    //Si el campo no cumple los requisitos
                    if (parseFloat(crearBCAdelanto) < 0.01 || parseFloat(resto) <= 0 || parseFloat(crearBCDescuento.value) > parseFloat(crearBCDescuento.max)){

                        cerrarModal = false;
                        document.getElementById("crearCerrarModal").value = 0;
                        //Muestra el mensaje de error
                        $('#advertenciaTotal').show();
                        $('#advertenciaDescuento').show();
                        $('#mensajeErrorModificar').removeClass("hidden");
                    }


                    var arrayInsumos = [];
                    var contador = 0;

                    for (var i = 0; i <= arrayCampos.length-1; i++) {

                        var insumoActual = document.getElementById("selectCrearInsumo" + i).value;


                        if (arrayInsumos.includes(insumoActual)){

                            contador = contador+1;
                        }

                        arrayInsumos.push(insumoActual);

                    }

                    if (contador > 0){
                        document.getElementById("crearCerrarModal").value = 0;
                        cerrarModal = false;
                        //Muestra el mensaje de error
                        $('#mensajeErrorCrear').removeClass("hidden");
                    }



                    //Si elegimos un proveedor ya creado
                    //if ($('#checkboxcheckboxProveedor').prop('checked', false)){
                    if (checkboxProveedorOculto == 0){

                        //Si los campos requeridos están vacios
                        if (crearBuscarProveedor == "" || crearFecha == "" || crearNombre == "" || crearTelefono == ""){
                            cerrarModal = false;
                            //Muestra el mensaje de error
                            $('#mensajeErrorCrear').removeClass("hidden");
                            $('#advertenciaCampo').show();
                        }
                    }

                    //if ($('#checkboxProveedor').prop('checked', true)){
                    if (checkboxProveedorOculto == 1){

                        //Si los campos requeridos están vacios
                        if (crearFecha == "" || crearProveedorNombre == "" || crearProveedorTelefono == ""){
                            cerrarModal = false;
                            //Muestra el mensaje de error
                            $('#mensajeErrorCrear').removeClass("hidden");
                            $('#advertenciaCampo').show();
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

            //Creamos una variable para establecer los valores en el array donde se guardan los datos de los insumos
            var primeraPosicionArray = arrayCampos.length;

            //Llenamos el array
            arrayCampos.push([primeraPosicionArray]);

            //Agrego una fila a la tabla ubicada en "#contenidoCrearTablaInsumo"
            trCrearInsumo = '<tr class="trCrearInsumo" id="trCrearInsumo' + primeraPosicionArray + '"></tr>';
            $("#contenidoCrearTablaInsumo").append(trCrearInsumo);

            //Creamos una columna en la cual insertaremos todos los insumos
            tdCrearInsumo = '<td class="tdCrear" id="tdCrearInsumo' + primeraPosicionArray + '"></td>';
            $("#trCrearInsumo" + primeraPosicionArray).append(tdCrearInsumo);

            //Insertamos los insumos a la columna
            campoInsumo = '<div id="campoCrearInsumo' + primeraPosicionArray + '" > ' +
                '<select id="selectCrearInsumo' + primeraPosicionArray + '" name="selectCrearInsumo[]" class="ui selection search dropdown fluid tablaSelect" onchange="calcularPrecioCrear(1' + primeraPosicionArray + ')" required>' +

                '@foreach($insumos as $insumo)' +

                '<option value="' + {{$insumo->ID_Producto}} + '" >' + "{{$insumo->nombre}}" + '</option>' +

                '@endforeach' +

                '</select></div>';

            $("#tdCrearInsumo" + primeraPosicionArray).append(campoInsumo);

            //Insertamos las cantidades a la columna
            cantidad = '<td><input class="ui field" id="crearCantidad' + primeraPosicionArray + '" name="crearCantidad[]" oninput="calcularPrecioCrear(1' + primeraPosicionArray + ')" value="1" type="number" min="1" step="1" /></input></td>';
            $("#trCrearInsumo" + primeraPosicionArray).append(cantidad);

            precioUnitario = '<td><input class="ui field" id="crearPrecioUnitario' + primeraPosicionArray + '" name="crearPrecioUnitario[]" oninput="calcularPrecioCrear()" value="1" type="number" min="0.01" step="0.01" /></input></td>';
            $("#trCrearInsumo" + primeraPosicionArray).append(precioUnitario);

            //Creamos una columna en la cual insertaremos los precios
            tdCrearPrecioTotal = '<td class="tdCrear" id="tdCrearPrecioTotal' + primeraPosicionArray + '"></td>';
            $("#trCrearInsumo" + primeraPosicionArray).append(tdCrearPrecioTotal);

            //Insertamos los totales a la columna
            total = '<div class="ui label fluid" id="campoCrearTotal' + primeraPosicionArray + '"><label id="labelCrearTotal' + primeraPosicionArray + '">$</label></div>';
            $("#tdCrearPrecioTotal" + primeraPosicionArray).append(total);


            //Les damos el estilo de dropdown a los nuevos campos ingresados
            $(' .ui.dropdown.tablaSelect ').dropdown({fullTextSearch: true});

            calcularPrecioCrear("1" + primeraPosicionArray);
        }

        //Quitamos la ultima fila de la tabla
        function quitarCamposCrear() {

            //Siempre que haya al menos una fila en la tabla
            if(arrayCampos.length > 1) {
                //Quitamos la fila
                $("#trCrearInsumo" + (arrayCampos.length-1)).remove();
                //Quitamos el campo oculto
                $("#crearConsultasArray_" + (arrayCampos.length-1)).remove();
            }

            //Siempre que haya al menos una fila en la tabla
            if (arrayCampos.length > 1){
                //Quitamos el ultimo item del array que contiene los campos
                arrayCampos.pop();
            }

            calcularPrecioCrear("1" + arrayCampos.length);
        }

        //Mostrar/Ocultar ventana de crear proveedor
        function mostrarCrearProveedor() {

            $('#seccionCrearProveedor').transition('fade');


            if ($('#checkboxProveedor').prop('checked')){

                $('.listaProveedores').addClass("disabled");

                $('.obligatorio').attr("required", true);

                $('#crearBuscarProveedor').attr("required", false);

                $('#crearNombre').attr("required", false);

                $('#crearTelefono').attr("required", false);

                document.getElementById("checkboxProveedorOculto").value = 1;

            }

            else {

                $('.listaProveedores').removeClass("disabled");

                $('.obligatorio').attr("required", false);

                $('#crearBuscarProveedor').attr("required", true);

                $('#crearNombre').attr("required", true);

                $('#crearTelefono').attr("required", true);

                document.getElementById("checkboxProveedorOculto").value = 0;
            }
        }

        //Calculamos los precios
        function calcularPrecioCrear(tipoCalculo) {

            var adelantoODT = document.getElementById("crearBCAdelanto").value;
            var descuentoODT = document.getElementById("crearBCDescuento").value;
            var totalODT = 0;

            //Recorremos cada fila de la tabla
            for (var i = 0; i < arrayCampos.length; i++) {

                //Traemos el insumo elegido
                var insumoID = document.getElementById("selectCrearInsumo" + i).value;
                var cantidad = document.getElementById("crearCantidad" + i).value;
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
                    document.getElementById("crearPrecioUnitario" + i).value = precio;
                    document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);
                }

                else {
                    precio = document.getElementById("crearPrecioUnitario" + i).value;

                    var total = cantidad * precio;
                    document.getElementById("labelCrearTotal" + i).innerHTML = formatoVista(total);
                }

                totalODT = parseFloat(totalODT) + parseFloat(total);
            }

            var restoODT = parseFloat(totalODT) - parseFloat(descuentoODT) - parseFloat(adelantoODT);
            var totalODTOriginal = totalODT;
            totalODT = parseFloat(totalODT) - parseFloat(descuentoODT);

            document.getElementById("crearBCAdelanto").max = parseFloat(totalODT - 0.01).toFixed(2);
            document.getElementById("crearBCDescuento").max = (parseFloat(totalODTOriginal) - parseFloat(adelantoODT)).toFixed(2);
            document.getElementById("crearBCResto").innerHTML = formatoVista(restoODT);
            document.getElementById("inputCrearBCResto").value = restoODT.toFixed(2);
            document.getElementById("crearBCTotal").innerHTML = formatoVista(totalODT);
            document.getElementById("inputCrearBCTotal").value = totalODT.toFixed(2);
        }

        //Cargamos los datos de los clientes
        function cargarDatosProveedorCrear(){

            var proveedorIDElegido = document.getElementById('crearBuscarProveedor').value;

            @foreach($proveedores as $proveedor)

                var proveedorID = '<?php echo $proveedor->ID_Proveedor; ?>';

                if (proveedorID == proveedorIDElegido){

                    var telefono = '<?php echo $proveedor->telefono; ?>';
                    var nombre = '<?php echo $proveedor->nombre ?>';
                    var domicilio = '<?php echo $proveedor->domicilio; ?>';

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
<div id="modalCrearBoletaCompra" class="ui modal large transition scrolling">
    <!--Creamos un encabezado para el modal-->
    <div class="ui dividing header"><h1>Crear Boleta de Compra</h1></div>
    <!--Creamos un contenedor para guardar el contenido del modal-->
    <div class="scrolling content">
        <!--Creamos un segmento para separar el contenido en secciones-->
        <div class="ui basic segment">
            <!--Creamos un encabezado-->
            <div class="ui blue dividing header">Datos Generales</div>
            <!--Creamos un formulario-->
            <form id="form_presupuesto_crear" class="ui form" method="post" action="">
            @csrf
            <!--Creamos un input oculto para evitar que se cierre el modal-->
                <input hidden id="crearCerrarModal" name="crearCerrarModal" type="number" min="1" required>

                <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                <div class="four fields">
                    <div class="field">
                        <div class="ui grid">
                            <div class="four wide column">
                                <label style="font-weight: bold;">Proveedor* </label>
                            </div>
                            <div class="twelve wide column">
                                <div class="ui checkbox">
                                    <input hidden type="text" name="proveedorNuevo" id="checkboxProveedorOculto" value="0">
                                    <input type="checkbox" id="checkboxProveedor" onchange="mostrarCrearProveedor()">
                                    <label style="color: #0052ff;">¿Nuevo Proveedor?</label>
                                </div>
                            </div>
                        </div>
                        <select name="crearBuscarProveedor" id="crearBuscarProveedor" class="ui selection search dropdown listaProveedores" onchange="cargarDatosProveedorCrear()" required>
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
                            <input id="crearNombre" name="crearNombre" placeholder="Nombre" type="text" required>
                        </div>
                    </div>
                    <div class="field">
                        <label>Teléfono*</label>
                        <div class="ui input listaProveedores">
                            <input id="crearTelefono" name="crearTelefono" placeholder="Teléfono" type="text" required>
                        </div>
                    </div>
                    <div class="field">
                        <label>Domicilio</label>
                        <div class="ui input listaProveedores">
                            <input id="crearDomicilio" name="crearDomicilio" placeholder="Domicilio" type="text">
                        </div>
                    </div>
                </div>
                <div class="three fields">
                    <div class="field">
                        <label>Num. Factura</label>
                        <div class="ui input">
                            <input id="crearNumFactura" name="crearNumFactura" placeholder="Num. Factura" type="text">
                        </div>
                    </div>
                    <div class="field">
                        <label>Operario</label>
                        <div class="ui input">
                            <input id="crearOperario" name="crearOperario" placeholder="Operario" type="text">
                        </div>
                    </div>
                    <div class="field fluid">
                        <label>Fecha*</label>
                        <div class="ui input left icon">
                            <i class="calendar icon"></i>
                            <input id="crearFecha" name="crearFecha" type="date" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                </div>


                <div hidden id="seccionCrearProveedor">

                    <div class="ui blue dividing header">Crear Proveedor</div>

                    <div class="three fields">
                        <div class="field">
                            <label>Nombre*</label>
                            <div class="ui input">
                                <input id="crearProveedorNombre" class="obligatorio" name="crearProveedorNombre" type="text" placeholder="Nombre">
                            </div>
                        </div>
                        <div class="field">
                            <label>Teléfono*</label>
                            <div class="ui input">
                                <input id="crearProveedorTelefono" class="obligatorio" name="crearProveedorTelefono" type="text" placeholder="Teléfono">
                            </div>
                        </div>
                        <div class="field">
                            <label>Cuit</label>
                            <div class="ui input">
                                <input id="crearProveedorCuit" name="crearProveedorCuit" type="number" placeholder="Cuit">
                            </div>
                        </div>
                    </div>

                    <div class="two fields">
                        <div class="field">
                            <label>Domicilio</label>
                            <div class="ui input">
                                <input id="crearProveedorDomicilio" name="crearProveedorDomicilio" type="text" placeholder="Domicilio">
                            </div>
                        </div>
                        <div class="field">
                            <label>Correo</label>
                            <div class="ui input">
                                <input id="crearProveedorCorreo" name="crearProveedorCorreo" type="text" placeholder="Correo">
                            </div>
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
                    <tbody id="contenidoCrearTablaInsumo">

                    </tbody>
                    <!--Creamos el pie de la tabla-->
                    <tfoot>
                    <tr>
                        <th colspan="7">
                            <!--Mostramos el Modal para crear presupuestos-->
                            <button form="" class="ui blue button" onclick="agregarCamposCrear()">Agregar Insumos</button>
                            <button form="" class="ui orange button" onclick="quitarCamposCrear()">Quitar Insumos</button>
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
                            <input id="crearBCAdelanto" name="crearBCAdelanto" value="0.01" oninput="calcularPrecioCrear()" type="number" min="0.01" step="0.01" required>
                        </div>
                    </div>
                    <div class="field fluid">
                        <label>Descuento</label>
                        <div class="ui input">
                            <input id="crearBCDescuento" name="crearBCDescuento" oninput="calcularPrecioCrear()" type="number" min="0" step="0.01" value="0" required>
                        </div>
                    </div>
                    <div class="field fluid">
                        <label>Resto</label>
                        <div class="ui big fluid label">
                            <label id="crearBCResto" required></label><i>$</i>
                            <input hidden id="inputCrearBCResto" name="inputCrearBCResto" type="number" min="0.01" step="0.01" required>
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
            <p hidden id="advertenciaCampo">Es obligatorio completar los campos que posean un asterisco.</p>
            <p hidden id="advertenciaDescuento">El descuento no puede ser mayor o igual al total.</p>
            <p hidden id="advertenciaTotal">La seña no puede ser menor a 0,01 ni igual o mayor al total.</p>
        </div>

    </div>
    <!--Creamos los botones del modal-->
    <div class="actions">
        <button class="ui cancel button orange">Cancelar</button>
        <button class="ui approve button blue" form="form_presupuesto_crear" onclick="">Guardar</button>
    </div>
</div>
</body>
</html>