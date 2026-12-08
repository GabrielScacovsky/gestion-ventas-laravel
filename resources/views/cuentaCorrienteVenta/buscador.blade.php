<form id="formBuscarCuentaVenta" action="{{url('/cuentaCorrienteVenta')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: left" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarCuentaVenta" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarCuentaVenta.submit();" class="inverted circular search link icon"></i>
    </div>
</form>