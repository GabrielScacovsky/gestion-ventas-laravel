<form id="formBuscarCheque" action="{{url('/cheques')}}" method="get" role="search">
    {{ csrf_field() }}
    <div style="float: right" class="ui icon input">
        <input type="text" class="form-control ui input" name="buscarCheque" placeholder="Buscar" value="{{$buscador}}">
        <i onclick="formBuscarCheque.submit();" class="inverted circular search link icon"></i>
    </div>
</form>