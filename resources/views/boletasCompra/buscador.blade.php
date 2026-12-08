<form id="formBuscarBoletaCompra" action="{{url('/boletasCompra')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarBoletaCompra" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarBoletaCompra.submit();" class="inverted circular search link icon"></i>
    </div>
</form>


