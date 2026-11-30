<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">

            function modificarPreciosGlobal() {


                $('#mensajeErrorPrecio').addClass("hidden");

                //Al hacer click en el boton de guardar
                $('#modalModificarPreciosGlobal').modal({
                    onApprove : function() {
                        var elegirPorcentaje = document.getElementById("elegirPorcentaje").value;
                        var cantDecimales = elegirPorcentaje.split(".")[1];
                        cantDecimales = parseInt(cantDecimales.length);


                        //Si los campos requeridos están vacios
                        if (elegirPorcentaje == "" || cantDecimales >= 3){
                            cerrarModal = false;
                            //Muestra el mensaje de error
                            $('#mensajeErrorPrecio').removeClass("hidden");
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
        <div id="modalModificarPreciosGlobal" class="ui modal small transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Modificar Precios</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">
                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_precio_global" class="ui form" method="post" action="{{ route('insumos.edit', $varVacia)}}">
                    @method('GET')
                    @csrf
                    <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="three fields">
                            <div class="field">
                                <label>Modelo*</label>
                                <select name="elegirModelo" id="elegirModelo" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    <option value="0"> Todos los Modelos</option>
                                    @foreach($elegirModelos as $modelo)
                                        <option value="{{$modelo->modelo}}"> {{$modelo->modelo}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Tipo*</label>
                                <select name="elegirTipo" id="elegirTipo" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    <option value="0"> Todos los Tipos</option>
                                    @foreach($elegirTipoInsumos as $tipoInsumo)
                                        <option value="{{$tipoInsumo->tipoInsumo}}"> {{$tipoInsumo->tipoInsumo}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Proveedor*</label>
                                <select name="elegirProveedor" id="elegirProveedor" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    <option value="0"> Todos los Proveedores</option>
                                    @foreach($elegirProveedores as $proveedor)
                                        <option value="{{$proveedor->FK_ID_Proveedor}}"> {{$proveedor->nombre}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="two fields">
                            <div class="field">
                                <label>Subcategoria1*</label>
                                <select name="elegirSubcategoria1" id="elegirSubcategoria1" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    <option value="0"> Todas las Subcategorias</option>
                                    @foreach($elegirSubcategorias1 as $subcategoria1)
                                        <option value="{{$subcategoria1->subcategoria1}}"> {{$subcategoria1->subcategoria1}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Subcategoria2*</label>
                                <select name="elegirSubcategoria2" id="elegirSubcategoria2" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    <option value="0"> Todas las Subcategorias</option>
                                    @foreach($elegirSubcategorias2 as $subcategoria2)
                                        <option value="{{$subcategoria2->subcategoria2}}"> {{$subcategoria2->subcategoria2}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="two fields">
                            <div class="field">
                                <label>Lista de Precios*</label>
                                <select name="elegirListaPrecio" id="elegirListaPrecio" class="ui selection search dropdown" required>
                                    <i class="dropdown icon"></i>
                                    <option value="precio1"> Lista 1</option>
                                    <option value="precio2"> Lista 2</option>
                                    <option value="precio3"> Lista 3</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Porcentaje de Aumento*</label>
                                <div class="ui right labeled input field">
                                    <input id="elegirPorcentaje" name="elegirPorcentaje" type="number" placeholder="Porcentaje" step="0.01" value="0.01" required>
                                    <div class="ui basic label">
                                        %
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!--Creamos un mensaje de error oculto-->
                <div id="mensajeErrorPrecio" class="ui message negative hidden">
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
                <button class="ui approve button blue" form="form_precio_global">Guardar</button>
            </div>
        </div>
    </body>
</html>