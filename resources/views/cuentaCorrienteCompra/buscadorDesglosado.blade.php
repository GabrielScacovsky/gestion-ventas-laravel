<form id="formBuscarCuentaCompraDesglosado" action="{{url('/cuentaCorrienteCompra/'.$totalCuentaCompra->ID_Proveedor.'/edit')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarCuentaCompraDesglosado" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarCuentaCompraDesglosado.submit();" class="inverted circular search link icon"></i>
    </div>
</form>