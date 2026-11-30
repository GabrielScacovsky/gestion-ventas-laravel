<form id="formBuscarVentas" action="{{url('/clientes/create')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarVentas" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarVentas.submit();" class="inverted circular search link icon"></i>
    </div>
</form>