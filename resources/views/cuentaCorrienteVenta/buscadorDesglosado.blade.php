<form id="formBuscarCuentaVentaDesglosado" action="{{url('/cuentaCorrienteVenta/'.$totalCuentaVenta->ID_Cliente.'/edit')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarCuentaVentaDesglosado" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarCuentaVentaDesglosado.submit();" class="inverted circular search link icon"></i>
    </div>
</form>