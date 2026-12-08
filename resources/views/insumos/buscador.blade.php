<form id="formBuscarInsumo" action="{{url('/insumos')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarInsumo" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarInsumo.submit();" class="inverted circular search link icon"></i>
    </div>
</form>