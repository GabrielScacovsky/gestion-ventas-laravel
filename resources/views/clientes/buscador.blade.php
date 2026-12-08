<form id="formBuscarCliente" action="{{url('/clientes')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarCliente" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarCliente.submit();" class="inverted circular search link icon"></i>
    </div>
</form>