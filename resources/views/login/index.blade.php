@extends('layout/app')

@section('scripts')
    <script type="application/javascript">
        $(document).ready(function() {
            $('#menuSuperior').attr("hidden",true);
            $("body").css("background-color", "aliceblue");
        } );
    </script>
@endsection

@section('container')
    <div style="margin-top: 14%" class="page-login ui basic segment">
        <div style="background-color: aliceblue" class="ui centered grid container">
            <div class="nine wide column">
                <h2 class="ui header aligned center">
                    <div class="content">
                        Iniciar Sesión
                    </div>
                </h2>
                <!--Mostramos el mensaje de error si es que existe-->
                @if(session()->get('warning'))
                    <div class="ui icon error message">
                        <i class="lock icon"></i>
                        <div class="content">
                            <div class="header">
                                Ingreso fallido
                            </div>
                            <p>El usuario y/o la contraseña son incorrectos</p>
                        </div>
                    </div>
                @endif
                <!--Creamos un formulario-->
                <form id="form_login" class="ui form" method="post" action="{{ route('login.store') }}">
                    @csrf

                    <div class="ui middle aligned center aligned grid">
                        <div class="column">
                            <div class="ui stacked secondary  segment">
                                <div class="field">
                                    <div class="ui left icon input">
                                        <i class="user icon"></i>
                                        <input type="text" name="usuario" placeholder="Usuario" required>
                                    </div>
                                </div>
                                <div class="field">
                                    <div class="ui left icon input">
                                        <i class="lock icon"></i>
                                        <input type="password" name="clave" placeholder="Contraseña" required>
                                    </div>
                                </div>
                                <button class="ui fluid large blue submit button">Ingresar</button>
                            </div>

                            <!--
                            <div class="ui error message"></div>
                            <div class="ui message">
                                New to us? <a href="https://s.codepen.io/voltron2112/debug/PqrEPM?">Register</a>
                            </div>
                            -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection