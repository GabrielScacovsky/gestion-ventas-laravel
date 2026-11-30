<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <script type="application/javascript">
            function modificarInsumo(insumoeElegido) {

                //Relleno los campos con los datos del insumo elegido
                document.getElementById("modificarID_Insumo").value = insumoeElegido['ID_Producto'];
                document.getElementById("modificarNombre").value = insumoeElegido['nombre'];
                document.getElementById("modificarModelo").value = insumoeElegido['modelo'];
                document.getElementById("modificarTipoInsumo").value = insumoeElegido['tipoInsumo'];
                document.getElementById("modificarSubcategoria1").value = insumoeElegido['subcategoria1'];
                document.getElementById("modificarSubcategoria2").value = insumoeElegido['subcategoria2'];
                document.getElementById("modificarCosto").value = insumoeElegido['costo'];
                document.getElementById("modificarPrecio1").value = insumoeElegido['precio1'];
                document.getElementById("modificarPrecio2").value = insumoeElegido['precio2'];
                document.getElementById("modificarPrecio3").value = insumoeElegido['precio3'];
                document.getElementById("modificarDescuento").value = insumoeElegido['descuento'];
                document.getElementById("modificarDescripcion").value = insumoeElegido['descripcion'];
                $('#modificarBuscarProveedor').dropdown('set selected', insumoeElegido['ID_Proveedor']);

                if (insumoeElegido['tipoMoneda'] == 0){
                    $('#modificarTipoMoneda').dropdown('set selected', '0');
                }

                else {
                    $('#modificarTipoMoneda').dropdown('set selected', '1');
                }

                //Oculto el mensaje de error
                $('#mensajeErrorModificar').addClass("hidden");

                //Al hacer click en el boton de guardar
                $('#modalModificarInsumo').modal({
                    onApprove : function() {
                        var modificarNombre = document.getElementById("modificarNombre").value;
                        var modificarModelo = document.getElementById("modificarModelo").value;
                        var modificarPrecio1 = document.getElementById("modificarPrecio1").value;
                        var modificarPrecio2 = document.getElementById("modificarPrecio2").value;
                        var modificarPrecio3 = document.getElementById("modificarPrecio3").value;

                        //Si los campos requeridos están vacios
                        if (modificarNombre == ""){
                            cerrarModal = false;
                            //Muestra el mensaje de error
                            $('#mensajeErrorModificar').removeClass("hidden");
                        }

                        if (modificarPrecio1 == "" && modificarPrecio2 == "" && modificarPrecio3 == ""){
                            cerrarModal = false;
                            //Muestra el mensaje de error
                            $('#mensajeErrorModificar').removeClass("hidden");
                        }

                        else {

                            $('#modificarPrecio1').attr("required", false);
                            $('#modificarPrecio2').attr("required", false);
                            $('#modificarPrecio3').attr("required", false);
                        }

                        return cerrarModal;
                    }
                })
                //Mostramos el modal y evitamos que se cierre al hacer click fuera
                    .modal('show')
                    .modal('setting', 'closable', false)

                @if(session()->get('seguridad') == 1)
                    document.getElementById("sesionVIPOcultoModificar").style.display = "initial";
                $('.sesionVIPDiv').addClass("two");
                $('.sesionVIPDiv').removeClass("one");
                @endif
            }
        </script>
    </head>
    <body>
        <!--Creamos un modal-->
        <div id="modalModificarInsumo" class="ui small modal transition">
            <!--Creamos un encabezado para el modal-->
            <div class="blue ui dividing header">Modificar Insumo</div>
            <!--Creamos un contenedor para guardar el contenido del modal-->
            <div class="content">

                <!--Creamos un segmento para separar el contenido en secciones-->
                <div class="ui basic segment">
                    <!--Creamos un formulario-->
                    <form id="form_insumo_modificar" class="ui form" method="post" action="{{ route('insumos.update', $varVacia) }}">
                    @method('PATCH')
                    @csrf

                        <input hidden type="text" name="buscarInsumoEdit" value="{{$buscador}}">
                    <!--Creamos un input oculto para guardar la id elegida-->
                        <input hidden id="modificarID_Insumo" name="modificarID_Insumo" type="text" required>
                        <!--Establecemos la cantidad columnas en las que separaremos los datos-->
                        <div class="four fields">
                            <div class="field">
                                <label>Nombre*</label>
                                <div class="ui input">
                                    <input id="modificarNombre" name="modificarNombre" type="text" placeholder="Nombre" required>
                                </div>
                            </div>
                            <div class="field">
                                <label>Modelo</label>
                                <div class="ui input">
                                    <input id="modificarModelo" name="modificarModelo" type="text" placeholder="Modelo">
                                </div>
                            </div>
                            <div class="field">
                                <label>Proveedor*</label>
                                <select name="modificarBuscarProveedor" id="modificarBuscarProveedor" class="ui selection search dropdown fluid" required>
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
                                    <input id="modificarTipoInsumo" name="modificarTipoInsumo" type="text" placeholder="Tipo Material">
                                </div>
                            </div>
                        </div>
                        <div class="four fields">
                            <div class="field">
                                <label>Subcategoria 1</label>
                                <div class="ui input">
                                    <input id="modificarSubcategoria1" name="modificarSubcategoria1" type="text" placeholder="Subcategoria 1">
                                </div>
                            </div>
                            <div class="field">
                                <label>Subcategoria 2</label>
                                <div class="ui input">
                                    <input id="modificarSubcategoria2" name="modificarSubcategoria2" type="text" placeholder="Subcategoria 2">
                                </div>
                            </div>
                            <div class="field">
                                <label>Moneda*</label>
                                <select name="modificarTipoMoneda" id="modificarTipoMoneda" class="ui selection search dropdown fluid" required>
                                    <i class="dropdown icon"></i>
                                    <option value="0"> Pesos</option>
                                    <option value="1"> Dólares $</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Descuento</label>
                                <div class="ui right labeled input">
                                    <input id="modificarDescuento" name="modificarDescuento" type="number" step="0.1" min="0" placeholder="Descuento">
                                    <div class="ui basic label">
                                        %
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="three fields sesionVIPDiv">
                            <div id="sesionVIPOcultoModificar" class="field" hidden>
                                <label>Costo</label>
                                <div class="ui input">
                                    <input id="modificarCosto" name="modificarCosto" type="number" step="0.01" min="0.01" placeholder="Costo">
                                </div>
                            </div>
                            <div class="field">
                                <label>Precio</label>
                                <div class="ui input">
                                    <input id="modificarPrecio1" name="modificarPrecio1" type="number" step="0.01" min="0.01" placeholder="Precio" required>
                                </div>
                            </div>
                            <div hidden class="field">
                                <label>Lista 2</label>
                                <div class="ui input">
                                    <input id="modificarPrecio2" name="modificarPrecio2" type="number" step="0.01" min="0.01" placeholder="Precio 2" required>
                                </div>
                            </div>
                            <div hidden class="field">
                                <label>Lista 3</label>
                                <div class="ui input">
                                    <input id="modificarPrecio3" name="modificarPrecio3" type="number" step="0.01" min="0.01" placeholder="Precio 3" required>
                                </div>
                            </div>
                        </div>
                        <div class="field">
                            <label>Descripción</label>
                            <textarea id="modificarDescripcion" name="modificarDescripcion" placeholder="Información Adicional..."></textarea>
                        </div>
                    </form>
                </div>
                <!--Creamos un mensaje de error oculto-->
                <div id="mensajeErrorModificar" class="ui message negative  hidden">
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
                <button class="ui approve button blue" form="form_insumo_modificar">Modificar</button>
            </div>
        </div>
    </body>
</html>