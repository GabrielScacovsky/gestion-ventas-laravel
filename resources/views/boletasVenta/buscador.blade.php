<form id="formBuscarBoletaVenta" action="{{url('/boletasVenta')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarBoletaVenta" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarBoletaVenta.submit();" class="inverted circular search link icon"></i>
    </div>
</form>


