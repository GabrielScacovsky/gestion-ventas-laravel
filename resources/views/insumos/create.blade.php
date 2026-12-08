<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <script type="application/javascript">

        function crearInsumo() {

            //Dejamos los campos en blanco al abrir el modal y eliminamos los mensajes de error
            //$('#modificarBuscarCliente').dropdown('set selected', clienteFinal);
            //$('#crearBuscarProveedor').dropdown('clear');
            document.getElementById("crearNombre").value = "";
            document.getElementById("crearModelo").value = "";
            document.getElementById("crearTipoInsumo").value = "";
            document.getElementById("crearSubcategoria1").value = "";
            document.getElementById("crearSubcategoria2").value = "";
            document.getElementById("crearCosto").value = "";
            document.getElementById("crearPrecio1").value = "";
            document.getElementById("crearPrecio2").value = "";
            document.getElementById("crearPrecio3").value = "";
            document.getElementById("crearDescripcion").value = "";

            $('#mensajeErrorCrear').addClass("hidden");

            //Al hacer click en el boton de guardar
            $('#modalCrearInsumo').modal({
                onApprove : function() {
                    var crearNombre = document.getElementById("crearNombre").value;
                    var crearModelo = document.getElementById("crearModelo").value;
                    var crearPrecio1 = document.getElementById("crearPrecio1").value;
                    var crearPrecio2 = document.getElementById("crearPrecio2").value;
                    var crearPrecio3 = document.getElementById("crearPrecio3").value;

                    //Si los campos requeridos están vacios
                    if (crearNombre == ""){
                        cerrarModal = false;
                        //Muestra el mensaje de error
                        $('#mensajeErrorCrear').removeClass("hidden");
                    }

                    if (crearPrecio1 == "" && crearPrecio2 == "" && crearPrecio3 == ""){
                        cerrarModal = false;
                        //Muestra el mensaje de error
                        $('#mensajeErrorCrear').removeClass("hidden");
                    }

                    else {

                        $('#crearPrecio1').attr("required", false);
                        $('#crearPrecio2').attr("required", false);
                        $('#crearPrecio3').attr("required", false);
                    }

                    return cerrarModal;
                }
            })
            //Mostramos el modal y evitamos que se cierre al hacer click fuera
                .modal('show')
                .modal('setting', 'closable', false);

            @if(session()->get('seguridad') == 1)
                document.getElementById("sesionVIPOcultoCrear").style.display = "initial";
            $('.sesionVIPDiv').addClass("two");
            $('.sesionVIPDiv').removeClass("one");
            @endif
        }

    </script>
</head>
<body>
<!--Creamos un modal-->
<div id="modalCrearInsumo" class="ui modal small transition">
    <!--Creamos un encabezado para el modal-->
    <div class="blue ui dividing header">Crear Material</div>
    <!--Creamos un contenedor para guardar el contenido del modal-->
    <div class="content">
        <!--Creamos un segmento para separar el contenido en secciones-->
        <div class="ui basic segment">
            <!--Creamos un formulario-->
            <form id="form_insumo_crear" class="ui form" method="post" action="{{ route('insumos.store') }}">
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
                        <label>Modelo</label>
                        <div class="ui input">
                            <input id="crearModelo" name="crearModelo" type="text" placeholder="Modelo">
                        </div>
                    </div>
                    <div class="field">
                        <label>Proveedor*</label>
                        <select name="crearBuscarProveedor" id="crearBuscarProveedor" class="ui selection search dropdown fluid" required>
                            <i class="dropdown icon"></i>
                            <!-- <option value="">Proveedor</option>-->
                            @foreach($proveedores as $proveedor)
                                <option value="{{$proveedor->ID_Proveedor}}"> {{$proveedor->nombre}} </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Tipo Material</label>
                        <div class="ui input">
                            <input id="crearTipoInsumo" name="crearTipoInsumo" type="text" placeholder="Tipo Material">
                        </div>
                    </div>
                </div>
                <div class="four fields">
                    <div class="field">
                        <label>Subcategoria 1</label>
                        <div class="ui input">
                            <input id="crearSubcategoria1" name="crearSubcategoria1" type="text" placeholder="Subcategoria 1">
                        </div>
                    </div>
                    <div class="field">
                        <label>Subcategoria 2</label>
                        <div class="ui input">
                            <input id="crearSubcategoria2" name="crearSubcategoria2" type="text" placeholder="Subcategoria 2">
                        </div>
                    </div>
                    <div class="field">
                        <label>Moneda*</label>
                        <select name="crearTipoMoneda" id="crearTipoMoneda" class="ui selection search dropdown fluid" required>
                            <i class="dropdown icon"></i>
                            <option value="0">Pesos</option>
                            <option value="1">Dólares $</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Descuento</label>
                        <div class="ui right labeled input">
                            <input id="crearDescuento" name="crearDescuento" type="number" step="0.1" min="0" value="0" placeholder="Descuento">
                            <div class="ui basic label">
                                %
                            </div>
                        </div>
                    </div>
                </div>
                <div class="two fields sesionVIPDiv">
                    <div id="sesionVIPOcultoCrear" class="field" hidden>
                        <label>Costo</label>
                        <div class="ui input">
                            <input id="crearCosto" name="crearCosto" type="number" step="0.01" min="0.01" placeholder="Costo">
                        </div>
                    </div>
                    <div class="field">
                        <label>Precio</label>
                        <div class="ui input">
                            <input id="crearPrecio1" name="crearPrecio1" type="number" step="0.01" min="0.01" placeholder="Precio" required>
                        </div>
                    </div>
                    <div hidden class="field">
                        <label>Lista 2</label>
                        <div class="ui input">
                            <input id="crearPrecio2" name="crearPrecio2" type="number" step="0.01" min="0.01" placeholder="Precio 2" required>
                        </div>
                    </div>
                    <div hidden class="field">
                        <label>Lista 3</label>
                        <div class="ui input">
                            <input id="crearPrecio3" name="crearPrecio3" type="number" step="0.01" min="0.01" placeholder="Precio 3" required>
                        </div>
                    </div>
                </div>
                <div class="field">
                    <label>Descripción</label>
                    <textarea id="crearDescripcion" name="crearDescripcion" placeholder="Información Adicional..."></textarea>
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
            <p>Es obligatorio completar al menos 1 precio de lista.</p>
        </div>
    </div>
    <!--Creamos los botones del modal-->
    <div class="actions">
        <button class="ui cancel button orange">Cancelar</button>
        <button class="ui approve button blue" form="form_insumo_crear">Guardar</button>
    </div>
</div>
</body>
</html>