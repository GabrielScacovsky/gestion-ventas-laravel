<form id="formBuscarSaldo" action="{{url('/proveedores/0/edit')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarSaldo" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarSaldo.submit();" class="inverted circular search link icon"></i>
    </div>
</form>