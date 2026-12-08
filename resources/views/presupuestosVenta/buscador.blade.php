<form id="formBuscarPresupuestoVenta" action="{{url('/presupuestosVenta')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarPresupuestoVenta" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarPresupuestoVenta.submit();" class="inverted circular search link icon"></i>
    </div>
</form>