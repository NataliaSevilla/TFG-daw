@extends('layouts/template')

@section('title', 'Editar Usuario')

@section('main')

    @extends('layouts/header')

    <main>
        <main>
            <div class="ontainer-edit">
                <div class="edit-izquierda">
                    <h2 class="display-6">Actualizar Password</h2>

                    <form action="{{ url('update') }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="labelEmailedit"><label for="password" id="password">Password:</label></div>
                        <div class="inputEmailedit"><input type="password" name="password" id="password1">
                        </div>

                        <div class="labelEmailedit2"><label for="password" id="password">Repite password:</label></div>
                        <div class="inputEmailedit2"><input type="password" name="password" id="password2">
                        </div>

                        <!-- se pasa el email oculto -->
                        <input type="hidden" name="emailOculto" id="emailOculto" value="{{ session('email') }}">

                        <div class="inputSubmitedit">
                            <input onclick="verificarCampos()" type="submit" value="Actualizar">
                        </div>
                    </form>
                </div>
                <div class="edit-derecha">
                    <div class="texto-edit">
                        <p>Indique su nuevo password.</p>
                    </div>
                    <div class="imagen-edit">
                        <img src="{{ asset('imagenes/imagenesLaterales/olvidarConColor.png') }}"
                            alt="Persona cuya cabeza es un signo de interrogación.">
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    // Escuchar el evento de cambio en el campo visible
                    $('#emailOculto').on('input', function() {
                        // Obtener el valor del campo visible
                        var valorCampoVisible = $(this).val();
                        // Establecer el valor del campo oculto como el mismo que el campo visible
                        $('#emailOculto').val(valorCampoVisible);
                    });
                });
            </script>
            <!-- Con JavaScript verificamos si los campos de contraseña no son iguales que salga una alerta -->
            <script src="{{ url('js/verificarPassword.js') }}"></script>
        </main>

    @endsection
