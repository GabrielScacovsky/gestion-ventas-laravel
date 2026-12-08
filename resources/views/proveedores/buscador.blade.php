<form id="formBuscarProveedor" action="{{url('/proveedores')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarProveedor" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarProveedor.submit();" class="inverted circular search link icon"></i>
    </div>
</form>


