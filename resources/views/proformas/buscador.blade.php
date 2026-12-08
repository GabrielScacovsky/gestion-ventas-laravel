<form id="formBuscarProforma" action="{{url('/proformas')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarProforma" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarProforma.submit();" class="inverted circular search link icon"></i>
    </div>
</form>