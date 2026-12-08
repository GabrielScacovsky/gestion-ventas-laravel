<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            //Creamos el array para agregar los campos a la tabla
            var arrayCampos = [];

            function crearMultiplesAportes(ProveedorID) {

                $('#mensajeErrorCrearMultiple').addClass("hidden");
                var proveedorNombre = "";
                var proveedorID = "";

                //Recorremos todos los insumos
                @foreach($proveedores as $proveedor)

                    //Guardamos los campos de la BDD
                    var proveedorID_BDD = '<?php echo json_decode($proveedor->ID_Proveedor); ?>';

                    //Si coincide el proveedor elegido con el de la BDD
                    if (proveedorID_BDD == ProveedorID){

                        proveedorID = '<?php echo $proveedor->ID_Proveedor; ?>';
                        proveedorNombre = '<?php echo $proveedor->nombre; ?>';
                    }

                @endforeach

                document.getElementById("crearBuscarProveedorMultiple").value = proveedorID;
                document.getElementById("nombreProveedor").innerHTML = proveedorNombre;
                document.getElementById("crearCerrarModalMultiple").value = 1;
                var cerrarModal = true;

                //Al hacer click en el boton de guardar
                $('#modalCrearAporteProveedorMultiple').modal({
                    onApprove : function() {

                        //var arrayAportes = [];
                        //var contador = 0;
                        var comprobarPrecios = 1;

                        for (var i = 0; i <= arrayCampos.length-1; i++) {

                            var crearFechaMultiple = document.getElementById("crearFechaMultiple" + i).value;
                            var crearDebeMultiple = document.getElementById("crearDebeMultiple" + i).value;
                            var crearHaberMultiple = document.getElementById("crearHaberMultiple" + i).value;


                            if ((crearDebeMultiple == "" || crearHaberMultiple == "") || (crearDebeMultiple == 0 && crearHaberMultiple == 0) || (crearFechaMultiple == "")){

                                comprobarPrecios = 0;
                                cerrarModal = false;
                                //Muestra el mensaje de error
                                $('#mensajeErrorCrearMultiple').removeClass("hidden");
                            }

                            //console.log(arrayCampos.length);
                            //console.log(document.getElementById("crearDebeMultiple" + i));

                        }

                        document.getElementById("crearCerrarModalMultiple").value = comprobarPrecios;


                        return cerrarModal;
                    }
                })
                //Mostramos el modal y evitamos que se cierre al hacer click fuera
                    .modal('show')
                    .modal('setting', 'closable', false);

                //Si el array esta vacio
                if (arrayCampos == ""){
                    //Creamos por defecto unos campos en la tabla
                    agregarCamposCrearMultiple(1);
                }
            }

            //Agregamos los campos a la tabla
            function agregarCamposCrearMultiple(cantFor) {

                for (var i = 0; i < cantFor; i++) {

                    //Creamos una variable para establecer los valores en el array donde se guardan los datos de los insumos
                    var primeraPosicionArray = arrayCampos.length;

                    //Llenamos el array
                    arrayCampos.push([primeraPosicionArray]);

                    //Agrego una fila a la tabla ubicada en "#contenidoCrearTablaPago"
                    trCrearPagoMultiple = '<tr class="trCrearPagoMultiple" id="trCrearPagoMultiple' + primeraPosicionArray + '"></tr>';
                    $("#contenidoCrearTablaPagoMultiple").append(trCrearPagoMultiple);

                    //Creamos una columna en la cual insertaremos todos los pagos
                    tdCrearFechaMultiple = '<td class="tdCrearFechaMultiple" id="tdCrearFechaMultiple' + primeraPosicionArray + '"></td>';
                    $("#trCrearPagoMultiple" + primeraPosicionArray).append(tdCrearFechaMultiple);

                    //Insertamos las fechas a la columna
                    fechaMultiple = '<td><input class="ui field" id="crearFechaMultiple' + primeraPosicionArray + '" name="crearFechaMultiple[]" value="<?php echo date('Y-m-d'); ?>" type="date"/></input></td>';
                    $("#tdCrearFechaMultiple" + primeraPosicionArray).append(fechaMultiple);

                    //Insertamos los numeros de factura a la columna
                    numFacturaMultiple = '<td><input class="ui field" id="crearNumFacturaMultiple' + primeraPosicionArray + '" name="crearNumFacturaMultiple[]" type="text" placeholder="Num. Factura"/></input></td>';
                    $("#trCrearPagoMultiple" + primeraPosicionArray).append(numFacturaMultiple);

                    //Insertamos las boletas fisicas
                    numBoletaFisicaMultiple = '<td><input class="ui field" id="crearNumBoletaFisicaMultiple' + primeraPosicionArray + '" name="crearNumBoletaFisicaMultiple[]" type="text" placeholder="Num.Boleta.Fisica"/></input></td>';
                    $("#trCrearPagoMultiple" + primeraPosicionArray).append(numBoletaFisicaMultiple);

                    debeMultiple = '<td><input class="ui field" id="crearDebeMultiple' + primeraPosicionArray + '" name="crearDebeMultiple[]" value="0" type="number" min="0" step="0.01" /></input></td>';
                    $("#trCrearPagoMultiple" + primeraPosicionArray).append(debeMultiple);

                    haberMultiple = '<td><input class="ui field" id="crearHaberMultiple' + primeraPosicionArray + '" name="crearHaberMultiple[]" value="0" type="number" min="0" step="0.01" /></input></td>';
                    $("#trCrearPagoMultiple" + primeraPosicionArray).append(haberMultiple);

                    //Insertamos las descripciones a la columna
                    descripcionMultiple = '<td><textarea class="ui field" id="crearDescripcionMultiple' + primeraPosicionArray + '" name="crearDescripcionMultiple[]" rows="1" placeholder="Medio de pago, aclaraciones, etc..."/></textarea></td>';
                    $("#trCrearPagoMultiple" + primeraPosicionArray).append(descripcionMultiple);

                    //Les damos el estilo de dropdown a los nuevos campos ingresados
                    $(' .ui.dropdown.tablaSelect ').dropdown({fullTextSearch: true});

                }
            }

            //Quitamos la ultima fila de la tabla
            function quitarCamposCrearMultiple(cantFor) {

                for (var i = 0; i < cantFor; i++) {

                    //Siempre que haya al menos una fila en la tabla
                    if(arrayCampos.length > 1) {
                        //Quitamos la fila
                        $("#trCrearPagoMultiple" + (arrayCampos.length-1)).remove();
                    }

                    //Siempre que haya al menos una fila en la tabla
                    if (arrayCampos.length > 1){
                        //Quitamos el ultimo item del array que contiene los campos
                        arrayCampos.pop();
                    }
                }
            }
        </script>
    </head>
    <body>
        <!--Creamos un modal-->
        <div id="modalCrearAporteProveedorMultiple" class="ui modal fullscreen transition scrolling">
            <!--Creamos un encabezado para el modal-->
            <div class="ui dividing header"><h1>Crear Boleta de Compra</h1></div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="scrolling content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_aporte_compra_crear_multiple" class="ui form" method="post" action="{{ route('cuentaCorrienteCompra.store') }}">
                    @csrf
                    <!--Creamos un input oculto para evitar que se cierre el modal-->
                        <input hidden id="crearCerrarModalMultiple" name="crearCerrarModalMultiple" type="number" min="1" required>
                        <input hidden id="crearBuscarProveedorMultiple" name="crearBuscarProveedorMultiple" type="number" required>

                        <!--Creamos un subtitulo-->
                        <div class="ui blue dividing header" id="nombreProveedor"></div>

                        <!--Creamos la tabla con los parametros deseados-->
                        <table class="ui striped selectable celled table compact">
                            <!--Creamos el encabezado-->
                            <thead>
                            <tr>
                                <th class="two wide">Fecha*</th>
                                <th class="two wide">Num. Factura</th>
                                <th class="two wide">Num.Boleta.Fisica</th>
                                <th class="two wide">Debe</th>
                                <th class="two wide">Haber</th>
                                <th class="six wide">Descripción</th>
                            </tr>
                            </thead>
                            <!--Creamos el cuerpo de la tabla-->
                            <tbody id="contenidoCrearTablaPagoMultiple">

                            </tbody>
                            <!--Creamos el pie de la tabla-->
                            <tfoot>
                            <tr>
                                <th colspan="7">
                                    <!--Mostramos el Modal para crear presupuestos-->
                                    <!--<button form="" class="ui blue button" onclick="agregarCamposCrearMultiple()">Agregar Pagos</button>-->
                                    <div class="ui buttons">
                                        <button class="ui  button blue" form="" onclick="agregarCamposCrearMultiple(1)">
                                            <i class=" plus icon"></i>
                                            1
                                        </button>
                                        <button class="ui button basic" form="" onclick="agregarCamposCrearMultiple(5)">
                                            <i class="plus icon"></i>
                                            5
                                        </button>
                                        <button class="ui button blue" form="" onclick="agregarCamposCrearMultiple(10)">
                                            <i class="plus icon"></i>
                                            10
                                        </button>
                                    </div>
                                    <!--<button form="" class="ui orange button right floated" onclick="quitarCamposCrearMultiple()">Quitar Pagos</button>-->
                                    <div class="ui buttons right floated">
                                        <button class="ui  button orange" form="" onclick="quitarCamposCrearMultiple(1)">
                                            <i class=" minus icon"></i>
                                            1
                                        </button>
                                        <button class="ui button basic" form="" onclick="quitarCamposCrearMultiple(5)">
                                            <i class="minus icon"></i>
                                            5
                                        </button>
                                        <button class="ui button orange" form="" onclick="quitarCamposCrearMultiple(10)">
                                            <i class="minus icon"></i>
                                            10
                                        </button>
                                    </div>
                                </th>
                            </tr>
                            </tfoot>
                        </table>
                    </form>
                </div>

                <!--Creamos un mensaje de error oculto-->
                <div id="mensajeErrorCrearMultiple" class="ui message negative hidden">
                    <i class="close icon"></i>
                    <!--Encabezado-->
                    <div class="header">
                        Advertencia:
                    </div>
                    <p>Es obligatorio completar los campos que posean un asterisco.</p>
                    <p>El Haber o el Debe de un solo movimiento deben valer más de 0.</p>
                </div>

            </div>
            <!--Creamos los botones del modal-->
            <div class="actions">
                <button class="ui cancel button orange">Cancelar</button>
                <button class="ui approve button blue" name="guardarAporte" form="form_aporte_compra_crear_multiple" value="aporteMultiple">Guardar</button>
            </div>
        </div>
    </body>
</html>